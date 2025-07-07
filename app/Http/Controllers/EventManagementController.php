<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventManagementRequest;
use App\Models\EventManagement;
use App\Models\Payments;
use App\Models\Themes;
use App\Models\Vouchers;
use App\Services\FirestoreService;
use Illuminate\Support\Facades\DB;
use App\Helpers\Response;
use Exception;
use Str;
use Yajra\DataTables\DataTables;

class EventManagementController extends Controller
{
    protected FirestoreService $firestore;

    public function __construct(FirestoreService $firestore)
    {
        $this->firestore = $firestore;
        $this->middleware('auth');
    }
    public function index()
    {
        $data['themes'] = Themes::all()->where('status_theme',1);
        return view('event_management.index',$data);
    }

    public function list(){
        $event = EventManagement::with('themes');
        if(request()->has('status')){
            $event = $event->where('status', request()->status);
        }
        return datatables()->of($event->get())
            ->addIndexColumn()
            ->editColumn('kouta_voucher',function($event){
                // $voucher = DB::table('vouchers')->where('id_event',$event->id_event)->where('status_voucher',1)->count();
                if ($event->kouta_voucher) {
                    return '<span>'.$event->kouta_voucher.' Voucher</span>';
                }else{
                    return '<span>0 Voucher</span>';
                }
            })
            ->editColumn('status', function ($event) {
                if ($event->status == 1) {
                    return '<span class="badge rounded-pill bg-label-success">Active</span>';
                } else {
                    return '<span class="badge rounded-pill bg-label-danger">Inactive</span>';
                }
            })
            ->editColumn('tema_photobooth', function ($event_management) {
                if ($event_management->themes && $event_management->themes->status_theme != 0) {
                    return '<span class="badge rounded-pill bg-label-success">'.$event_management->themes->nama_theme.'</span>';
                } else {
                    return '<span class="badge rounded-pill bg-label-secondary">No Theme</span>';
                }
            })            
            ->addColumn('action', function ($row) {
                    $icon = ($row->status) ? "ti-circle-x" : "ti-circle-check";
                    $color = ($row->status) ? "danger" : "success";
                    
                    $url = route('event_management.update-status', $row->id_event);
                    $btn = "<div class='d-flex justfiy-content-center'>

                        <a href='".route('event_management.show', $row->id_event)."' class='cursor-pointer mx-1 text-primary'>
                            <i class='tf-icons ti ti-file-text'></i>
                        </a>
                        <a data-bs-toggle='modal' data-id='{$row->id_event}' onclick=edit($(this)) class='cursor-pointer mx-1 text-warning'>
                            <i class='tf-icons ti ti-edit'></i>
                        </a>
                        <a data-bs-toggle='modal' data-id='{$row->id_event}' onclick=showURL($(this))  class='cursor-pointer mx-1'>
                            <i class='tf-icons ti ti-grid-pattern'>
                            </i>
                        </a>
                        <a title='Activate' data-url='{$url}' data-function='afterUpdateStatus' class='update-status cursor-pointer mx-1  text-{$color}'>
                            <i class='tf-icons ti {$icon}'></i>
                        </a>
                    </div>";
                return $btn;
            })
            ->rawColumns(['kouta_voucher','status','action','tema_photobooth'])
            ->make(true);
    }

    public function store(EventManagementRequest $request){
        try {
            DB::beginTransaction();

            $idTheme = $request->input('id_theme');
            $request->merge([
                'id_theme' => empty($idTheme) ? null : $idTheme,
            ]);
            
            $event = EventManagement::create($request->all());
            // dd($event);

            if ($event->kouta_voucher > 0) {
                for ($i = 0; $i < $event->kouta_voucher; $i++) {
                    $voucherCode = strtoupper(bin2hex(random_bytes(4)));
                    Vouchers::create([
                        'id_voucher' => (string) Str::uuid(), 
                        'kode_voucher' => $voucherCode,
                        'id_event' => $event->id_event, 
                        'status' => true,
                    ]);
                }
            }

            DB::commit();
            return Response::success(null, 'Data successfully created and vouchers generated!');
        } catch (Exception $e) {
            DB::rollBack();
            return Response::errorCatch($e);
        }
    }


