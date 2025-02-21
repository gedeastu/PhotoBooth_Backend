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

    // public function update_status(Request $request, $id_event){
    //     try {
    //         $newStatus = $request->input('status_voucher');
    //         $kode = $request->input('kode_voucher');
    //         $vouchers = DB::table('vouchers')
    //             ->join('events', 'vouchers.id_event', '=', 'events.id_event')
    //             ->select('vouchers.*', 'events.nama_event');
    //         $voucherByKodeVoucher = $vouchers->where('vouchers.id_event', $id_event)->where('vouchers.kode_voucher', operator: $kode);

    //         $statusVoucher = DB::table('vouchers')->select('vouchers.status_voucher')->where('vouchers.kode_voucher', operator: $kode);
            
    //         if ($statusVoucher->get() === 0 || $statusVoucher->get() === false) {
    //             return new VoucherCollection(false,'Voucher is already used', []);
    //         }

    //         if (is_null($newStatus)) {
    //             return new VoucherCollection(false, 'the null status founded!', null);
    //         }
    //         $voucherByKodeVoucher->update(['status_voucher'=>$newStatus]);
    //         return new VoucherCollection(true, 'Voucher Status Updated!', $voucherByKodeVoucher->get());
    //     } catch (\Throwable $th) {
    //         return new VoucherCollection(false, 'Update is failed', null);
    //     }
    // }

    public function update_status(Request $request, $id_event){
        try {
            $newStatus = $request->input('status_voucher');
            $kode = $request->input('kode_voucher');
            $vouchers = DB::table('vouchers')
                ->join('events', 'vouchers.id_event', '=', 'events.id_event')
                ->select('vouchers.*', 'events.nama_event');
            $voucherByKodeVoucher = $vouchers->where('vouchers.id_event', $id_event)
                ->where('vouchers.kode_voucher', $kode)->where('events.status',true)
                ->first();
            if (!$voucherByKodeVoucher) {
                return response()->json([
                    'success' => false,
                    'message' => 'Voucher not found.',
                ], 404);
            }
            if ($voucherByKodeVoucher->status_voucher == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Voucher is already used.',
                 ], 400);
            }
            if (is_null($newStatus)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Status input is Null.',
                ], 404);
            }
            DB::table('vouchers')
                ->where('kode_voucher', $kode)
                ->update(['status_voucher' => $newStatus]);
            return new VoucherCollection(true, 'Voucher Status Updated!', [$voucherByKodeVoucher]);
        } catch (\Throwable $th) {
            return new VoucherCollection(false, 'Update failed', null);
        }
    }


}
