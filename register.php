<?php
session_start();
require_once __DIR__."/lib_users.php";

$error="";
$success="";

if ($_SERVER["REQUEST_METHOD"]=="POST"){	
	$login=trim($_POST["login"]??"");
	$password=trim($_POST["password"]??"");
	$password2=trim($_POST["password2"]??"");

	if($login===""||$password===""||$password2===""){
		$error="Будь ласка, заповніть логін і пароль!";
	}
	elseif(strlen($login)<5){
		$error="Логін має бути не менше 5 символів!";
	}
	elseif(strlen($password)<8){
		$error="Пароль має бути не менше 8 символів!";
	}
	elseif($password!==$password2){
		$error="Паролі не співпадають!";
	}
	else{
		$users=load_users();
		if (array_key_exists($login,$users)) {
			$error="Такий логін вже існує!";
		}
		else{
			$hash=password_hash($password,PASSWORD_DEFAULT);
			$users[$login]=$hash;
			if(save_users($users)){
				$success="Реєстрація успішна!";
			}
			else{
				$error="Не вдалося зберегти дані!";
			}	
		}
	}
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Реєстрація</title>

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
    padding: 30px 35px;
    border-radius: 16px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    animation: fadeIn 0.6s ease;
}

h1 {
    text-align: center;
    margin-top: 0;
    margin-bottom: 25px;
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
    transition: border 0.2s, box-shadow 0.2s;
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

.success a {
    display: block;
    margin-top: 10px;
    text-align: center;
    color: #166534;
    font-weight: 600;
    text-decoration: none;
}

.success a:hover {
    text-decoration: underline;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>

<body>

<div class="card">
<h1>Реєстрація</h1>

<?php if($error!==""): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if($success!==""): ?>
    <div class="success">
        <?php echo htmlspecialchars($success); ?>
        <a href="login.php">Перейти до входу</a>
    </div>
<?php else: ?>
<form method="post">
    <label>Логін</label>
    <input type="text" name="login" required value="<?php echo htmlspecialchars($login??""); ?>">

    <label style="margin-top:15px;">Пароль</label>
    <input type="password" name="password" required>

    <label style="margin-top:15px;">Повторіть пароль</label>
    <input type="password" name="password2" required>

    <button type="submit">Зареєструватися</button>
</form>
<?php endif; ?>
</div>

</body>
</html>
