<?php

$json_file = 'includes/forum.json';

if (!file_exists($json_file)) {
    if (!is_dir('includes')) { mkdir('includes', 0777, true); }
    file_put_contents($json_file, json_encode([]));
}

// удаление темки
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_thread'])) {
    $thread_id = $_POST['thread_id'];
    $current_data = json_decode(file_get_contents($json_file), true);

    if (is_array($current_data)) {
        $current_data = array_filter($current_data, function($thread) use ($thread_id) {
            return $thread['id'] !== $thread_id;
        });
        //сохранения JSON
        $current_data = array_values($current_data);
        file_put_contents($json_file, json_encode($current_data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    }
    header("Location: index.php#forum");
    exit;
}
//добвление темки
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_thread'])) {
    $category = trim($_POST['category']);
    $title = htmlspecialchars(trim($_POST['title']));
    $nickname = htmlspecialchars(trim($_POST['nickname']));

    if (!empty($title) && !empty($nickname)) {
        $current_data = json_decode(file_get_contents($json_file), true);
        if (!is_array($current_data)) { $current_data = []; }

        $new_thread = [
                'id' => uniqid(),
                'category' => $category,
                'title' => $title,
                'nickname' => $nickname,
                'created_at' => date('d.m.Y H:i')
        ];

        array_unshift($current_data, $new_thread);
        file_put_contents($json_file, json_encode($current_data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        header("Location: index.php#forum");
        exit;
    }
}

$threads = json_decode(file_get_contents($json_file), true);
$news_threads = [];
$chat_threads = [];

if (!empty($threads) && is_array($threads)) {
    foreach ($threads as $thread) {
        if ($thread['category'] === 'news') {
            $news_threads[] = $thread;
        } else {
            $chat_threads[] = $thread;
        }
    }
}

include "includes/header.php";
include "includes/menu.php";

?>


<div class="hero-section">
    <img class='mine' src="img/minecraft2.png" alt="Minecraft">
</div>

<!-- БЛОК 1: Магазин -->
<div class="shop" id="shop">

    <h1 class="section-title">Магазин привилегий</h1>

    <div class="shop-grid">

        <div class="rank">
            <h2>ТОПЧИК</h2>
            <p>9 ₽</p>
            <button>Купить</button>
        </div>

        <div class="rank">
            <h2>ВИП</h2><p>19 ₽</p>
            <button>Купить</button>
        </div>

        <div class="rank">
            <h2>ПРЕМИУМ</h2>
            <p>80 ₽</p>
            <button>Купить</button>
        </div>

        <div class="rank">
            <h2>ОПЕРАТОР</h2>
            <p>200 ₽</p>
            <button>Купить</button>
        </div>

        <div class="rank">
            <h2>АДМИН</h2>
            <p>450 ₽</p>
            <button>Купить</button>
        </div>

        <div class="rank">
            <h2>СОЗДАТЕЛЬ</h2>
            <p>759 ₽</p>
            <button>Купить</button>
        </div>

        <div class="rank">
            <h2>АНТИ-ГРИФЕР</h2>
            <p>1099 ₽</p>
            <button>Купить</button>
        </div>

        <div class="rank">
            <h2>ПАЛАЧ</h2>
            <p>1499 ₽</p>
            <button>Купить</button>
        </div>

        <div class="rank">
            <h2>КАРАТЕЛЬ</h2>
            <p>1799 ₽</p>
            <button>Купить</button>
        </div>

        <div class="rank">
            <h2>ВСЕ МОГУЩИЙ</h2>
            <p>2500 ₽</p>
            <button>Купить</button>
        </div>

    </div>

</div>

<!-- БЛОК 2: Описание привилегии -->
<div class="features-section" id="features">

    <h1 class="section-title">Способности каждой привилегии</h1>

    <div class="features-grid">

        <div class="feature-card f-topchik">
            <h3>ТОПЧИК</h3>
            <ul>
                <li>Доступ к командам /kit top и /top</li>
                <li>До 1 рг привата на 10 000 блоков</li>
                <li>Цветной префикс [ТОПЧИК] в чате</li>
            </ul>
        </div>

        <div class="feature-card f-vip">
            <h3>ВИП</h3>
            <ul>
                <li>Доступ к командам /kit vip и /heal</li>
                <li>До 2 регионов привата по 20 000 блоков</li>
                <li>Все возможности статуса ТОПЧИК</li>
            </ul>
        </div>

        <div class="feature-card f-premium">
            <h3>ПРЕМИУМ</h3>
            <ul>
                <li>Доступ к командам /fly, /kit premium, /god, /feed и /give</li>
                <li>До 4 регионов привата по 50 000 блоков</li>
                <li>Все возможности статуса ТОПЧИК И ВИП</li>
            </ul>
        </div>

        <div class="feature-card f-operator">
            <h3>ОПЕРАТОР</h3>
            <ul>
                <li>Доступ к командам /gm, /kick и /mute</li>
                <li>До 5 регионов привата по 100 000 блоков</li>
                <li>Все возможности статуса ПРЕМИУМ</li>
            </ul>
        </div>

        <div class="feature-card f-admin">
            <h3>АДМИН</h3>
            <ul>
                <li>Доступ к командам /ban, /pardon - /unban, /unmute и /kit admin</li>
                <li>До 6 регионов привата по 200 000 блоков</li>
                <li>Все возможности статуса ОПЕРАТОР</li>
            </ul>
        </div>

        <div class="feature-card f-creator">
            <h3>СОЗДАТЕЛЬ</h3>
            <ul>
                <li>Доступ к командам /vanish, /time, /weather и /tp</li>
                <li>До 8 рг привата по 500 000 блоков</li>
                <li>Все возможности статуса АДМИН</li>
            </ul>
        </div>

        <div class="feature-card f-antigrief">
            <h3>АНТИ-ГРИФЕР</h3>
            <ul>
                <li>Доступ к командам /cape, /kit anti-grifer, /effect и /repair</li>
                <li>До 9 рг по 800 000 блоков</li>
                <li>Все возможности статуса СОЗДАТЕЛЬ</li>
            </ul>
        </div>

        <div class="feature-card f-executioner">
            <h3>ПАЛАЧ</h3>
            <ul>
                <li>Возможность сделать второй ник с помощью /agnick</li>
                <li>Удаление чужих приватов c помощью /rg delete название рг</li>
                <li>Очистка общего игрового чата с помощью /chat clear</li>
                <li>Все возможности статуса АНТИ-ГРИФЕР</li>
            </ul>
        </div>

        <div class="feature-card f-punisher">
            <h3>КАРАТЕЛЬ</h3>
            <ul>
                <li>Смена своего префикса в любое время с /agpref</li>
                <li>Блокировка по IP-адресу для жестких нарушителей</li>
                <li>Все возможности статуса ПАЛАЧ</li>
            </ul>
        </div>

        <div class="feature-card f-almighty">
            <h3>ВСЕ МОГУЩИЙ</h3>
            <ul>
                <li>Доступ к всем командам</li>
                <li>Иммунитет к любым банам, мутам и кикам от других</li>
                <li>Доступ к консольным командам управления сервером</li>
                <li>Абсолютно все возможности предыдущих привилегий</li>
            </ul>
        </div>

    </div>

</div>

<!-- БЛОК 3: Форум -->
<div class="forum-section" id="forum">
    <h1 class="section-title">Форум сообщества</h1>
    <div class="forum-container">

        <!-- для новости -->
        <div class="forum-category">
            <h4>📢 Новости и объявления</h4>
            <?php if (empty($news_threads)): ?>
                <div class="forum-empty-state">Важных новостей пока нет. Следите за обновлениями!</div>
            <?php else: ?>
                <?php foreach ($news_threads as $thread): ?>
                    <div class="forum-thread">
                        <div class="forum-thread-info">
                            <a href="#"><?= $thread['title'] ?></a>
                            <span>От: <?= $thread['nickname'] ?> • <?= $thread['created_at'] ?></span>
                        </div>
                        <!-- Форма удаления -->
                        <form action="index.php#forum" method="POST" class="forum-delete-form">
                            <input type="hidden" name="thread_id" value="<?= $thread['id'] ?>">
                            <button type="submit" name="delete_thread" class="delete-thread-btn">Удалить</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Общение -->

        <div class="forum-category">
            <h4>💬 Общение игроков</h4>
            <?php if (empty($chat_threads)): ?>
                <div class="forum-empty-state">Здесь еще никто не писал. Будьте первым и создайте свою тему ниже!</div>
            <?php else: ?>
                <?php foreach ($chat_threads as $thread): ?>
                    <div class="forum-thread">
                        <div class="forum-thread-info">
                            <a href="#"><?= $thread['title'] ?></a>
                            <span>От: <?= $thread['nickname'] ?> • <?= $thread['created_at'] ?></span>
                        </div>
                        <!-- удалить -->
                        <form action="index.php#forum" method="POST" class="forum-delete-form">
                            <input type="hidden" name="thread_id" value="<?= $thread['id'] ?>">
                            <button type="submit" name="delete_thread" class="delete-thread-btn">Удалить</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>

        <!-- для создание темы -->
        <div class="add-thread-box">

            <h5>Создать новую тему на форуме</h5>

            <form action="index.php#forum" method="POST" class="forum-form">
                <input type="hidden" name="add_thread" value="1">

                <div class="forum-form-group">
                    <input type="text" name="nickname" placeholder="Ваш никнейм" required maxlength="24">
                    <select name="category">
                        <option value="chat">💬 Общение игроков</option>
                        <option value="news">📢 Новости и объявления</option>
                    </select>
                </div>

                <input type="text" name="title" placeholder="Заголовок темы (например: Ищу команду для выживания)..." required maxlength="100">
                <button type="submit" class="forum-btn">Опубликовать на форуме</button>

            </form>

        </div>

    </div>

</div>


<div class="support-section" id="support">

    <h1 class="section-title">Техническая Поддержка</h1>

    <div class="support-box">
        <p>Возникли проблемы с донатом или нашли баг? Напишите нам, мы ответим в течение 15 минут!</p>
        <form class="support-form" action="#" method="POST">
            <input type="text" placeholder="Ваш ник в игре" required>
            <input type="email" placeholder="Ваш Email для связи" required>
            <textarea placeholder="Опишите вашу проблему как можно подробнее..." rows="5" required></textarea>
            <button type="submit" class="support-btn">Отправить тикет</button>

        </form>

    </div>

</div>

<!-- окошка оплаты -->
<div id="payment-modal" class="modal-overlay">

    <div class="modal-box">

        <button class="modal-close">&times;</button>

        <h3 class="modal-title">Покупка привилегии</h3>
        <p class="modal-subtitle">Вы выбрали статус: <span id="selected-rank-name">ТОПЧИК</span></p>

        <form class="modal-form" action="#" method="POST" id="checkout-form">
            <!-- алгоритмзнал, какой товар покупают -->
            <input type="hidden" name="rank_item" id="hidden-rank-input" value="">

            <div class="modal-field">
                <label>Ваш ник на сервере:</label>
                <input type="text" name="player_nickname" required maxlength="24">
            </div>

            <div class="modal-field">
                <label>Пароль от аккаунта (для проверки):</label>
                <input type="password" name="player_password" placeholder="Введите ваш пароль из сервера" required>
            </div>

            <div class="modal-field">

                <label>Выберите способ оплаты:</label>

                <div class="payment-methods">

                    <label class="method-card active">
                        <input type="radio" name="payment_type" value="mir" checked>
                        <span class="method-icon">💳</span>
                        <span class="method-text">Карта МИР</span>
                    </label>

                    <label class="method-card">
                        <input type="radio" name="payment_type" value="visa_master">
                        <span class="method-icon">🇪🇺</span>
                        <span class="method-text">Visa / MasterCard</span>
                    </label>

                    <label class="method-card">
                        <input type="radio" name="payment_type" value="sbp">
                        <span class="method-icon">📲</span>
                        <span class="method-text">СБП</span>
                    </label>

                </div>

            </div>

            <div class="modal-field">

                <label>Номер карты:</label>
                <input type="text" name="card_number" id="card-mask" placeholder="0000 0000 0000 0000" required maxlength="19">

            </div>

            <button type="submit" class="modal-submit-btn">Перейти к оплате (<span id="selected-rank-price">9</span> ₽)</button>
        </form>

    </div>

</div>

<script src="js/scripts.js"></script>


<?php include "includes/footer.php"; ?>

