<?php declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Загрузка файла на сервер</title>
</head>
 <body>
  <div>
   <?php
/*
ЗАДАНИЕ
- Если загружен файл типа "image/jpeg", то с помощью функции move_uploaded_file() переместите его в каталог upload. В качестве имени файла используйте его MD5-хеш.

*/
    if ($_FILES && $_FILES["fupload"]["error"] == 0) {
        echo "Имя файла: " . $_FILES["fupload"]["name"] . "<br>";
        echo "Размер файла: " . $_FILES["fupload"]["size"] . "<br>";
        echo "Имя временного файла: " . $_FILES["fupload"]["tmp_name"] . "<br>";
        echo "Тип файла: " . $_FILES["fupload"]["type"] . "<br>";
        echo "Код ошибки: " . $_FILES["fupload"]["error"] . "<br>";
        echo "Тип файла: " . mime_content_type($_FILES["fupload"]["tmp_name"]) . "<br>";
        $new_name_file = hash("md5" ,$_FILES["fupload"]["name"]) . ".jpeg";
        echo $new_name_file;
        if (mime_content_type($_FILES["fupload"]["tmp_name"]) == "image/jpeg") {
            move_uploaded_file($_FILES["fupload"]["tmp_name"], "upload/" . $new_name_file);
        }
    }
   ?>

  </div>
  <form enctype="multipart/form-data"
        action="<?=$_SERVER['PHP_SELF']?>" method="post">
    <p>
      <input type="hidden" name="MAX_FILE_SIZE" value="10485760">
      <input type="file"   name="fupload"><br>
      <button type="submit">Загрузить</button>
    </p>
   </form>
 </body>
</html>