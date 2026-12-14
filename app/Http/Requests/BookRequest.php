<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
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
            'title'       => [$presence, 'string', 'max:255'],
            'author'      => [$presence, 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'total_pages' => [$presence, 'integer', 'min:1'],
            'cover_url'   => ['nullable', 'url', 'max:2048'],
            'status'      => ['nullable', 'in:reading,completed,abandon,want_to_read']
        ];
    }
    protected function prepareForValidation(): void
        {
            if ($this->isMethod('post') && !$this->filled('status')) {
                $this->merge([
                    'status' => 'want_to_read'
                ]);
            }
        }
}
