<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use MarkupCarve\LaravelCarve\Rules\ValidCarve;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** The body is not trimmed, and `required` misses Unicode spaces such as U+00A0. */
    private static function notBlank(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && Str::trim($value) === '') {
            $fail('validation.required')->translate();
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', self::notBlank(...), new ValidCarve()],
            'comment' => ['nullable', 'string', new ValidCarve(strict: true)],
        ];
    }
}
