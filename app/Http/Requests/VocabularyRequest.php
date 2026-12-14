<?php

namespace App\Http\Requests;

use App\Models\Vocabulary;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class VocabularyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $updates = [];

        foreach (['word', 'meaning', 'definition', 'example_sentence', 'part_of_speech'] as $field) {
            if ($this->has($field) && is_string($this->input($field))) {
                $trimmed = trim($this->input($field));
                $updates[$field] = ($trimmed === '' && in_array($field, ['example_sentence', 'part_of_speech'], true))
                    ? null
                    : $trimmed;
            }
        }

        if ($updates !== []) {
            $this->merge($updates);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $presence = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'book_id' => [$presence, 'integer', 'exists:books,id'],
            'word' => [$presence, 'string', 'max:255'],
            'meaning' => [$presence, 'string', 'max:255'],
            'definition' => [$presence, 'string'],
            'example_sentence' => ['nullable', 'string'],
            'part_of_speech' => ['nullable', 'string', 'max:64'],
        ];
    }

    /**
     * Prevent duplicate normalized word within the same book (FR-VB-06).
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            /** @var Vocabulary|null $vocabulary */
            $vocabulary = $this->route('vocabulary');
            $bookId = $this->input('book_id', $vocabulary?->book_id);
            $word = $this->input('word', $vocabulary?->word);

            if (!$bookId || !$word) {
                return;
            }

            $normalized = Vocabulary::normalizeWord((string) $word);
            $duplicateQuery = Vocabulary::query()
                ->where('book_id', $bookId)
                ->where('normalized_word', $normalized);

            if ($vocabulary) {
                $duplicateQuery->where('id', '!=', $vocabulary->id);
            }

            if ($duplicateQuery->exists()) {
                $validator->errors()->add('word', 'This word already exists for the selected book.');
            }
        });
    }
}
