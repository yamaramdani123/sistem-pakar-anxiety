<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiagnosaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_user' => 'required|string|max:100',
            'usia' => 'required|integer|min:1|max:150',
            'jenis_kelamin' => 'required|in:L,P',
            'jawaban' => 'required|array',
            'jawaban.*' => 'required|integer|in:0,1,2,3',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_user.required' => 'Nama lengkap wajib diisi.',
            'usia.required' => 'Usia wajib diisi.',
            'usia.integer' => 'Usia harus berupa angka.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jawaban.required' => 'Semua pertanyaan harus dijawab.',
        ];
    }
}
