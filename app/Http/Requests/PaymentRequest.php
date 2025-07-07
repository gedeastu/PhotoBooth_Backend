<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $validate =  [
            'order_id'          => 'required|string|unique:payments,order_id',
            'payment_type'      => 'required|string',
            'bank'              => 'nullable|string',
            'va_number'         => 'nullable|string',
            'status'            => 'required|string',
            'amount'            => 'required|integer',
            'transaction_type'  => 'nullable|string',
            'pay_at'            => 'nullable|date',
            'id_event' => ['nullable', 'exists:events,id_event'],
            'status_payment'    => 'boolean',
        ];

        if (isset($this->id_payment)) {
            $validate['order_id'] = [
                'required',
                Rule::unique('payments')->ignore($this->id_payment, 'id_payment'),
            ];
        }
        return $validate;
    }
}
