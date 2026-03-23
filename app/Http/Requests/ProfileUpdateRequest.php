<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->user();
        
        return [
            // Basic Information
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[+]?[\d\s\-\(\)]+$/'],
            'bio' => ['nullable', 'string', 'max:1000'],
            
            // Personal Information
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'string', 'in:male,female,other'],
            
            // Address Information
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            
            // Social Media
            'website' => ['nullable', 'url', 'max:255'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'twitter' => ['nullable', 'string', 'max:50', 'regex:/^@?[\w]+$/'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:50', 'regex:/^@?[\w\._]+$/'],
            
            // Avatar
            'avatar' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            
            // Password Change (optional)
            'current_password' => ['nullable', 'required_with:new_password', 'current_password'],
            'new_password' => ['nullable', 'confirmed', Password::defaults()],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Your name is required.',
            'email.required' => 'Your email address is required.',
            'email.unique' => 'This email address is already in use.',
            'phone.regex' => 'Please enter a valid phone number.',
            'date_of_birth.before' => 'Date of birth must be before today.',
            'gender.in' => 'Please select a valid gender option.',
            'website.url' => 'Please enter a valid website URL.',
            'linkedin.url' => 'Please enter a valid LinkedIn URL.',
            'facebook.url' => 'Please enter a valid Facebook URL.',
            'twitter.regex' => 'Please enter a valid Twitter username (with or without @).',
            'instagram.regex' => 'Please enter a valid Instagram username (with or without @).',
            'avatar.image' => 'Please upload a valid image file.',
            'avatar.mimes' => 'Avatar must be a JPEG, JPG, PNG, or WebP image.',
            'avatar.max' => 'Avatar size must not exceed 2MB.',
            'current_password.current_password' => 'Current password is incorrect.',
            'new_password.confirmed' => 'Password confirmation does not match.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes(): array
    {
        return [
            'name' => 'name',
            'email' => 'email address',
            'phone' => 'phone number',
            'bio' => 'biography',
            'date_of_birth' => 'date of birth',
            'gender' => 'gender',
            'address' => 'address',
            'city' => 'city',
            'country' => 'country',
            'postal_code' => 'postal code',
            'website' => 'website',
            'linkedin' => 'LinkedIn profile',
            'twitter' => 'Twitter username',
            'facebook' => 'Facebook profile',
            'instagram' => 'Instagram username',
            'avatar' => 'profile picture',
            'current_password' => 'current password',
            'new_password' => 'new password',
        ];
    }
}
