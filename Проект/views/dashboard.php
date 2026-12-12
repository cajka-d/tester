<?php
require __DIR__ . '/partials.php'; 
pageStart($appData, 'Личный кабинет', $flash ?? null, $_SESSION['user'] ?? null);
?>

<div class="grid-layout">
    <section class="card hero-card">
        <div class="page-head">
			<h1>Личный кабинет</h1>
        </div>

		<div class="section-footer">
            <a class="btn btn-primary btn-oder" href="/create-booking">Создать заявку</a>
        </div>
    </section>

    <section class="card">
        <h2>История заявок</h2>

        <?php if (!$bookings): ?>
            <p class="muted">Пока заявок нет.</p>
        <?php else: ?>
            <div class="booking-list">
                <?php foreach ($bookings as $booking): ?>
                    <article class="booking-item">
                        <div class="booking-top">
                            <div>
                                <h3>Заявка №<?= e($booking['numbe']) ?></h3>
                                <p class="muted">
									<strong>Тип класса</strong>
									<?= e($booking['type_class_title']) ?>
								</p>
                                <p class="muted">
									<strong>Тип кузова</strong>
									<?= e($booking['cars_title']) ?>
								</p>
                            </div>
                            <span class="status-badge status-<?= str_replace(' ', '-', mb_strtolower($booking['status_title'])) ?>">
                                <?= e($booking['status_title']) ?>
                            </span>
                        </div>

                        <div class="booking-meta">
                            <span><strong>Дата аренды:</strong> <?= date('d.m.Y', strtotime($booking['banquet_date'])) ?></span>
                            <span><strong>Способ получения:</strong> <?= e($booking['get_methods_title']) ?></span>
                            <span><strong>Способ оплаты:</strong> <?= e($booking['payment_title']) ?></span>
                        </div>

                        <?php if ($booking['review_id']): ?>
                            <div class="review-box done">
                                <strong>Ваш отзыв:</strong>
                                <p>Оценка: <?= (int)$booking['rating'] ?>/5</p>
                                <p><?= e($booking['review_text']) ?></p>
                            </div>
                        <?php elseif ($booking['status_title'] !== 'Новая'): ?>
                            <form method="post" action="/review" class="review-form">
                                <input type="hidden" name="booking_id" value="<?= (int)$booking['id'] ?>">
                                <label>
                                    <span>Оценка</span>
                                    <select name="rating">
                                        <option value="5">5</option>
                                        <option value="4">4</option>
                                        <option value="3">3</option>
                                        <option value="2">2</option>
                                        <option value="1">1</option>
                                    </select>
                                </label>
                                <label class="full-width">
                                    <span>Отзыв</span>
                                    <textarea name="review_text" rows="3" placeholder="Поделитесь впечатлениями"></textarea>
                                </label>
                                <button class="btn btn-secondary" type="submit">Оставить отзыв</button>
                            </form>
                        <?php else: ?>
                            <p class="muted">Отзыв станет доступен после обработки заявки администратором.</p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<script>
let currentSlide = 0;
const slides = document.getElementById('slides');
const totalSlides = slides ? slides.children.length : 0;

function showSlide(index) {
    if (!slides || totalSlides === 0) return;
    if (index >= totalSlides) currentSlide = 0;
    else if (index < 0) currentSlide = totalSlides - 1;
    else currentSlide = index;
    slides.style.transform = `translateX(-${currentSlide * 100}%)`;
}

function nextSlide() { showSlide(currentSlide + 1); }
function prevSlide() { showSlide(currentSlide - 1); }
setInterval(() => nextSlide(), 3000);
</script>

<?php pageEnd($appData); ?>
