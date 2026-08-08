<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Data\CourierData;
use App\Helpers\TypeHelper;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

final class StoreCourierRequest extends FormRequest
{
    /**
     * @return array<string, array<mixed>|string|ValidationRule>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:5'],
        ];
    }

    public function fromValidated(): CourierData
    {
        $validated = $this->validated();

        return new CourierData(
            name: TypeHelper::mixedToString($validated['name']),
            code: TypeHelper::mixedToString($validated['code'])
        );
    }
}
