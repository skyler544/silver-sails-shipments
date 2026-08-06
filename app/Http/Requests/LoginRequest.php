<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Data\LoginData;
use App\Helpers\TypeHelper;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

final class LoginRequest extends FormRequest
{
    /**
     * @return array<string, array<mixed>|string|ValidationRule>
     */
    public function rules(): array
    {
        return [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    public function fromValidated(): LoginData
    {
        $validated = $this->validated();

        return new LoginData(
            username: TypeHelper::mixedToString($validated['username']),
            password: TypeHelper::mixedToString($validated['password'])
        );
    }
}
