<?php
namespace App\Core;

class Validator
{
    private array $errors = [];

    public function required(string $field, mixed $value, string $label): self
    {
        if (trim((string) ($value ?? '')) === '') {
            $this->errors[$field] = $label . ' wajib diisi.';
        }
        return $this;
    }

    public function email(string $field, mixed $value, string $label = 'Email'): self
    {
        $val = trim((string) ($value ?? ''));
        if ($val !== '' && !filter_var($val, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $label . ' tidak valid.';
        }
        return $this;
    }

    public function minLength(string $field, mixed $value, int $min, string $label): self
    {
        $val = trim((string) ($value ?? ''));
        if ($val !== '' && mb_strlen($val) < $min) {
            $this->errors[$field] = $label . " minimal {$min} karakter.";
        }
        return $this;
    }

    public function maxLength(string $field, mixed $value, int $max, string $label): self
    {
        $val = trim((string) ($value ?? ''));
        if ($val !== '' && mb_strlen($val) > $max) {
            $this->errors[$field] = $label . " maksimal {$max} karakter.";
        }
        return $this;
    }

    public function inArray(string $field, mixed $value, array $allowed, string $label): self
    {
        if ($value !== '' && $value !== null && !in_array($value, $allowed, true)) {
            $this->errors[$field] = $label . ' tidak valid.';
        }
        return $this;
    }

    public function integerRange(string $field, mixed $value, int $min, int $max, string $label): self
    {
        if ($value === '' || $value === null) {
            return $this;
        }
        if (!is_numeric($value) || (int) $value < $min || (int) $value > $max) {
            $this->errors[$field] = $label . " harus antara {$min} sampai {$max}.";
        }
        return $this;
    }

    public function url(string $field, mixed $value, string $label = 'URL'): self
    {
        $val = trim((string) ($value ?? ''));
        if ($val !== '' && !filter_var($val, FILTER_VALIDATE_URL)) {
            $this->errors[$field] = $label . ' harus berupa URL yang valid (misal https://contoh.id).';
        }
        return $this;
    }

    public function dateNotPast(string $field, mixed $value, string $label): self
    {
        $val = trim((string) ($value ?? ''));
        if ($val === '') {
            return $this;
        }
        $ts = strtotime($val);
        if ($ts === false || date('Y-m-d', $ts) < date('Y-m-d')) {
            $this->errors[$field] = $label . ' tidak boleh di masa lalu.';
        }
        return $this;
    }

    public function addError(string $field, string $message): self
    {
        $this->errors[$field] = $message;
        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
