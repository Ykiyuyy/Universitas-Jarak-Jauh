<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use App\Support\Slugger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        $program = $this->route('studyProgram');

        return $program instanceof StudyProgram
            ? $this->user()->can('update', $program)
            : $this->user()->can('create', StudyProgram::class);
    }

    protected function prepareForValidation(): void
    {
        $program = $this->route('studyProgram');
        $source = $this->input('slug') ?: $this->input('name', '');

        if ($source !== '') {
            $this->merge([
                'slug' => Slugger::unique(StudyProgram::class, $source, $program instanceof StudyProgram ? $program->id : null),
            ]);
        }
    }

    public function rules(): array
    {
        $program = $this->route('studyProgram');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('study_programs', 'slug')->ignore($program instanceof StudyProgram ? $program->id : null)],
            'level' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'level.required' => 'Jenjang wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image.max' => 'Ukuran gambar tidak boleh lebih dari 2 MB.',
        ];
    }
}
