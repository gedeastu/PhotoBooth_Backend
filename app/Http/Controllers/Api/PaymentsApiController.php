<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentRequest;
use App\Http\Resources\PaymentsCollection;
use App\Models\Payments;
use Illuminate\Http\Request;

class PaymentsApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        try {
            $payments = Payments::all();
            return new PaymentsCollection(true, 'Data Payments retrieved successfully!', $payments);
        } catch (\Throwable $th) {
            return new PaymentsCollection(false, 'An error occurred while show the data.', null);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PaymentRequest $request)
    {
        try {
            $validated = $request->validated();

            $payments = Payments::create($validated);
            
            return new PaymentsCollection(true,'Payment is Successfully Stored',$payments);
        } catch (\Throwable $th) {
            return new PaymentsCollection(false,  $th, null);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
