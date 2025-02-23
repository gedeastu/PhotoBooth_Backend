<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ThemesRequest extends FormRequest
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
            'nama_theme' => 'required|string|max:255',
            'start_page_theme'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'guide_page_theme'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'payment_page_theme'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'mode_page_theme'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'layout_page_theme'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'take_page_theme'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'sticker_page_theme'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'send_page_theme'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'finish_page_theme'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
            // 'choose_layout_page_theme'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
            // 'take_photo_page_theme'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
            // 'preview_page_theme'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
            // 'send_photo_page_theme'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
            // 'finish_page_theme'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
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
        ];
    }
}
