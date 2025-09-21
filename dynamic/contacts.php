<?php include("db.php"); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Контакты</title>
</head>
<body>
    <h1>Обратная связь</h1>
    <form method="post">
        Имя: <input type="text" name="name"><br>
        Email: <input type="email" name="email"><br>
        Сообщение:<br>
        <textarea name="message"></textarea><br>
        <button type="submit">Отправить</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $email = $_POST["email"];
        $message = $_POST["message"];
        $conn->query("INSERT INTO messages (name,email,message) VALUES ('$name','$email','$message')");
        echo "<p>Сообщение отправлено!</p>";
    }
    ?>
    <a href="../static/index.html">На главную</a>
</body>
</html>