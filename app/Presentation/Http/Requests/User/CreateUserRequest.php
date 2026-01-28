<?php

declare(strict_types=1);

namespace App\Presentation\Http\Requests\User;

use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class CreateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('users.create');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . UserModel::class . ',email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ];
    }
}
