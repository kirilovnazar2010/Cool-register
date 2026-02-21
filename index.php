<?php
session_start(); 
if(!isset($_SESSION["count"])){
	$_SESSION["count"]=0;
}
$_SESSION["count"]++;
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Лічильник відвідувань</title>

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
        color: #333;
    }

    .card {
        background: #fff;
        padding: 30px 40px;
        border-radius: 16px;
        width: 100%;
        max-width: 420px;
        text-align: center;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        animation: fadeIn 0.6s ease;
    }

    h1 {
        margin-top: 0;
        font-size: 26px;
        color: #2d2d2d;
    }

    h2 {
        font-size: 20px;
        margin: 20px 0;
        color: #555;
    }

    .count {
        font-size: 36px;
        font-weight: bold;
        color: #667eea;
    }

    .links {
        margin-top: 25px;
        display: flex;
        gap: 15px;
        justify-content: center;
    }

    a {
        text-decoration: none;
        padding: 12px 22px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.25s ease;
    }

    .login {
        background: #667eea;
        color: #fff;
    }

    .login:hover {
        background: #5566d8;
        transform: translateY(-2px);
    }

    .register {
        background: #f3f4f6;
        color: #333;
    }

    .register:hover {
        background: #e5e7eb;
        transform: translateY(-2px);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
</head>

<body>

<div class="card">
    <h1>Лічильник відвідувань</h1>

    <h2>
        Ви відвідали сторінку
        <div class="count"><?php echo $_SESSION["count"]; ?></div>
        раз(и)
    </h2>

    <div class="links">
        <a href="login.php" class="login">Вхід</a>
        <a href="register.php" class="register">Реєстрація</a>
    </div>
</div>

</body>
</html>
