<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class BookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $updates = [];

        foreach (['title', 'author', 'description', 'cover_url'] as $field) {
            if ($this->has($field) && is_string($this->input($field))) {
                $trimmed = trim($this->input($field));
                $updates[$field] = ($trimmed === '' && in_array($field, ['description', 'cover_url'], true))
                    ? null
                    : $trimmed;
            }
        }

        if ($this->isMethod('post') && !$this->filled('status')) {
            $updates['status'] = Book::STATUS_WANT_TO_READ;
        }

        if ($updates !== []) {
            $this->merge($updates);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $presence = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'title' => [$presence, 'string', 'max:255'],
            'author' => [$presence, 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'total_pages' => [$presence, 'integer', 'min:1'],
            'cover_url' => ['nullable', 'url', 'max:2048'],
            'status' => ['nullable', 'in:' . implode(',', Book::STATUSES)],
        ];
    }

    /**
     * Enforce BR-03: A completed book must have reached its final page.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            if ($this->input('status') !== Book::STATUS_COMPLETED) {
                return;
            }

            /** @var Book|null $book */
            $book = $this->route('book');
            $targetTotalPages = (int) ($this->input('total_pages') ?? ($book?->total_pages ?? 0));
            $highestPageReached = $book ? $book->highestPageReached() : 0;

            if ($targetTotalPages <= 0 || $highestPageReached < $targetTotalPages) {
                $validator->errors()->add(
                    'status',
                    'A book cannot be marked as completed before reaching its final page.'
                );
            }
        });
    }
}
