<?php
require __DIR__ . '/partials.php'; 
pageStart($appData, 'Панель администратора', $flash ?? null, $_SESSION['user'] ?? null);
?>

<div class="card">
    <div class="page-head">
        <div>
            <h1>Панель администратора</h1>
            <p class="muted">Просмотр, фильтрация и изменение статусов заявок.</p>
        </div>
    </div>

    <form method="get" action="/admin" class="filters">
        <label>
            <span>Фильтр по статусу</span>
            <select name="status">
                <option value="">Все статусы</option>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= e($status['title']) ?>" <?= $statusFilter === $status['title'] ? 'selected' : '' ?>>
                        <?= e($status['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            <span>Сортировка</span>
            <select name="sort">
                <option value="new" <?= $sort === 'new' ? 'selected' : '' ?>>Сначала новые</option>
                <option value="date_asc" <?= $sort === 'date_asc' ? 'selected' : '' ?>>Дата банкета ↑</option>
                <option value="date_desc" <?= $sort === 'date_desc' ? 'selected' : '' ?>>Дата банкета ↓</option>
                <option value="status" <?= $sort === 'status' ? 'selected' : '' ?>>По статусу</option>
            </select>
        </label>

        <button class="btn btn-primary" type="submit">Применить</button>
    </form>

    <?php if (!$bookings): ?>
        <p class="muted">Заявок пока нет.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Клиент</th>
                        <th>Контакты</th>
                        <th>Дата</th>
                        <th>Оплата</th>
                        <th>Статус</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?= (int)$booking['id'] ?></td>
                            <td><?= e($booking['full_name']) ?></td>
                            <td>
                                <?= e($booking['phone']) ?><br>
                                <?= e($booking['email']) ?>
                            </td>
                            <td><?= date('d.m.Y', strtotime($booking['banquet_date'])) ?></td>
                            <td><?= e($booking['payment_title']) ?></td>
                            <td><span class="status-badge"><?= e($booking['status_title']) ?></span></td>
                            <td>
                                <form method="post" action="/admin/update-status" class="inline-form">
                                    <input type="hidden" name="booking_id" value="<?= (int)$booking['id'] ?>">
                                    <select name="status_id">
                                        <?php foreach ($statuses as $status): ?>
                                            <option value="<?= (int)$status['id'] ?>" <?= (int)$booking['status_id'] === (int)$status['id'] ? 'selected' : '' ?>>
                                                <?= e($status['title']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn btn-secondary" type="submit">Сохранить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php pageEnd($appData); ?>
