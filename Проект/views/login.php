<?php
require __DIR__ . '/partials.php'; 
pageStart($appData, 'Авторизация', $flash ?? null, $_SESSION['user'] ?? null);
?>

<div class="card auth-card">
    <h1>Вход</h1>
    <p class="muted">Введите логин и пароль для доступа к системе.</p>

    <?php if (!empty($errors['auth'])): ?>
        <div class="field-error global-error"><?= e($errors['auth']) ?></div>
    <?php endif; ?>

    <form method="post" action="/login" class="form-grid">
        <label>
            <span>Логин</span>
            <input type="text" name="login" value="<?= e(old('login')) ?>">
        </label>

        <label>
            <span>Пароль</span>
            <input type="password" name="password">
        </label>

        <button class="btn btn-primary" type="submit">Войти</button>
    </form>

    <p class="switch-link">Еще не зарегистрированы? <a href="/register">Регистрация</a></p>
</div>

<?php pageEnd($appData); ?>
