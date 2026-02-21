<?php
session_start();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Кабінет користувача</title>

<style>
* {
    box-sizing: border-box;
    font-family: "Segoe UI", Roboto, Arial, sans-serif;
}

body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.card {
    background: #fff;
    width: 100%;
    max-width: 420px;
    padding: 32px 36px;
    border-radius: 16px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    text-align: center;
    animation: fadeIn 0.6s ease;
}

h1 {
    margin-top: 0;
    font-size: 26px;
}

p {
    color: #555;
    font-size: 16px;
}

.actions {
    margin-top: 25px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

a.button {
    text-decoration: none;
    padding: 13px;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.25s ease;
}

.logout {
    background: #ef4444;
    color: #fff;
}

.logout:hover {
    background: #dc2626;
    transform: translateY(-2px);
}

.change {
    background: #f3f4f6;
    color: #333;
}

.change:hover {
    background: #e5e7eb;
    transform: translateY(-2px);
}

.back {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
}

.back:hover {
    text-decoration: underline;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>

<body>

<?php if (isset($_SESSION["login"])): ?>

<div class="card">
    <h1>Привіт, <?php echo htmlspecialchars($_SESSION["login"]); ?> 👋</h1>
    <p>Ви успішно увійшли в систему</p>

    <div class="actions">
        <a href="chenge_password.php" class="button change">Змінити пароль</a>
        <a href="logout.php" class="button logout">Вийти</a>
		<a href="wa.php" class="button logout">Історія IT</a>
    </div>
</div>

<?php else: ?>

<div class="card">
    <h1>Ви ще не увійшли</h1>
    <p>
        Будь ласка, поверніться на
        <a href="login.php" class="back">сторінку входу</a>
    </p>
</div>

<?php endif; ?>

</body>
</html>
