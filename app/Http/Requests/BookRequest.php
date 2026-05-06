<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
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
            'category_id' => 'required',
            'title'       => 'required',
            'author'      => 'required',
            'publisher'   => 'required',
            'year'        => 'required|integer',
            'stock'       => 'required|integer',
            'cover'       => 'image|mimes:jpg,jpeg,png|max:2048',
            'description'=> 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih',
            'title.required'       => 'Judul wajib diisi',
            'author.required'      => 'Penulis wajib diisi',
            'publisher.required'   => 'Penerbit wajib diisi',
            'year.required'        => 'Tahun wajib diisi',
            'year.integer'         => 'Tahun wajib angka',
            'stock.required'       => 'Stok wajib diisi',
            'stock.integer'        => 'Stok wajib angka',
            'cover.image'          => 'File cover harus berupa gambar',
            'cover.mimes'          => 'File cover harus berupa file JPG, JPEG, atau PNG',
            'cover.max'            => 'Ukuran file cover maksimal 2MB',
            'description.required' => 'Deskripsi wajib diisi',
        ];
    }
}