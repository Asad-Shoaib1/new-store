<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StoreImageUrl implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && preg_match('~^/media/catalog/[a-zA-Z0-9_-]+\.jpg$~', $value)) {
            return;
        }

        if (! is_string($value) || ! filter_var($value, FILTER_VALIDATE_URL)
            || ! in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true)) {
            $fail('Use a valid HTTP or HTTPS image URL.');
        }
    }
}
