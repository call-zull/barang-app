<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBarangRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $barangId = $this->route('barang')?->id; // dari route model binding
        return [
            'kode_barang' => [
                'required','string','max:50',
                Rule::unique('barangs', 'kode_barang')->ignore($barangId),
            ],
            'nama_barang' => 'required|string|max:150',
            'deskripsi'   => 'nullable|string',
            'jumlah'      => 'required|integer|min:0',
        ];
    }
}