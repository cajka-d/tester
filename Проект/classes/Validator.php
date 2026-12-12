<?php

class Validator
{
    private array $errors = [];

    public function required(string $field, mixed $value, string $label): void
    {
        if (trim((string)$value) === '') {
            $this->errors[$field] = "Поле «{$label}» обязательно для заполнения.";
        }
    }

    public function login(string $login): void
    {
        if (!preg_match('/^[a-zA-Z0-9]{6,}$/', $login)) {
            $this->errors['login'] = 'Логин должен содержать латинские буквы и цифры, минимум 6 символов.';
        }
    }

    public function password(string $password): void
    {
        if (mb_strlen($password) < 8) {
            $this->errors['password'] = 'Пароль должен содержать минимум 8 символов.';
        }
    }

    public function email(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = 'Введите корректный e-mail.';
        }
    }

    public function phone(string $phone): void
    {
        if (!preg_match('/^8?[0-9\-\(\)\s]{10,20}$/', $phone)) {
            $this->errors['phone'] = 'Введите корректный номер телефона.';
        }
    }

    public function date(string $date): void
    {
        $dt = DateTime::createFromFormat('d.m.Y', $date);
        if (!$dt || $dt->format('d.m.Y') !== $date) {
            $this->errors['banquet_date'] = 'Дата должна быть в формате ДД.ММ.ГГГГ.';
        }
    }

    public function rating(int|string $rating): void
    {
        $value = (int) $rating;
        if ($value < 1 || $value > 5) {
            $this->errors['rating'] = 'Оценка должна быть от 1 до 5.';
        }
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }
}
