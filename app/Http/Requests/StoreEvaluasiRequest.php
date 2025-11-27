<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEvaluasiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasRole('pembimbing');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'nilai_kompetensi' => 'required|integer|min:0|max:100',
            'nilai_sikap' => 'required|integer|min:0|max:100',
            'catatan' => 'required|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'nilai_kompetensi.required' => 'Nilai kompetensi harus diisi',
            'nilai_kompetensi.integer' => 'Nilai kompetensi harus berupa angka',
            'nilai_kompetensi.min' => 'Nilai kompetensi minimal 0',
            'nilai_kompetensi.max' => 'Nilai kompetensi maksimal 100',
            'nilai_sikap.required' => 'Nilai sikap harus diisi',
            'nilai_sikap.integer' => 'Nilai sikap harus berupa angka',
            'nilai_sikap.min' => 'Nilai sikap minimal 0',
            'nilai_sikap.max' => 'Nilai sikap maksimal 100',
            'catatan.required' => 'Catatan evaluasi harus diisi',
        ];
    }
}
