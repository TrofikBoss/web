<?php
declare(strict_types=1);
$visit;
if(!isset($_COOKIE["visit"])) {
    $visit = 1;
    setcookie("visit", 1, time() + 3600 * 24);
} else {
    $visit = $_COOKIE["visit"] + 1;
    setcookie("visit", (string)$visit, time() + 3600 * 24);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Последний визит</title>
</head>
<body>

<h1>Последний визит</h1>

<?php
    if ($visit == 1) {
        echo "<h2>Добро пожаловать!</h2><br>";
    } else {
        echo "<h2>Вы здесь уже " . $visit . " раз</h2><br>";
    }
    if (isset($_COOKIE["time"])) {
        echo "Последнее посещение: " . (string)date("d/m/Y H:i:s", (int)$_COOKIE["time"]);
    }
    setcookie("time", (string)time(), time() + 3600 * 24);
?>

</body>
</html>