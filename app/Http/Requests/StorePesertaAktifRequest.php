<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePesertaAktifRequest extends FormRequest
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
            'pendaftaran_id' => 'required|exists:pendaftaran,id',
            'pembimbing_id' => 'required|exists:users,id',
            'periode_mulai' => 'required|date|after_or_equal:today',
            'periode_selesai' => 'required|date|after:periode_mulai',
            'catatan' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'pendaftaran_id.required' => 'Pendaftaran harus dipilih',
            'pembimbing_id.required' => 'Pembimbing harus dipilih',
            'periode_mulai.after_or_equal' => 'Periode mulai tidak boleh di masa lalu',
            'periode_selesai.after' => 'Periode selesai harus setelah periode mulai',
        ];
    }
}
