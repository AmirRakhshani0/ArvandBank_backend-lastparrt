<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserprofileSaveValidation extends FormRequest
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
        return [
            'username' => ['required' , 'max:8'],
            'password' => ['required'],
            'phone'    => 'nullable',
            'address'  => 'nullable|string', 
            'email'    => 'nullable|email', 
            'image_url' => 'mimes:jpg,bmp,png,jfif',
            'image_url' => 'image|max:1024'

        ];
    }
}
