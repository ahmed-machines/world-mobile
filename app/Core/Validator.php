<?php

declare(strict_types=1);

namespace App\Core;

class Validator
{
    private array $errors = [];

    public function validate(array $data, array $rules, array $labels = []): bool
    {
        $this->errors = [];

        foreach ($rules as $field => $ruleSet) {
            $value = $data[$field] ?? null;
            $label = $labels[$field] ?? $field;
            $ruleList = is_string($ruleSet) ? explode('|', $ruleSet) : $ruleSet;

            foreach ($ruleList as $rule) {
                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);

                $isEmpty = ($value === null || $value === '');
                if ($name !== 'required' && $isEmpty) {
                    continue;
                }

                match ($name) {
                    'required' => $isEmpty
                        ? $this->addError($field, __('val_required', ['field' => $label]))
                        : null,
                    'email' => !filter_var($value, FILTER_VALIDATE_EMAIL)
                        ? $this->addError($field, __('val_email', ['field' => $label]))
                        : null,
                    'min' => mb_strlen((string) $value) < (int) $param
                        ? $this->addError($field, __('val_min', ['field' => $label, 'param' => $param]))
                        : null,
                    'max' => mb_strlen((string) $value) > (int) $param
                        ? $this->addError($field, __('val_max', ['field' => $label, 'param' => $param]))
                        : null,
                    'numeric' => !is_numeric($value)
                        ? $this->addError($field, __('val_numeric', ['field' => $label]))
                        : null,
                    'positive' => (!is_numeric($value) || (float) $value <= 0)
                        ? $this->addError($field, __('val_positive', ['field' => $label]))
                        : null,
                    'int_min' => (!is_numeric($value) || (int) $value < (int) $param)
                        ? $this->addError($field, __('val_int_min', ['field' => $label, 'param' => $param]))
                        : null,
                    'confirmed' => ($value !== ($data[$field . '_confirmation'] ?? null))
                        ? $this->addError($field, __('val_confirmed', ['field' => $label]))
                        : null,
                    'in' => !in_array((string) $value, explode(',', (string) $param), true)
                        ? $this->addError($field, __('val_in', ['field' => $label]))
                        : null,
                    default => null,
                };
            }
        }

        return empty($this->errors);
    }

    private function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
