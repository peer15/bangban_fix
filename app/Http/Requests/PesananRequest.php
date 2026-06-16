<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'layanan' => ['required', 'in:tambal-ban,isi-angin,ganti-ban'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'catatan_lokasi' => ['nullable', 'string', 'max:500'],
            'pembayaran' => ['required', 'in:tunai,ewallet'],
            'jumlah_ban' => ['nullable', 'integer', 'min:1', 'max:2'],
        ];
    }
}
