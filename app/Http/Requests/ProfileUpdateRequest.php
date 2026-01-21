<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            // Validasi Data User (Bawaan Laravel)
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],

            // === TAMBAHAN VALIDASI DATA PASIEN ===
            
            // Numeric: Harus angka
            // Min:1 : Minimal 1 kg/cm (biar ga minus)
            'tinggi_badan' => ['nullable', 'numeric', 'min:1'], 
            'berat_badan'  => ['nullable', 'numeric', 'min:1'],
            
            // String: Teks biasa
            'alergi_obat'      => ['nullable', 'string', 'max:255'],
            'riwayat_penyakit' => ['nullable', 'string', 'max:255'],

            // === VALIDASI TANGGAL LAHIR (PENTING) ===
            'tanggal_lahir' => [
                'nullable', 
                'date', 
                'before:today' // <--- INI YANG MENCEGAH TANGGAL MASA DEPAN
            ],
        ];
    }
    
    // Opsional: Custom Pesan Error Bahasa Indonesia
    public function messages(): array
    {
        return [
            'tanggal_lahir.before' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'tinggi_badan.numeric' => 'Tinggi badan harus berupa angka.',
            'berat_badan.numeric'  => 'Berat badan harus berupa angka.',
        ];
    }
}