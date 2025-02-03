<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventManagementRequest;
use App\Models\EventManagement;
use Illuminate\Support\Facades\DB;
use App\Helpers\Response;
use Exception;

class EventManagementController extends Controller
{
    public function index()
    {
        return view('event_management.index');
    }

    public function list(){
        $event = new EventManagement;

        if(request()->has('status')){
            $event = $event->where('status', request()->status);
        }

        return datatables()->of($event->get())
            ->addIndexColumn()
            ->editColumn('kouta_voucher',function($event){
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
                if ($event_management->tema_photobooth) {
                    return '<a href="#" class="view-image mx-auto"  data-image-url="' . asset('storage' . $event_management->tema_photobooth) . '" data-bs-toggle="modal" data-bs-target="#imageModal">
                    <i class="tf-icons ti ti-link"></i>
                    Link Tema
                    </a>';   # code...
                }else{
                    return '<span class="badge rounded-pill bg-label-success">No Theme</span>';
                }
            })            
            ->addColumn('action', function ($row) {
                    $icon = ($row->status) ? "ti-circle-x" : "ti-circle-check";
                    $color = ($row->status) ? "danger" : "success";
                    
                    $url = route('event_management.update-status', $row->id_event);

                    $btn = "<div class='d-flex justfiy-content-center'>
                        <a data-bs-toggle='modal' data-id='{$row->id_event}' class='cursor-pointer mx-1 text-primary'>
                            <i class='tf-icons ti ti-file-text'></i>
                            
                        </a>
                        <a data-bs-toggle='modal' data-id='{$row->id_event}' onclick=edit($(this)) class='cursor-pointer mx-1 text-warning'>
                            <i class='tf-icons ti ti-edit'></i>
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

    public function store(EventManagementRequest $request)
    {
        try {
            DB::beginTransaction();
            if ($request->hasFile('tema_photobooth')) {
                $filePath = $request->file('tema_photobooth')->store('themes', 'public');
                $request->merge(['tema_photobooth' => $filePath]);
            }

            $event = EventManagement::create($request->all());
            $data = [
                'table'=>'#event-table'
            ];
            DB::commit();
            return Response::success($data, 'Data successfully created!');
        } catch (\Throwable $th) {
            DB::rollBack();
            return Response::errorCatch($th);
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

            DB::commit();
            $data = [
                'table'=>'#event-table'
            ];

            return Response::success($data, 'Data successfully updated!');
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
}
