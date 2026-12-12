<?php
function pageStart(array $appData, string $title, ?array $flash = null, ?array $user = null): void
{
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <header>
		<div class="topbar">
			<div class="leftbar">
				<img class="logo" src="/assets/images/logo.png" alt="Logo">
				<div>
					<div class="brand"><?= $appData['name'] ?></div>
					<div class="subtitle"><?= $appData['subtitle'] ?></div>
				</div>
			</div>
			<nav class="nav">
				<?php if ($user): ?>
					<?php if (($user['role'] ?? '') === 'admin'): ?>
						<a href="/admin">Админ-панель</a>
					<?php else: ?>
						<a href="/dashboard">Личный кабинет</a>
						<a href="/create-booking">Новая заявка</a>
					<?php endif; ?>
					<a href="/logout">Выход</a>
				<?php else: ?>
					<a href="/login">Вход</a>
					<a href="/register">Регистрация</a>
				<?php endif; ?>
			</nav>
		</div>
    </header>

    <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['message']) ?></div>
    <?php endif; ?>
	
	<main>
<?php
}

function pageEnd(array $appData): void
{
?>
	</main>
	
	<footer>
		<div class="footer">
			<p>&copy; 2026 <?= $appData['name'] ?>
			</p>
		</div>
	</footer>
</div>


</body>
</html>
<?php
}

function fieldError(array $errors, string $key): void
{
    if (!empty($errors[$key])) {
        echo '<div class="field-error">' . htmlspecialchars($errors[$key]) . '</div>';
    }
}
