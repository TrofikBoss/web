<?php
// Код для всех страниц - сохранение информации о посещенных страницах
$url = $_SERVER["SCRIPT_URL"];

$mass_history;
$mass = [];
if (isset($_COOKIE["history"])) {
    $mass = json_decode($_COOKIE["history"]);
}

$mass[] = $url;
$mass_json = json_encode($mass);

setcookie("history", $mass_json, time() + 3600 * 24);
?>