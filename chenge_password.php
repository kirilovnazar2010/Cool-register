<?php
require_once __DIR__."/auth_guard.php";
require_once __DIR__."/lib_users.php";

$login = $_SESSION['login'];
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"]==="POST"){	
	$old  = trim($_POST["old_password"] ?? "");
	$new1 = trim($_POST["new_password"] ?? "");
	$new2 = trim($_POST["new_password2"] ?? "");

	if($old===""||$new1===""||$new2===""){
		$error="Будь ласка, заповніть всі поля!";
	}
	elseif(strlen($new1)<8 || strlen($new2)<8){
		$error="Пароль має бути не менше 8 символів!";
	}
	elseif($new1!==$new2){
		$error="Паролі не співпадають!";
	}
	else{
		$users = load_users();
		if(!array_key_exists($login,$users)){
			$error="Користувача не знайдено";
		}
		elseif(!password_verify($old, $users[$login])){
			$error="Старий пароль неправильний";
		}
		else{
			$users[$login] = password_hash($new1,PASSWORD_DEFAULT);
			save_users($users);
			$success = "Пароль успішно змінено";
		}
	}
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Зміна пароля</title>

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
    max-width: 440px;
    padding: 32px 36px;
    border-radius: 16px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    animation: fadeIn 0.6s ease;
}

h1 {
    margin-top: 0;
    text-align: center;
}

.user {
    text-align: center;
    font-size: 14px;
    color: #555;
    margin-bottom: 20px;
}

label {
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
}

input {
    width: 100%;
    padding: 12px 14px;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 15px;
}

input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102,126,234,0.15);
}

button {
    width: 100%;
    margin-top: 20px;
    padding: 14px;
    border: none;
    border-radius: 12px;
    background: #667eea;
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.2s, background 0.2s;
}

button:hover {
    background: #5566d8;
    transform: translateY(-2px);
}

.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 15px;
}

.success {
    background: #dcfce7;
    color: #166534;
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 15px;
}

.links {
    margin-top: 15px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    text-align: center;
}

.links a {
    color: #667eea;
    font-weight: 600;
    text-decoration: none;
}

.links a:hover {
    text-decoration: underline;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>
</head>

<body>

<div class="card">
<h1>Зміна пароля</h1>

<div class="user">
    Ви увійшли як <strong><?php echo htmlspecialchars($login); ?></strong>
</div>

<?php if($error!==""): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if($success!==""): ?>
    <div class="success"><?php echo htmlspecialchars($success); ?></div>

    <div class="links">
        <a href="welcome.php">Повернутися в кабінет</a>
        <a href="logout.php">Вийти</a>
    </div>

<?php else: ?>

<form method="post">
    <label>Старий пароль</label>
    <input type="password" name="old_password" required>

    <label style="margin-top:15px;">Новий пароль</label>
    <input type="password" name="new_password" required>

    <label style="margin-top:15px;">Повторіть новий пароль</label>
    <input type="password" name="new_password2" required>

    <button type="submit">Змінити пароль</button>
</form>

<?php endif; ?>
</div>

</body>
</html>
