<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePendaftaranRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasRole('mahasiswa');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'lowongan_id' => 'required|exists:lowongan,id',
            'dokumen_surat' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'dokumen_cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'dokumen_tambahan' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'motivasi' => 'required|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'dokumen_surat.required' => 'Surat lamaran harus diunggah',
            'dokumen_surat.mimes' => 'File surat harus berformat PDF, DOC, atau DOCX',
            'dokumen_cv.required' => 'CV harus diunggah',
            'dokumen_cv.mimes' => 'File CV harus berformat PDF, DOC, atau DOCX',
            'dokumen_tambahan.mimes' => 'File dokumen tambahan harus berformat PDF, DOC, DOCX, JPG, atau PNG',
            'motivasi.required' => 'Motivasi harus diisi',
        ];
    }
}
