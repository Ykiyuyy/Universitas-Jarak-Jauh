<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;
use App\Support\Slugger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $facility = $this->route('facility');

        return $facility instanceof Facility
            ? $this->user()->can('update', $facility)
            : $this->user()->can('create', Facility::class);
    }

    protected function prepareForValidation(): void
    {
        $facility = $this->route('facility');
        $source = $this->input('slug') ?: $this->input('name', '');

        if ($source !== '') {
            $this->merge([
                'slug' => Slugger::unique(Facility::class, $source, $facility instanceof Facility ? $facility->id : null),
            ]);
        }
    }

    public function rules(): array
    {
        $facility = $this->route('facility');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('facilities', 'slug')->ignore($facility instanceof Facility ? $facility->id : null)],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image.max' => 'Ukuran gambar tidak boleh lebih dari 2 MB.',
        ];
    }
}
