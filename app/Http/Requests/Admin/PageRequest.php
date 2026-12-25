<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $page = $this->route('page');

        return $page instanceof Page
            ? $this->user()->can('update', $page)
            : $this->user()->can('create', Page::class);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul halaman wajib diisi.',
            'body.required' => 'Isi halaman wajib diisi.',
            'image.max' => 'Ukuran gambar tidak boleh lebih dari 2 MB.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
        ];
    }
}
