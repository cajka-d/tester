<?php
require __DIR__ . '/partials.php';
pageStart($appData, 'Регистрация', $flash ?? null, $_SESSION['user'] ?? null);
?>

<div class="card auth-card">
    <h1>Регистрация</h1>
    <p class="muted">Создайте аккаунт для оформления заявок на бронирование.</p>

    <form method="post" action="/register" class="form-grid">
        <label>
            <span>ФИО</span>
            <input type="text" name="full_name" value="<?= e(old('full_name')) ?>">
            <?php fieldError($errors, 'full_name'); ?>
        </label>

        <label>
            <span>Телефон</span>
            <input type="text" name="phone" value="<?= e(old('phone')) ?>" placeholder="89991234567">
            <?php fieldError($errors, 'phone'); ?>
        </label>

        <label>
            <span>E-mail</span>
            <input type="email" name="email" value="<?= e(old('email')) ?>">
            <?php fieldError($errors, 'email'); ?>
        </label>

        <label>
            <span>Логин</span>
            <input type="text" name="login" value="<?= e(old('login')) ?>">
            <?php fieldError($errors, 'login'); ?>
        </label>

        <label>
            <span>Пароль</span>
            <input type="password" name="password">
            <?php fieldError($errors, 'password'); ?>
        </label>

        <button class="btn btn-primary" type="submit">Создать пользователя</button>
    </form>

    <p class="switch-link">Уже зарегистрированы? <a href="/login">Авторизация</a></p>
</div>

<?php pageEnd($appData); ?>
