<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        $user = $this->route('user');

        return [
            'name' => ['sometimes', 'max:255'],
            'email' => ['sometimes', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'username' => ['sometimes', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'phone' => ['sometimes', 'max:255'],
            'website' => ['sometimes', 'max:255'],
            'street' => ['sometimes', 'max:255'],
            'suite' => ['sometimes', 'max:255'],
            'city' => ['sometimes', 'max:255'],
            'zipcode' => ['sometimes', 'max:255'],
            'geo_lat' => ['sometimes', 'max:255'],
            'geo_lng' => ['sometimes', 'max:255'],
            'company_name' => ['sometimes', 'max:255'],
            'company_catch_phrase' => ['sometimes', 'max:255'],
            'company_bs' => ['sometimes', 'max:255'],
        ];
    }
}
