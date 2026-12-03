<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request....
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */

    public function rules(): array
{
    $id = $this->route('registration')?->id;

    return [
        'name' => 'required|string|max:100',
        'surname' => 'required|string|max:100',
        'age' => 'required|integer|min:1|max:120',
        'email' => 'required|email|unique:registrations,email,' . $id,
        'gender' => 'required|string',
        'mobile' => 'required|string|max:15',
        'address' => 'required|string',
        'comment' => 'nullable|string',
    ];
}
}
