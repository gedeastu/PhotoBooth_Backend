<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventManagementRequest extends FormRequest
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
            'nama_event' => 'required|string|max:255',
            'kouta_voucher' => 'nullable|integer|min:1',
            'with_voucher' => 'boolean',
            'id_theme' => ['nullable', 'exists:themes,id_theme'],
            'tema_photobooth' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif',
                'max:2048',
            ],
        ];

        if (isset($this->id_event)) {
            $validate['nama_event'] = [
                'required',
                Rule::unique('events')->ignore($this->id_event, 'id_event'),
            ];
        }
        return $validate;
    }

    public function messages()
    {
        return [
            'nama_event.required' => 'Nama event harus diisi.',
            'kouta_voucher.min' => 'Kouta voucher tidak boleh kurang dari 1.',
            'tema_photobooth.image' => 'Tema photobooth harus berupa gambar.',
            'tema_photobooth.mimes' => 'Tema photobooth harus berupa file dengan format jpeg, png, jpg, atau gif.',
            'tema_photobooth.max' => 'Tema photobooth tidak boleh lebih dari 2MB.',
        ];
    }
}
