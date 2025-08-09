<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTranslationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $translationId = $this->route('translation') ?? $this->id;
        return [
            'key' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('translations')->where(function ($query) {
                    return $query->where('locale', $this->locale)
                        ->where('context', $this->context);
                })->ignore($translationId),
            ],
            'locale' => 'sometimes|required|string|max:8',
            'value' => 'sometimes|required|string',
            'context' => 'nullable|string|max:255',
        ];
    }
}
