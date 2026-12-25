<?php

namespace App\Http\Requests\Admin;

use App\Models\News;
use App\Support\Slugger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        $news = $this->route('news');

        return $news instanceof News
            ? $this->user()->can('update', $news)
            : $this->user()->can('create', News::class);
    }

    protected function prepareForValidation(): void
    {
        $news = $this->route('news');
        $source = $this->input('slug') ?: $this->input('title', '');

        if ($source !== '') {
            $this->merge([
                'slug' => Slugger::unique(News::class, $source, $news instanceof News ? $news->id : null),
            ]);
        }
    }

    public function rules(): array
    {
        $news = $this->route('news');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('news', 'slug')->ignore($news instanceof News ? $news->id : null)],
            'excerpt' => ['nullable', 'string'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:terbit,draf'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'body.required' => 'Isi berita wajib diisi.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar tidak boleh lebih dari 2 MB.',
            'status.in' => 'Status publikasi tidak valid.',
        ];
    }
}
