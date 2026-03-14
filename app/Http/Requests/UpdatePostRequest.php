<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest {

    public function authorize(): bool{
        return true;
    }

    public function rules(): array{
        return [
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'author'      => 'required|string|max:100',
            'category_id' => 'required|integer|exists:categories,id',
            'status'      => 'required|in:published,draft,pending',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(){
        return [
            'title.required'        => 'The title field is required.',
            'title.string'          => 'The title must be a valid text string.',
            'title.max'             => 'The title may not be greater than 255 characters.',

            'description.required'  => 'The description field is required.',
            'description.string'    => 'The description must be a valid text string.',

            'category_id.required'  => 'Please select a category.',
            'category_id.integer'   => 'The selected category is invalid.',
            'category_id.exists'    => 'The selected category does not exist in our records.',

            'author.required'       => 'The author field is required.',
            'author.string'         => 'The author must be a valid text string.',
            'author.max'            => 'The author may not be greater than 100 characters.',

            'status.required'       => 'The status field is required.',
            'status.in'             => 'The selected status is invalid. Please choose a valid option.',

            'image.image'           => 'The uploaded file must be a valid image.',
            'image.mimes'           => 'The image must be a file of type: jpg, jpeg, png, or webp.',
            'image.max'             => 'The image size may not exceed 2MB.',
        ];
    }
}
