<?php

namespace App\Http\Requests\Admin;

use App\Models\Announcement;
use App\Support\Slugger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        $announcement = $this->route('announcement');

        return $announcement instanceof Announcement
            ? $this->user()->can('update', $announcement)
            : $this->user()->can('create', Announcement::class);
    }

    protected function prepareForValidation(): void
    {
        $announcement = $this->route('announcement');
        $source = $this->input('slug') ?: $this->input('title', '');

        if ($source !== '') {
            $this->merge([
                'slug' => Slugger::unique(Announcement::class, $source, $announcement instanceof Announcement ? $announcement->id : null),
            ]);
        }
    }

    public function rules(): array
    {
        $announcement = $this->route('announcement');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('announcements', 'slug')->ignore($announcement instanceof Announcement ? $announcement->id : null)],
            'body' => ['required', 'string'],
            'status' => ['required', 'in:terbit,draf'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'body.required' => 'Isi pengumuman wajib diisi.',
            'status.in' => 'Status publikasi tidak valid.',
        ];
    }
}
