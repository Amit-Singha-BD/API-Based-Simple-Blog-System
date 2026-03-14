<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateCategoryRequest extends FormRequest {

    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        return [
            'category_name'        => 'required|string|min:3|max:100|unique:categories,category_name',
            'slug'                 => 'required|string|max:120|unique:categories,slug',
            'category_description' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array {
        return [
            'category_name.required' => 'The category name is required.',
            'category_name.string'   => 'The category name must be a valid text.',
            'category_name.min'      => 'The category name must be at least 3 characters long.',
            'category_name.max'      => 'The category name may not exceed 100 characters.',
            'category_name.unique'   => 'This category name is already taken. Please choose another.',

            'slug.required'          => 'The slug field is required.',
            'slug.string'            => 'The slug must be a valid text.',
            'slug.max'               => 'The slug may not exceed 120 characters.',
            'slug.unique'            => 'This slug is already in use. Please choose a different one.',

            'category_description.string' => 'The description must be a valid text.',
            'category_description.max'    => 'The description may not exceed 1000 characters.',
        ];
    }
}
