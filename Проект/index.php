<?php

$config = require __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name($config['app']['session_name']);
    session_start();
}

require __DIR__ . '/classes/Database.php';
require __DIR__ . '/classes/Auth.php';
require __DIR__ . '/classes/Validator.php';
require __DIR__ . '/classes/Router.php';

$db = new Database($config['db']);
$auth = new Auth($db);
$router = new Router();

function redirectTo(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_POST[$key] ?? $default;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function render(string $view, array $data = []): void
{
    extract($data);
    $flash = getFlash();
    require __DIR__ . '/views/' . $view . '.php';
}

function requireAuth(Auth $auth): void
{
    if (!$auth->check()) {
        setFlash('error', 'Сначала войдите в аккаунт.');
        redirectTo('/login');
    }
}

function requireAdmin(Auth $auth): void
{
    if (!$auth->check() || !$auth->isAdmin()) {
        setFlash('error', 'Доступ только для администратора.');
        redirectTo('/login');
    }
}

$router->get('/', function () use ($auth) {
    if ($auth->check()) {
        if ($auth->isAdmin()) {
            redirectTo('/admin');
        }
        redirectTo('/dashboard');
    }
    redirectTo('/login');
});

$router->get('/register', function ()  use ($config) {
    render('register', [
		'appData' => $config['app'],
        'errors' => []
    ]);
});

$router->post('/register', function () use ($auth) {
    $validator = new Validator();

    $validator->required('full_name', $_POST['full_name'] ?? '', 'ФИО');
    $validator->required('phone', $_POST['phone'] ?? '', 'Телефон');
    $validator->required('email', $_POST['email'] ?? '', 'E-mail');
    $validator->required('login', $_POST['login'] ?? '', 'Логин');
    $validator->required('password', $_POST['password'] ?? '', 'Пароль');

    $validator->login($_POST['login'] ?? '');
    $validator->password($_POST['password'] ?? '');
    $validator->email($_POST['email'] ?? '');
    $validator->phone($_POST['phone'] ?? '');

    if (!$validator->passes()) {
        render('register', [
            'errors' => $validator->errors()
        ]);
        return;
    }

    $result = $auth->register($_POST);

    if ($result === false) {
        render('register', [
            'errors' => ['login' => 'Пользователь с таким логином уже существует.']
        ]);
        return;
    }

    setFlash('success', 'Регистрация прошла успешно. Теперь войдите в систему.');
    redirectTo('/login');
});

$router->get('/login', function () use ($config) {
    render('login', [
		'appData' => $config['app'],
        'errors' => []
    ]);
});

$router->post('/login', function () use ($auth) {
    $login = trim($_POST['login'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$auth->login($login, $password)) {
        render('login', [
            'errors' => ['auth' => 'Неверный логин или пароль.']
        ]);
        return;
    }

    if ($auth->isAdmin()) {
        redirectTo('/admin');
    }

    redirectTo('/dashboard');
});

$router->get('/logout', function () use ($auth) {
    $auth->logout();
    session_name('app_session');
    session_start();
    setFlash('success', 'Вы вышли из аккаунта.');
    redirectTo('/login');
});

$router->get('/create-booking', function () use ($config, $auth, $db) {
    requireAuth($auth);

    $typeClass = $db->getAll('type_class', '1', [], 'title ASC');
    $cars = $db->getAll('cars', '1', [], 'title ASC');
    $getMethods = $db->getAll('get_methods', '1', [], 'title ASC');
    $payments =  $db->getAll('payment_methods', '1', [], 'id ASC');

    render('create-booking', [
		'appData' => $config['app'],
        'errors' => [],
        'typeClass' => $typeClass,
        'cars' => $cars,
        'getMethods' => $getMethods,
        'payments' => $payments,
    ]);
});

$router->post('/create-booking', function () use ($auth, $db) {
    requireAuth($auth);

    $validator = new Validator();
    $validator->required('type_id', $_POST['type_id'] ?? '', 'Класс машины');
    $validator->required('car_id', $_POST['car_id'] ?? '', 'Тип кузова');
    $validator->required('get_method_id', $_POST['get_method_id'] ?? '', 'Способ получения');
    $validator->required('payment_method_id', $_POST['payment_method_id'] ?? '', 'Способ оплаты');
    $validator->required('banquet_date', $_POST['banquet_date'] ?? '', 'Дата аренды');

    $typeClass = $db->getAll('type_class', '1', [], 'title ASC');
    $cars = $db->getAll('cars', '1', [], 'title ASC');
    $getMethods = $db->getAll('get_methods', '1', [], 'title ASC');
    $payments = $db->getAll('payment_methods', '1', [], 'id ASC');

    if (!$validator->passes()) {
        render('create-booking', [
            'errors' => $validator->errors(),
            'typeClass' => $typeClass,
            'cars' => $cars,
            'getMethods' => $getMethods,
            'payments' => $payments,
        ]);
        return;
    }

    $date = DateTime::createFromFormat('d.m.Y', $_POST['banquet_date'])->format('Y-m-d');
    $newStatus = $db->getOne('booking_statuses', 'title = :title', ['title' => 'Новая']);

    $db->create('bookings', [
        'user_id' => $auth->id(),
        'type_class_id' => (int) $_POST['type_id'],
        'car_id' => (int) $_POST['car_id'],
        'get_methods_id' => (int) $_POST['get_method_id'],
        'payment_method_id' => (int) $_POST['payment_method_id'],
        'status_id' => (int) $newStatus['id'],
        'banquet_date' => $date
    ]);

    setFlash('success', 'Заявка успешно отправлена администратору.');
    redirectTo('/dashboard');
});

$router->get('/dashboard', function () use ($config, $auth, $db) {
    requireAuth($auth);

	$bookings = $db->query(
        'SELECT b.id, b.banquet_date, b.created_at,
				   b.id AS numbe,
				   c.title AS cars_title,
				   tc.title AS type_class_title,
				   gm.title AS get_methods_title,
				   pm.title AS payment_title,
				   bs.title AS status_title,
				   r.id AS review_id, r.rating, r.review_text
			FROM bookings b
			INNER JOIN cars c ON c.id = b.car_id
			INNER JOIN type_class tc ON tc.id = b.type_class_id
			INNER JOIN get_methods gm ON gm.id = b.get_methods_id
			INNER JOIN payment_methods pm ON pm.id = b.payment_method_id
			INNER JOIN booking_statuses bs ON bs.id = b.status_id
			LEFT JOIN reviews r ON r.booking_id = b.id
			WHERE b.user_id = :user_id
			ORDER BY b.created_at DESC',
        ['user_id' => $auth->id()]
    );


    render('dashboard', [
		'appData' => $config['app'],
        'user' => $auth->user(),
        'bookings' => $bookings,
    ]);
});

$router->post('/review', function () use ($auth, $db) {
    requireAuth($auth);

    $validator = new Validator();
    $validator->required('booking_id', $_POST['booking_id'] ?? '', 'Заявка');
    $validator->required('rating', $_POST['rating'] ?? '', 'Оценка');
    $validator->required('review_text', $_POST['review_text'] ?? '', 'Отзыв');
    $validator->rating($_POST['rating'] ?? 0);

    if (!$validator->passes()) {
        setFlash('error', implode(' ', $validator->errors()));
        redirectTo('/dashboard');
    }

    $booking = $db->query(
        'SELECT b.id, b.user_id, bs.title AS status_title
         FROM bookings b
         INNER JOIN booking_statuses bs ON bs.id = b.status_id
         WHERE b.id = :id AND b.user_id = :user_id',
        [
            'id' => (int) $_POST['booking_id'],
            'user_id' => $auth->id()
        ]
    );

    if (!$booking) {
        setFlash('error', 'Заявка не найдена.');
        redirectTo('/dashboard');
    }

    if ($booking[0]['status_title'] === 'Новая') {
        setFlash('error', 'Оставить отзыв можно только после обработки заявки администратором.');
        redirectTo('/dashboard');
    }

    $exists = $db->getOne('reviews', 'booking_id = :booking_id', ['booking_id' => (int) $_POST['booking_id']]);
    if ($exists) {
        setFlash('error', 'Для этой заявки отзыв уже добавлен.');
        redirectTo('/dashboard');
    }

    $db->create('reviews', [
        'booking_id' => (int) $_POST['booking_id'],
        'user_id' => $auth->id(),
        'rating' => (int) $_POST['rating'],
        'review_text' => trim($_POST['review_text'])
    ]);

    setFlash('success', 'Спасибо! Ваш отзыв сохранен.');
    redirectTo('/dashboard');
});

$router->get('/admin', function () use ($config, $auth, $db) {
    requireAdmin($auth);

    $statusFilter = $_GET['status'] ?? '';
    $sort = $_GET['sort'] ?? 'new';

    $orderBy = match ($sort) {
        'date_asc' => 'b.banquet_date ASC',
        'date_desc' => 'b.banquet_date DESC',
        'status' => 'bs.title ASC',
        default => 'b.created_at DESC',
    };

    $params = [];
    $where = '1';

    if ($statusFilter !== '') {
        $where .= ' AND bs.title = :status';
        $params['status'] = $statusFilter;
    }

    $bookings = $db->query(
        "SELECT b.id, b.banquet_date, b.created_at,
                u.full_name, u.phone, u.email,
                pm.title AS payment_title,
                bs.title AS status_title,
                bs.id AS status_id
         FROM bookings b
         INNER JOIN users u ON u.id = b.user_id
         INNER JOIN payment_methods pm ON pm.id = b.payment_method_id
         INNER JOIN booking_statuses bs ON bs.id = b.status_id
         WHERE {$where}
         ORDER BY {$orderBy}",
        $params
    );

    $statuses = $db->getAll('booking_statuses', '1', [], 'id ASC');

    render('admin', [
		'appData' => $config['app'],
        'bookings' => $bookings,
        'statuses' => $statuses,
        'statusFilter' => $statusFilter,
        'sort' => $sort,
    ]);
});

$router->post('/admin/update-status', function () use ($auth, $db) {
    requireAdmin($auth);

    $bookingId = (int) ($_POST['booking_id'] ?? 0);
    $statusId = (int) ($_POST['status_id'] ?? 0);

    if ($bookingId <= 0 || $statusId <= 0) {
        setFlash('error', 'Некорректные данные для обновления статуса.');
        redirectTo('/admin');
    }

    $db->update('bookings', ['status_id' => $statusId], 'id = :id', ['id' => $bookingId]);
    setFlash('success', 'Статус заявки обновлен.');
    redirectTo('/admin');
});

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
