<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGangguanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_gangguan' => 'required|string|max:10|unique:gangguans,kode_gangguan,' . $this->route('gangguan'),
            'nama_gangguan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'solusi' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'kode_gangguan.required' => 'Kode gangguan wajib diisi.',
            'kode_gangguan.unique' => 'Kode gangguan sudah digunakan.',
            'nama_gangguan.required' => 'Nama gangguan wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'solusi.required' => 'Solusi wajib diisi.',
        ];
    }
}
