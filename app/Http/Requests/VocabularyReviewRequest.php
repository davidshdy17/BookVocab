<?php

namespace App\Http\Requests;

use App\Models\VocabularyReview;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class VocabularyReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'result' => ['required', 'string', 'in:' . implode(',', VocabularyReview::RESULTS)],
        ];
    }
}
