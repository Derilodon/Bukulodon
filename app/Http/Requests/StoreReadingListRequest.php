<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReadingListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'open_library_key' => is_string($this->input('open_library_key'))
                ? trim($this->input('open_library_key'))
                : $this->input('open_library_key'),
            'title' => is_string($this->input('title')) ? trim($this->input('title')) : $this->input('title'),
            'authors' => is_string($this->input('authors')) && trim($this->input('authors')) !== ''
                ? trim($this->input('authors'))
                : null,
            'notes' => is_string($this->input('notes')) && trim($this->input('notes')) !== ''
                ? trim($this->input('notes'))
                : null,
            'first_publish_year' => $this->input('first_publish_year') !== '' ? $this->input('first_publish_year') : null,
            'cover_id' => $this->input('cover_id') !== '' ? $this->input('cover_id') : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'open_library_key' => ['required', 'string', 'regex:/^OL\d+W$/'],
            'title' => ['required', 'string', 'max:255'],
            'authors' => ['nullable', 'string', 'max:500'],
            'first_publish_year' => ['nullable', 'integer', 'min:100', 'max:2100'],
            'cover_id' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'open_library_key.required' => 'Identitas buku tidak ditemukan.',
            'open_library_key.regex' => 'Format ID buku Open Library tidak valid.',
            'title.required' => 'Judul buku wajib tersedia.',
            'notes.max' => 'Catatan maksimal 1000 karakter.',
        ];
    }
}
