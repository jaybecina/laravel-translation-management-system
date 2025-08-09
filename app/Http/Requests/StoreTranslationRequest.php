<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTranslationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'key' => [
                'required',
                'string',
                'max:255',
                Rule::unique('translations')->where(function ($query) {
                    return $query->where('locale', $this->locale)
                        ->where('context', $this->context);
                }),
            ],
            'locale' => 'required|string|max:8',
            'value' => 'required|string',
            'context' => 'nullable|string|max:255',
        ];
    }
}
