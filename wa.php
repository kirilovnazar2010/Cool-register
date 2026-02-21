<?php
$year = date("Y");
$visitsFile = "visits.txt";

if (!file_exists($visitsFile)) {
    file_put_contents($visitsFile, 0);
}
$visits = (int)file_get_contents($visitsFile);
$visits++;
file_put_contents($visitsFile, $visits);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Історія створення IT (PHP)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
        }
        header {
            background: #1e1e1e;
            color: white;
            padding: 20px;
            text-align: center;
        }
        section {
            background: white;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 10px;
        }
        img {
            max-width: 100%;
            border-radius: 8px;
            margin-top: 10px;
        }
        footer {
            background: #1e1e1e;
            color: white;
            text-align: center;
            padding: 10px;
        }
        .info {
            background: #eef;
            padding: 10px;
            border-radius: 6px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<header>
    <h1>Історія створення IT</h1>
    
</header>

<section>
    <h2>Що таке IT?</h2>
    <p>
        IT (інформаційних технологій) — це комплекс методів, процесів, програмних та апаратних засобів для збору, зберігання, обробки, передачі та розповсюдження інформації, що охоплює розробку програмного забезпечення, мережеві технології, роботу з даними та інше.
    </p>
</section>

<section>
    <h2>Історія IT</h2>
    <p>
        Історія IT — це шлях від перших механічних обчислювальних машин та математичних теорій до сучасних комп'ютерів, що охоплює епохи ручних, механічних, електричних та електронних методів обробки даних, з розвитком яких формувалась і сама наука інформатика, ставши основою для сучасного цифрового світу, що з'єднує мільярди людей через інтернет.
    </p>
    <h3>Ключові етапи розвитку IT:</h3>
    <ul>
        <li><strong>Докомп'ютерний період:</strong> Механічні обчислювальні пристрої (абаки, лічильники, арифмометри) до XIX ст., «Аналітична машина» Чарльза Беббіджа (1833), Ада Лавлейс писала перші програми.</li>
        <li><strong>Початок інформатики та перші комп'ютери:</strong> XX ст.: Поява теорій інформації, кібернетики (Амосов, Харкевич), перші комп'ютери на вакуумних лампах (з 1940-х). Радянський Союз: Розробка перших керуючих машин («Дніпро»), ЕОМ, мікрокалькуляторів («Кристал», «Імпульс»).</li>
        <li><strong>Епоха персональних комп'ютерів та мереж:</strong> Винахід транзисторів та інтегральних схем, створення перших персональних комп'ютерів у 1970-80-х, поява інтернету як глобальної мережі.</li>
        <li><strong>Сучасний етап (кінець XX - XXI ст.):</strong> Розвиток веб-технологій (Web 2.0, Web 3.0), мобільних пристроїв, хмарних обчислень, штучного інтелекту (AI), Big Data.</li>
    </ul>
    <img src="gh.jpg" alt="Машина Беббіджа">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6c/ENIAC_Penn1.jpg" alt="ENIAC">
    <img src="t.png" alt="Apple II">
    <img src="https://upload.wikimedia.org/wikipedia/commons/d/d2/Internet_map_1024.jpg" alt="Інтернет">
</section>

<section class="info">
    <p>📅 Поточний рік: <strong><?php echo $year; ?></strong></p>
    <p>👀 Кількість відвідувань: <strong><?php echo $visits; ?></strong></p>
</section>

<footer>
    <p>© <?php echo $year; ?> Навчальний проєкт з PHP</p>
</footer>

</body>
</html>