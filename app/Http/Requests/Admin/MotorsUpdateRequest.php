<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class MotorsUpdateRequest extends FormRequest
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
            'nama_motor'=> 'required',
            'harga_sewa' => 'required',
            'gambar'=> 'required|image',
            'bahan_bakar'=> 'required',
            'transmisi' => 'required',
            'status'=> 'required',
            'deskripsi' => 'required',
            'kapasitas_mesin' => 'required',
        ];
    }
}
