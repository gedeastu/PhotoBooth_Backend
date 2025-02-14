<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VoucherCollection;
use App\Models\Vouchers;
use DB;
use Illuminate\Http\Request;

class VoucherApiController extends Controller
{
    public function index(){
        $vouchers = Vouchers::all();
        return $vouchers;
    }

    public function show($id_event){
        try {
            $vouchersById = DB::table('vouchers')
                ->join('events', 'vouchers.id_event', '=', 'events.id_event')
                ->select('vouchers.*', 'events.nama_event')
                ->where('vouchers.id_event', $id_event)
                ->get();
    
            if ($vouchersById->isEmpty()) {
                return new VoucherCollection(false, 'No vouchers found for this event.', $vouchersById);
            }
    
            return new VoucherCollection(true, 'Data retrieved successfully!', $vouchersById);
        } catch (\Throwable $th) {
            return new VoucherCollection(false, 'Data retrieval failed', $th->getMessage());
        }
    }

    public function update_status(Request $request, $id_event){
        try {
            $vouchersById = DB::table('vouchers')
                ->join('events', 'vouchers.id_event', '=', 'events.id_event')
                ->select('vouchers.*', 'events.nama_event')
                ->where('vouchers.id_event', $id_event)
                ->get();
            $newStatus = $request->input('status_voucher');
            $kode = $request->input('kode_voucher');
            if (is_null($newStatus)) {
                return new VoucherCollection(false, 'Null Founded!', null);
            }

            if ($newStatus !== null) {
                DB::table('vouchers')->where('kode_voucher',$kode)->update(['status_voucher'=>$newStatus]);
            }

            return new VoucherCollection(true, 'Voucher Status Updated!', $vouchersById);
        } catch (\Throwable $th) {
            return new VoucherCollection(false, 'Update is failed', null);
        }
    }

}
