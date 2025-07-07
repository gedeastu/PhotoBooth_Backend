<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Payments;
use App\Services\FirestoreService;
use DB;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    protected FirestoreService $firestore;

    public function __construct(FirestoreService $firestore)
    {
        $this->firestore = $firestore;
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $documents = $this->firestore->getDocuments('photo_session');

        $data['sessions'] = [];
        $data['total_amount'] = 0;

        foreach ($documents as $doc) {
            if ($doc->exists()) {
                $docData = $doc->data();
        
                // Filter: only if statusPayment is "success with voucher" or "settlement"
                if (
                    isset($docData['statusPayment']) &&
                    in_array($docData['statusPayment'], ['success with voucher', 'settlement'])
                ) {
                    $data['sessions'][] = [
                        'id' => $doc->id(),
                        'data' => $docData,
                    ];
                }
                
                // Sum the amount (if it exists and is numeric)
                if (isset($docData['amount']) && is_numeric($docData['amount'])) {
                    $data['total_amount'] += $docData['amount'];
                }
            }
        }

        $data['count'] = count($data['sessions']);
        // dd($data['count']);

        $monthlyData = DB::table('payments')
        ->selectRaw('MONTH(pay_at) as month, SUM(amount) as total')
        ->where('status', 'settlement')
        ->groupBy(DB::raw('MONTH(pay_at)'))
        ->pluck('total', 'month')
        ->toArray();

        // Fill missing months with 0
        $data['monthlyAmounts'] = [];
        for ($i = 1; $i <= 12; $i++) {
            $data['monthlyAmounts'][] = isset($monthlyData[$i]) ? (int) $monthlyData[$i] : 0;
        }
        
        // dd($data['monthlyAmounts']);
        return view('dashboard',$data);
    }

    public function listDataPendapatan(){
        $documents = $this->firestore->getDocuments('photo_session');
        $pendapatanSecaraPerbulan = [];

        foreach ($documents as $doc) {
            if ($doc->exists()) {
                $docData = $doc->data();

                if (
                    isset($docData['amount']) && is_numeric($docData['amount']) && $docData['statusPayment'] === 'settlement' &&
                    isset($docData['pay_with_money_at'])
                ) {
                    $payDate = $docData['pay_with_money_at'];

                    if ($payDate instanceof \Google\Cloud\Core\Timestamp) {
                        $payDate = $payDate->get();
                    } elseif (!is_string($payDate)) {
                        $payDate = '-';
                    }

                    $pendapatanSecaraPerbulan[] = [
                        'id' => $doc->id(),
                        'amount' => $docData['amount'],
                        'pay_with_money_at' => $payDate,
                    ];
                }
            }
        }

        return DataTables::of(collect($pendapatanSecaraPerbulan))
            ->addIndexColumn()
            ->editColumn('amount', function ($row) {
                return 'Rp ' . number_format($row['amount'], 0, ',', '.');
            })
            ->editColumn('pay_at', function ($row) {
                if ($row['pay_with_money_at'] != null) {
                    return '<span>'.$row['pay_with_money_at'].'</span>';
                } else {
                    return '<span>-</span>';
                }
            }) 
            ->make(true);
    }

    public function getChartData(Request $request){
        $year = $request->get('year', now()->year);

        $documents = $this->firestore->getDocuments('photo_session');
        $monthlyUsers = array_fill(1, 12, 0);

        foreach ($documents as $doc) {
            if (!$doc->exists()) continue;

            $docData = $doc->data();

            if (
                isset($docData['statusPayment']) &&
                in_array($docData['statusPayment'], ['success with voucher', 'settlement']) &&
                isset($docData['pay_with_money_at'])
            ) {
                $payDate = $docData['pay_with_money_at'];

                if ($payDate instanceof \Google\Cloud\Core\Timestamp) {
                    $payDate = $payDate->get()->format('Y-m-d H:i:s');
                } elseif (is_string($payDate)) {
                    $payDate = date('Y-m-d H:i:s', strtotime($payDate));
                } else {
                    continue;
                }

                $payYear = (int) date('Y', strtotime($payDate));
                if ($payYear !== (int)$year) continue;

                $month = (int) date('n', strtotime($payDate));
                $monthlyUsers[$month]++;
            }
        }

        $monthlyAmounts = DB::table('payments')
            ->selectRaw('MONTH(pay_at) as month, SUM(amount) as total')
            ->where('status', 'settlement')
            ->whereYear('pay_at', $year)
            ->groupBy(DB::raw('MONTH(pay_at)'))
            ->pluck('total', 'month')
            ->toArray();

        $data['monthlyAmountsArr'] = [];
        for ($i = 1; $i <= 12; $i++) {
            $data['monthlyAmountsArr'][] = isset($monthlyAmounts[$i]) ? (int) $monthlyAmounts[$i] : 0;
        }

        return response()->json([
            'pendapatan' => $data['monthlyAmountsArr'],
            'pengguna' => array_values($monthlyUsers),
        ]);
    }


}
