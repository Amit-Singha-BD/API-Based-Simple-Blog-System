<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest {

    public function authorize(): bool{
        return true;
    }

    public function rules(): array{
        return [
            'site_name'         => 'required|string|max:150',
            'tag_line'          => 'nullable|string|max:200',
            'site_description'  => 'nullable|string|max:500',

            'logo'              => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'favicon'           => 'nullable|image|mimes:jpg,jpeg,png,ico|max:1024',

            'facebook_url'      => 'nullable|url|max:255',
            'twitter_url'       => 'nullable|url|max:255',
            'instagram_url'     => 'nullable|url|max:255',
            'linkedin_url'      => 'nullable|url|max:255',
        ];
    }

    public function messages(){
        return [
            'site_name.required'      => 'The site name is required.',
            'site_name.string'        => 'The site name must be valid text.',
            'site_name.max'           => 'The site name may not exceed 150 characters.',

            'tag_line.string'         => 'The tag line must be valid text.',
            'tag_line.max'            => 'The tag line may not exceed 200 characters.',

            'site_description.string' => 'The site description must be valid text.',
            'site_description.max'    => 'The site description may not exceed 500 characters.',

            'logo.image'              => 'The logo must be a valid image file.',
            'logo.mimes'              => 'The logo must be a file of type: jpg, jpeg, png, svg, or webp.',
            'logo.max'                => 'The logo size may not exceed 2MB.',

            'favicon.image'           => 'The favicon must be a valid image file.',
            'favicon.mimes'           => 'The favicon must be a file of type: jpg, jpeg, png, or ico.',
            'favicon.max'             => 'The favicon size may not exceed 1MB.',

            'facebook_url.url'        => 'Please enter a valid Facebook profile URL.',
            'twitter_url.url'         => 'Please enter a valid Twitter profile URL.',
            'instagram_url.url'       => 'Please enter a valid Instagram profile URL.',
            'linkedin_url.url'        => 'Please enter a valid LinkedIn profile URL.',
            'facebook_url.max'        => 'The Facebook profile URL may not exceed 255 characters.',
            'twitter_url.max'         => 'The Twitter profile URL may not exceed 255 characters.',
            'instagram_url.max'       => 'The Instagram profile URL may not exceed 255 characters.',
            'linkedin_url.max'        => 'The LinkedIn profile URL may not exceed 255 characters.',
        ];
    }
}
