<?php
declare(strict_types=1);
define("file_name", "db/file.txt");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = trim(htmlspecialchars(strip_tags($_POST["fname"])), " \n\r\t\x00");
    $lname = trim(htmlspecialchars(strip_tags($_POST["lname"])), " \n\r\t\x00");
    echo "Имя: " . $fname . "<br>";
    echo "Фамилия: " . $lname . "<br>";
    $str1 = "Имя: " . $fname . " | Фамилия: " . $lname . "\n";
    file_put_contents(file_name, $str1, FILE_APPEND);
    header("Location: file.php");
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Работа с файлами</title>
</head>
<body>

<h1>Заполните форму</h1>

<form method="post" action="<?=$_SERVER['PHP_SELF']?>">

Имя: <input type="text" name="fname"><br>
Фамилия: <input type="text" name="lname"><br>

<br>

<input type="submit" value="Отправить!">

</form>

<?php
if (file_exists(file_name)) {
    $data = file(file_name);
    $i = 1;
    foreach($data as $el) {
        echo $i . "| " . $el . "<br>";
        $i++;
    }
    echo "Размер файла: " . filesize(file_name) . "байт <br>";
}
?>

</body>
</html>