<?php
declare(strict_types=1);
?>
<iframe style="width: 400px; height: 400px" src="https://plantuml.apps.uni-hamburg.de/png/NOux3i8m44HxdsBBMCGNYBW0DQ92A8hi9LWotcWtdmAuEuc9yg6SqRodiQ4IWOiWmqi1721MJon0MlQnJaMWsiTDOw0PaO7OxMPbQIcEkRDjDZdo7vWlQvrcyg3X5E-KwG9wycvc7SweLX-bR3frxXhapJEci7_sxu8hzSZi7TucIqAFRsDMqnS0"></iframe>
<br>
<?php
spl_autoload_register(function ($class) {
    require "src/Classes/User.php";
    require "src/Classes/SuperUser.php";
});

use App\Classes\User;
use App\Classes\SuperUser;
$user1 = new User("Иван", "ivan_ivanov", "1234");
$user2 = new User("Артём", "Temochka1234", "Artemius");
$user3 = new User("Александр", "Alex444", "Al1111");
$user = new SuperUser("Артемий", "ArtemArtem", "Artemchik", "Admin");
echo $user1->showInfo() . "<br>";
echo $user2->showInfo() . "<br>";
echo $user3->showInfo() . "<br>";
echo $user->showInfo() . "<br>";
?>
