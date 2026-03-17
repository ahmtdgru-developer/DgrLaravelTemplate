<?php

namespace App\Presentation\Http\Requests;

use App\Application\Auth\DTOs\RegisterUserData;
use Illuminate\Foundation\Http\FormRequest;

final class RegisterUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:120'],
        ];
    }

    public function toDto(): RegisterUserData
    {
        return new RegisterUserData(
            name: (string) $this->string('name'),
            email: (string) $this->string('email'),
            password: (string) $this->string('password'),
        );
    }
}
