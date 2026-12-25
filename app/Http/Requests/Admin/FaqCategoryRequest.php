<?php

namespace App\Http\Requests\Admin;

use App\Models\FaqCategory;
use App\Support\Slugger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FaqCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $category = $this->route('faqCategory');

        return $category instanceof FaqCategory
            ? $this->user()->can('update', $category)
            : $this->user()->can('create', FaqCategory::class);
    }

    protected function prepareForValidation(): void
    {
        $category = $this->route('faqCategory');
        $source = $this->input('slug') ?: $this->input('name', '');

        if ($source !== '') {
            $this->merge([
                'slug' => Slugger::unique(FaqCategory::class, $source, $category instanceof FaqCategory ? $category->id : null),
            ]);
        }
    }

    public function rules(): array
    {
        $category = $this->route('faqCategory');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('faq_categories', 'slug')->ignore($category instanceof FaqCategory ? $category->id : null)],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori wajib diisi.',
            'sort_order.integer' => 'Urutan harus berupa angka.',
        ];
    }
}
