<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchBooksRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'q' => is_string($this->input('q')) ? trim($this->input('q')) : $this->input('q'),
            'type' => $this->input('type', 'all'),
            'page' => $this->input('page', 1),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'q' => ['required', 'string', 'min:2', 'max:120'],
            'type' => ['required', 'string', 'in:all,title,author'],
            'page' => ['required', 'integer', 'min:1', 'max:50'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'q.required' => 'Masukkan judul buku atau nama penulis terlebih dahulu.',
            'q.min' => 'Kata kunci pencarian minimal 2 karakter.',
            'q.max' => 'Kata kunci pencarian maksimal 120 karakter.',
            'type.in' => 'Filter pencarian tidak valid.',
            'page.integer' => 'Nomor halaman harus berupa angka.',
            'page.min' => 'Nomor halaman minimal 1.',
            'page.max' => 'Halaman pencarian dibatasi maksimal 50.',
        ];
    }
}