    public function update(EventManagementRequest $request,EventManagement $event_management){
        try {
            DB::beginTransaction();
            if ($request->hasFile('tema_photobooth')) {
                $filePath = $request->file('tema_photobooth')->store('themes', 'public');
                $request->merge(['tema_photobooth' => $filePath]);
            } else {
                $request->merge(['tema_photobooth' => $event_management->tema_photobooth]);
            }
            $event_management->update($request->all());
            $currentVoucherCount = Vouchers::where('id_event',$event_management->id_event)->count();
            if ($event_management->kouta_voucher > $currentVoucherCount) {
                for ($i=$currentVoucherCount; $i < $event_management->kouta_voucher; $i++) { 
                    $voucherCode = strtoupper(bin2hex(random_bytes(4)));
                    Vouchers::create([
                        'id_voucher' => (string) Str::uuid(), 
                        'kode_voucher' => $voucherCode,
                        'id_event' => $event_management->id_event, 
                        'status' => true,
                    ]);
                }
            }else if ($event_management->kouta_voucher < $currentVoucherCount) {
                $excessCount = $currentVoucherCount - $event_management->kouta_voucher;
                $excessVouchers = Vouchers::where('id_event', $event_management->id_event)
                ->orderBy('created_at', 'desc')
                ->orderByRaw("FIELD(status_voucher, false, true)")
                ->take($excessCount)
                ->get();
                // dd($excessVouchers->toArray());
                foreach ($excessVouchers as $voucher) {
                    $voucher->delete();
                }
            }

            if ($event_management->with_voucher == 0) {
                //dd($event_management->toArray());
                $event_management->update(['kouta_voucher' => null]);
                Vouchers::where('id_event', $event_management->id_event)->delete();
            }

            DB::commit();
            return Response::success(null, 'Data successfully updated!');

        } catch (\Throwable $th) {
            DB::rollBack();
            return Response::errorCatch($th);
        }
    }

    public function edit(EventManagement $event_management)
    {
        return $event_management;
    }

    public function update_status(string $id)
    {
        try {
            $data = EventManagement::where('id_event', $id)->first();
            if (!$data) return Response::error(null, 'Data not found!');

            $data->status = !$data->status;
            $data->save();
            return Response::success(null, 'Status successfully changed!');
        } catch (Exception $e) {
            return Response::errorCatch($e);
        }
    }

    public function getTotalPenggunaFromFirestore($id_event)
    {
        $documents = $this->firestore->getDocuments('photo_session');
        
        $count = 0;
        foreach ($documents as $doc) {
            $data = $doc->data();
            if (
                ($data['event_id'] ?? null) === $id_event &&
                in_array($data['statusPayment'] ?? '', ['settlement', 'success with voucher'])
            ) {
                $count++;
            }
        }
        return $count;
    }

    public function getTotalPendapatanFromFirestore($id_event)
    {
        $documents = $this->firestore->getDocuments('photo_session');

        $total = 0;
        foreach ($documents as $doc) {
            $data = $doc->data();
            if (
                ($data['event_id'] ?? null) === $id_event &&
                in_array($data['statusPayment'] ?? '', ['settlement', 'success with voucher'])
            ) {
                $total += (int) ($data['amount'] ?? 0);
            }
        }
        return $total;
    }

    public function show($id_event)
    {
        $data['information'] = [
            [
                'nama_page'=>'Start Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Start.png'
            ],
            [
                'nama_page'=>'Guide Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Guide.png'
            ],
            [
                'nama_page'=>'Payment Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Payment.png'
            ],
            [
                'nama_page'=>'Mode Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Mode.png'
            ],
            [
                'nama_page'=>'Layout Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Layout.png'
            ],
            [
                'nama_page'=>'Take Photo Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Take.png'
            ],
            [
                'nama_page'=>'Preview Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Preview.png'
            ],
            [
                'nama_page'=>'Send Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Send.png'
            ],
            [
                'nama_page'=>'Finish Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Finish.png'
            ],
        ];
        $data['id_event'] = $id_event;
        $data['totalPengguna'] = $this->getTotalPenggunaFromFirestore($id_event);
        $data['totalPendapatan'] = $this->getTotalPendapatanFromFirestore($id_event);
        $data['payments'] = Payments::where('id_event', $id_event)->get();
        $data['event'] = EventManagement::with(['themes','voucher'])->findOrFail($id_event);
        $data['themes'] = Themes::with('imagesTheme')->where('status_theme',1)->get();
        $data['voucherTerpakai']= $data['event']->voucher->where('status_voucher',0)->count();
        $data['voucherBelumTerpakai']= $data['event']->voucher->where('status_voucher',1)->count();
        $totalVouchers = $data['event']->where('id_event', $id_event)->sum('kouta_voucher');
        $data['percentageUsed'] = $totalVouchers > 0 ? ($data['voucherTerpakai'] / $totalVouchers) * 100 : 0;
        return view('event_management.detail', $data);
    }

    public function getPaymentsByIdEvent($id_event)
    {
        $payments = Payments::where('id_event', $id_event);

        return datatables()::of($payments)
            ->addIndexColumn()
            ->editColumn('amount', function ($payment) {
                return number_format($payment->amount, 0, ',', '.');
            })
            ->editColumn('pay_at', function ($payment) {
                return $payment->pay_at;
            })
            ->make(true);
    }

    public function showNamaAcara($id_event){
        $event = EventManagement::find($id_event);
        $eventName = $event ? $event->nama_event : 'Acara Anda';
        return response()->json([
            'event_name'=>$eventName
        ]);
    }
}
