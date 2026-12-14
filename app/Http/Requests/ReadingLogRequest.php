<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ReadingLogRequest extends FormRequest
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
        if ($this->has('notes') && is_string($this->input('notes'))) {
            $trimmed = trim($this->input('notes'));
            $this->merge([
                'notes' => $trimmed === '' ? null : $trimmed,
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Book|null $book */
        $book = $this->route('book');
        $maxPages = $book ? $book->total_pages : 1;

        return [
            'started_page' => ['required', 'integer', 'min:1'],
            'ended_page' => ['required', 'integer', 'min:1', 'gte:started_page', 'max:' . $maxPages],
            'reading_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        /** @var Book|null $book */
        $book = $this->route('book');
        $maxPages = $book ? $book->total_pages : 1;

        return [
            'ended_page.max' => "The ended page must not exceed the book's total pages ({$maxPages}).",
        ];
    }
}
