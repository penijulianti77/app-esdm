<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLowonganRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasRole(['admin_eselon2', 'admin_eselon3']);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'eselon3_id' => 'required|exists:eselon3,id',
            'posisi' => 'required|string|max:100',
            'deskripsi' => 'required|string|max:2000',
            'kuota' => 'required|integer|min:1|max:100',
            'pendidikan_minimal' => 'required|string|in:SMA,D3,S1,S2,S3',
            'durasi_bulan' => 'required|integer|min:1|max:24',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'persyaratan' => 'nullable|string|max:2000',
            'benefit' => 'nullable|string|max:1000',
            'eselon3_id' => ['required', 'exists:eselon3,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'eselon3_id.required' => 'Bidang harus dipilih',
            'posisi.required' => 'Posisi harus diisi',
            'kuota.required' => 'Kuota harus diisi',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh di masa lalu',
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai',
        ];
    }
}
