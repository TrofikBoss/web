<?php
declare(strict_types=1);
require_once "config.php";
$connect = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($connect) {
    mysqli_set_charset($connect, DB_CHARSET);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($connect, trim(htmlspecialchars($_POST["name"])," \n\r\t\v\x00"));
    $email = mysqli_real_escape_string($connect, trim(htmlspecialchars($_POST["email"])," \n\r\t\v\x00"));
    $msg = mysqli_real_escape_string($connect, trim(htmlspecialchars($_POST["msg"]), " \n\r\t\v\x00"));
    mysqli_query($connect, "INSERT INTO msgs(name, email, msg) VALUES('$name', '$email', '$msg')");
    header("Location: " . $_SERVER["PHP_SELF"]);
}
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {
    $delete_id = (int)$_GET["id"];
    mysqli_query($connect, "DELETE FROM msgs WHERE id = $delete_id");
    header("Location: " . $_SERVER["PHP_SELF"]);
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Гостевая книга</title>
</head>
<body>

<h1>Гостевая книга</h1>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">

Ваше имя:<br>
<input type="text" name="name"><br>
Ваш E-mail:<br>
<input type="email" name="email"><br>
Сообщение:<br>
<textarea name="msg" cols="50" rows="5"></textarea><br>
<br>
<input type="submit" value="Добавить!">

</form>

<?php
$result = mysqli_query($connect, "SELECT * FROM msgs ORDER BY id DESC");

mysqli_close($connect);
echo "Количество результатов: " . mysqli_num_rows($result) . "<hr>";
while($row = mysqli_fetch_assoc($result)) {
    echo "<b><a href='mailto:".$row["email"]."'>".$row["name"]."</a></b>";
    echo "<pre>" . $row["msg"] . "</pre><br>";
    echo "<a class='delete_link' href='" . $_SERVER["PHP_SELF"] . "?action=delete&id=" . $row["id"] . "'>Удалить</a><hr>";
}
echo "<img src='https://www.plantuml.com/plantuml/png/SoWkIImgAStDuKhDAyaigLHGoYrEBrPIgEPIKD1Io4nHi588TWtoTFG1ydLrWKHUOcwgbKAOOv2pXsEGXg61WIPGC3KtCJC7GnHeafL2Y6j425SjbqDgNWhG5W00'>";
?>
<script>
    document.querySelectorAll(".delete_link").forEach((el) => {
        el.onclick = (ev) => {
            ev.preventDefault();
            let url = el.href;
            if (confirm("Вы уверены, что хотите удалить сообщение?")) {
                window.location.href = url;
            }
        }
    })
</script>
</body>
</html>