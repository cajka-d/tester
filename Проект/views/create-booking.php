<?php
require __DIR__ . '/partials.php';
pageStart($appData, 'Оформление заявки', $flash ?? null, $_SESSION['user'] ?? null);
?>

<div class="card">
    <div class="page-head">
		<h1>Оформление заявки</h1>
    </div>

    <form method="post" action="/create-booking" class="form one-columns">
        <label>
            <span>Класс машины</span>
            <select name="type_id">
                <option value="">Выберите класс</option>
                <?php foreach ($typeClass as $type): ?>
                    <option value="<?= (int)$type['id'] ?>" <?= old('type_id') == $type['id'] ? 'selected' : '' ?>>
                        <?= e($type['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php fieldError($errors, 'type_id'); ?>
        </label>

        <label>
            <span>Тип кузова </span>
            <select name="car_id">
                <option value="">Выберите тип кузова</option>
                <?php foreach ($cars as $car): ?>
                    <option value="<?= (int)$car['id'] ?>" <?= old('car_id') == $car['id'] ? 'selected' : '' ?>>
                        <?= e($car['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php fieldError($errors, 'car_id'); ?>
        </label>

        <label>
            <span>Дата и время аренды</span>
            <input type="text" name="banquet_date" placeholder="ДД.ММ.ГГГГ" value="<?= e(old('banquet_date')) ?>">
            <?php fieldError($errors, 'banquet_date'); ?>
        </label>

        <label>
            <span>способ получения</span>
            <select name="get_method_id">
                <option value="">Выберите способ получения</option>
                <?php foreach ($getMethods as $method): ?>
                    <option value="<?= (int)$method['id'] ?>" <?= old('get_method_id') == $method['id'] ? 'selected' : '' ?>>
                        <?= e($method['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php fieldError($errors, 'get_method_id'); ?>
        </label>
		
        <label>
            <span>Способ оплаты</span>
            <select name="payment_method_id">
                <option value="">Выберите способ оплаты</option>
                <?php foreach ($payments as $payment): ?>
                    <option value="<?= (int)$payment['id'] ?>" <?= old('payment_method_id') == $payment['id'] ? 'selected' : '' ?>>
                        <?= e($payment['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php fieldError($errors, 'payment_method_id'); ?>
        </label>


        <button class="btn btn-primary btn-order" type="submit">Отправить</button>
    </form>
</div>

<?php pageEnd($appData); ?>
