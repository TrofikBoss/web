<?php
declare(strict_types=1);
namespace App\Classes;
class User {
    /**
	 * Создаёт объект
	 * 
	 * @param string $name Имя пользователя;
	 * @param string $login Логин пользователя;
	 * @param string $password Пароль;
	 * 
	 * @return void;
	 */
    public function __construct(public string $name, public string $login, public string $password) {
        
    }
    /**
	 * Удаляет объект
	 * 
	 * @return void;
	 */
    public function __destruct() {
        echo "Пользователь " . $this->login . " удалён<br>";
    }
    /**
	 * Выводит name, login и password объекта
	 * 
	 * @return string;
	 */
    public function showInfo() {
        return $this->name . ", " . $this->login . ", " . $this->password;
    }
}