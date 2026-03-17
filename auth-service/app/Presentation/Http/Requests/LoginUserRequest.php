<?php

namespace App\Presentation\Http\Requests;

use App\Application\Auth\DTOs\LoginUserData;
use Illuminate\Foundation\Http\FormRequest;

final class LoginUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:120'],
            'device_name' => ['nullable', 'string', 'max:120'],
        ];
    }

    public function toDto(): LoginUserData
    {
        return new LoginUserData(
            email: (string) $this->string('email'),
            password: (string) $this->string('password'),
            deviceName: $this->filled('device_name') ? (string) $this->string('device_name') : 'api-client',
        );
    }
}
