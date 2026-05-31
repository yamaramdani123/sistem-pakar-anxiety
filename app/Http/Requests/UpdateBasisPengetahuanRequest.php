<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBasisPengetahuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'gejala_id' => 'required|exists:gejalas,id',
            'gangguan_id' => 'required|exists:gangguans,id',
            'nilai_cf_pakar' => 'required|numeric|min:0|max:1',
        ];
    }

    public function messages(): array
    {
        return [
            'gejala_id.required' => 'Gejala wajib dipilih.',
            'gangguan_id.required' => 'Gangguan wajib dipilih.',
            'nilai_cf_pakar.required' => 'Nilai CF Pakar wajib diisi.',
            'nilai_cf_pakar.max' => 'Nilai CF Pakar maksimal 1.',
        ];
    }
}
