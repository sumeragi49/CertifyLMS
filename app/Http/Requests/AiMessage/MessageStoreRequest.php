<?php

declare(strict_types=1);

namespace App\Http\Requests\AiMessage;

use App\Models\AiMessage;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class MessageStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', AiMessage::class) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('message') && ! $this->has('content')) {
            $this->merge([
                'content' => $this->input('message'),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'content' => ['required_unless:source,widget', 'nullable', 'string', 'max:2000'],
            'source' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'content' => '質問',
        ];
    }
}
