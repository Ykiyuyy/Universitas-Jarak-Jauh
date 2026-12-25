<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Support\DemoData;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        foreach (DemoData::faqCategories() as $category) {
            FaqCategory::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'sort_order' => $category['sort_order'],
                ],
            );
        }

        $categories = FaqCategory::pluck('id', 'slug');

        foreach (DemoData::faqs() as $faq) {
            Faq::updateOrCreate(
                ['slug' => $faq['slug']],
                [
                    'faq_category_id' => $categories[$faq['category']],
                    'question' => $faq['question'],
                    'answer' => $faq['answer'],
                    'is_published' => $faq['is_published'],
                    'sort_order' => $faq['sort_order'],
                ],
            );
        }
    }
}
