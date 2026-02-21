<?php
session_start();
require_once __DIR__."/lib_users.php";

$error="";

if ($_SERVER["REQUEST_METHOD"]=="POST"){	
	$login=trim($_POST["login"]??"");
	$password=trim($_POST["password"]??"");
	$remember=isset($_POST["remember"]);
	
	if($login===""||$password===""){
		$error="Будь ласка, заповніть логін і пароль";
	}
	else{
		$users=load_users();
		if(array_key_exists($login,$users)){
			if(password_verify($password,$users[$login])){
				$_SESSION["login"]=$login;
				if ($remember){
					setcookie("login",$login,time()+7*24*60*60,"/");	
				}
				header("Location: welcome.php");
				exit;			
			}
			else{
				$error="Неправильний пароль";
			}	
		}
		else{
			$error="Користувача не існує";
		}
	}
}

$savedLogin=$_COOKIE["login"]??"";
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Вхід</title>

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

input[type="text"],
input[type="password"] {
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

.checkbox {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 10px;
    font-size: 14px;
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

.footer {
    margin-top: 18px;
    text-align: center;
    font-size: 14px;
}

.footer a {
    color: #667eea;
    font-weight: 600;
    text-decoration: none;
}

.footer a:hover {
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
<h1>Вхід</h1>

<?php if ($error!==""): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="post">
    <label for="login">Логін</label>
    <input type="text" id="login" name="login" required
           value="<?php echo htmlspecialchars($savedLogin); ?>">

    <label for="password" style="margin-top:15px;">Пароль</label>
    <input type="password" id="password" name="password" required>

    <div class="checkbox">
        <input type="checkbox" id="remember" name="remember">
        <label for="remember">Запамʼятати мене</label>
    </div>

    <button type="submit">Увійти</button>
</form>

<div class="footer">
    Немає акаунту?
    <a href="register.php">Зареєструватися</a>
</div>
</div>

</body>
</html>
