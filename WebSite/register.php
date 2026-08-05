<?php
include "includes/header.php";
include "includes/menu.php";
?>

<div class="auth-container">
    <div class="auth-box">
        <h2>Регистрация</h2>
        <p class="auth-subtitle">Создайте аккаунт для игры на сервере</p>

        <form action="#" method="POST" class="auth-form">
            <div class="form-group">
                <label for="reg-username">Игровой ник:</label>
                <input type="text" id="reg-username" name="username" placeholder="Придумайте ник" required>
            </div>

            <div class="form-group">
                <label for="reg-email">Email адрес:</label>
                <input type="email" id="reg-email" name="email" placeholder="example@mail.ru" required>
            </div>

            <div class="form-group">
                <label for="reg-password">Пароль:</label>
                <input type="password" id="reg-password" name="password" placeholder="Придумайте надежный пароль" required>
            </div>

            <div class="form-group">
                <label for="confirm-password">Повторите пароль:</label>
                <input type="password" id="confirm-password" name="confirm_password" placeholder="Повторите пароль" required>
            </div>

            <button type="submit" class="auth-btn">Зарегистрироваться</button>
        </form>

        <div class="auth-footer">
            Уже есть аккаунт? <a href="login.php">Войти здесь</a>
        </div>
    </div>
</div>

<?php
include "includes/footer.php";
?>
