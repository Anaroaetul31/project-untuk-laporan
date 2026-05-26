<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PelangganCorporateStoreRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_corporate' => 'required|string|max:255',
            'email_corporate' => 'required|email|unique:pelanggan_corporates,email_corporate',
            'kontak_corporate' => 'required|string|max:20',
            'provinsi_id' => 'required|exists:provinces,id',
            'kota_id' => 'required|exists:cities,id',
            'kecamatan_id' => 'required|exists:districts,id',
            'kelurahan_id' => 'required|exists:villages,id',
            'titik_koordinat' => 'nullable|string|max:255',
            'main_pic_nama' => 'required|string|max:255',
            'main_pic_email' => 'required|email',
            'main_pic_kontak' => 'required|string|max:20',
            'finance_pic_nama' => 'required|string|max:255',
            'finance_pic_email' => 'required|email',
            'finance_pic_kontak' => 'required|string|max:20',
            'technical_pic_nama' => 'required|string|max:255',
            'technical_pic_email' => 'required|email',
            'technical_pic_kontak' => 'required|string|max:20',
            'kode_agent' => 'nullable|string|max:50',
            'syarat_bayar' => 'nullable|string|max:255',
            'tipe_pelanggan' => 'nullable|string|max:50', // U = umum , N = umum non PPN , D = dinas
            'flag' => 'nullable|string|max:50', // FLG001 = Bisnet , FLG002 = Fibertrust, FLG003 = Fiberconnect
        ];
    }

    public function messages(): array
    {
        return [
            'nama_corporate.required' => 'Nama corporate wajib diisi.',
            'email_corporate.required' => 'Email corporate wajib diisi.',
            'email_corporate.email' => 'Email corporate harus berupa alamat email yang valid.',
            'email_corporate.unique' => 'Email corporate sudah digunakan.',
            'kontak_corporate.required' => 'Kontak corporate wajib diisi.',
            'provinsi_id.required' => 'Provinsi wajib dipilih.',
            'provinsi_id.exists' => 'Provinsi yang dipilih tidak valid.',
            'kota_id.required' => 'Kota wajib dipilih.',
            'kota_id.exists' => 'Kota yang dipilih tidak valid.',
            'kecamatan_id.required' => 'Kecamatan wajib dipilih.',
            'kecamatan_id.exists' => 'Kecamatan yang dipilih tidak valid.',
            'kelurahan_id.required' => 'Kelurahan wajib dipilih.',
            'kelurahan_id.exists' => 'Kelurahan yang dipilih tidak valid.',
            'main_pic_nama.required' => 'Nama PIC utama wajib diisi.',
            'main_pic_email.required' => 'Email PIC utama wajib diisi.',
            'main_pic_email.email' => 'Email PIC utama harus berupa alamat email yang valid.',
            'main_pic_kontak.required' => 'Kontak PIC utama wajib diisi.',
            'finance_pic_nama.required' => 'Nama PIC keuangan wajib diisi.',
            'finance_pic_email.required' => 'Email PIC keuangan wajib diisi.',
            'finance_pic_email.email' => 'Email PIC keuangan harus berupa alamat email yang valid.',
            'finance_pic_kontak.required' => 'Kontak PIC keuangan wajib diisi.',
            'technical_pic_nama.required' => 'Nama PIC teknis wajib diisi.',
            'technical_pic_email.required' => 'Email PIC teknis wajib diisi.',
            'technical_pic_email.email' => 'Email PIC teknis harus berupa alamat email yang valid.',
            'technical_pic_kontak.required' => 'Kontak PIC teknis wajib diisi.',
            // Tambahkan pesan error lainnya sesuai kebutuhan
        ];
    }
}
