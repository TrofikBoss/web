<?php
declare(strict_types=1);
namespace App\Classes;

class SuperUser extends User {
    /**
	 * Создаёт объект
	 * 
	 * @param string $name Имя пользователя;
	 * @param string $login Логин пользователя;
	 * @param string $password Пароль;
	 * @param string $role Роль пользователя;
	 * 
	 * @return void;
	 */
    public function __construct(public string $name, public string $login, public string $password, public string $role) {
        parent::__construct($name, $login, $password, $role);
    }
    /**
	 * Выводит name, login, password, role объекта
	 * 
	 * @return string;
	 */
    public function showInfo() {
        return $this->name . ", " . $this->login . ", " . $this->password . ", " . $this->role;
    }
}
?>