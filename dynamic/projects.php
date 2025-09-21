<?php include("db.php"); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои проекты</title>
</head>
<body>
    <h1>Мои проекты</h1>
    <ul>
        <?php
        $result = $conn->query("SELECT * FROM projects");
        while ($row = $result->fetch_assoc()) {
            echo "<li><b>".$row['title']."</b>: ".$row['description']."</li>";
        }
        ?>
    </ul>
    <a href="../static/index.html">На главную</a>
</body>
</html>