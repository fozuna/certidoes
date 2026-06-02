<?php

class Validator
{
    private array $errors = [];

    public function validate(array $data, array $rules): bool
    {
        foreach ($rules as $field => $fieldRules) {
            $value = trim((string) ($data[$field] ?? ''));
            foreach ($fieldRules as $rule) {
                [$name, $parameter] = array_pad(explode(':', $rule, 2), 2, null);
                $this->applyRule($field, $value, $name, $parameter, $data);
            }
        }

        return $this->errors === [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    private function applyRule(string $field, string $value, string $rule, ?string $parameter, array $data): void
    {
        if ($rule === 'nullable' && $value === '') {
            return;
        }

        if ($rule === 'required' && $value === '') {
            $this->errors[$field][] = 'Campo obrigatorio.';
            return;
        }

        if ($value === '') {
            return;
        }

        if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = 'E-mail invalido.';
        }

        if ($rule === 'max' && mb_strlen($value) > (int) $parameter) {
            $this->errors[$field][] = 'Tamanho maximo excedido.';
        }

        if ($rule === 'min' && mb_strlen($value) < (int) $parameter) {
            $this->errors[$field][] = 'Tamanho minimo nao atingido.';
        }

        if ($rule === 'date' && strtotime($value) === false) {
            $this->errors[$field][] = 'Data invalida.';
        }

        if ($rule === 'cnpj' && !preg_match('/^\d{14}$/', only_numbers($value))) {
            $this->errors[$field][] = 'CNPJ invalido.';
        }

        if ($rule === 'in') {
            $allowed = explode(',', (string) $parameter);
            if (!in_array($value, $allowed, true)) {
                $this->errors[$field][] = 'Valor nao permitido.';
            }
        }

        if ($rule === 'confirmed') {
            $confirmation = (string) ($data[$field . '_confirmation'] ?? '');
            if ($value !== $confirmation) {
                $this->errors[$field][] = 'Confirmacao divergente.';
            }
        }
    }
}
