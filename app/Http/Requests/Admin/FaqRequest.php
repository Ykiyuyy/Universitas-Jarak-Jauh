<?php

namespace App\Http\Requests\Admin;

use App\Models\Faq;
use App\Support\Slugger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        $faq = $this->route('faq');

        return $faq instanceof Faq
            ? $this->user()->can('update', $faq)
            : $this->user()->can('create', Faq::class);
    }

    protected function prepareForValidation(): void
    {
        $faq = $this->route('faq');
        $source = $this->input('slug') ?: $this->input('question', '');

        if ($source !== '') {
            $this->merge([
                'slug' => Slugger::unique(Faq::class, $source, $faq instanceof Faq ? $faq->id : null),
            ]);
        }

        $this->merge([
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    public function rules(): array
    {
        $faq = $this->route('faq');

        return [
            'faq_category_id' => ['required', 'integer', 'exists:faq_categories,id'],
            'question' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('faqs', 'slug')->ignore($faq instanceof Faq ? $faq->id : null)],
            'answer' => ['required', 'string'],
            'is_published' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'faq_category_id.required' => 'Kategori FAQ wajib dipilih.',
            'faq_category_id.exists' => 'Kategori FAQ tidak ditemukan.',
            'question.required' => 'Pertanyaan wajib diisi.',
            'answer.required' => 'Jawaban wajib diisi.',
        ];
    }
}
