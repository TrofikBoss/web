<?php
echo "<h2>Список посещённых страниц:</h2>";
$i = 1;
foreach($mass as $v) {
    echo $i . ". " . $v . "<br>";
    $i = $i + 1;
}
?>