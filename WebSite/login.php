<?php
include "includes/header.php";
include "includes/menu.php";
?>

<div class="auth-container">
    <div class="auth-box">
        <h2>Авторизация</h2>
        <p class="auth-subtitle">Войдите в свой аккаунт ExampleCraft</p>

        <form action="#" method="POST" class="auth-form">
            <div class="form-group">
                <label for="username">Игровой ник:</label>
                <input type="text" id="username" name="username" placeholder="Введите ваш ник" required>
            </div>

            <div class="form-group">
                <label for="password">Пароль:</label>
                <input type="password" id="password" name="password" placeholder="Введите пароль" required>
            </div>

            <button type="submit" class="auth-btn">Войти</button>
        </form>

        <div class="auth-footer">
            Еще не зарегистрированы? <a href="register.php">Создать аккаунт</a>
        </div>
    </div>
</div>

<?php
include "includes/footer.php";
?>
