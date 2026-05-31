<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGejalaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_gejala' => 'required|string|max:10|unique:gejalas,kode_gejala,' . $this->route('gejalum'),
            'nama_gejala' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'kode_gejala.required' => 'Kode gejala wajib diisi.',
            'kode_gejala.unique' => 'Kode gejala sudah digunakan.',
            'nama_gejala.required' => 'Nama gejala wajib diisi.',
        ];
    }
}
