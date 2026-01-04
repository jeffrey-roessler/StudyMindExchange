<?php

namespace Models;

class User
{
    public int $id;
    public string $name;
    public bool $isBlocked;

    public static function find(int $id): ?self
    {
        $sql = <<<SQL
            SELECT Id as id, Name as name, IsBlocked as isBlocked FROM `User` WHERE Id = ?
            SQL;
        $stmt = db()->prepare($sql);
        $stmt->execute([$id]);
        $user = $stmt->fetchObject(self::class);
        return $user ?: null;
    }

    public static function register(string $userName, string $password): array
    {
        if (mb_strlen($userName) < 3) {
            return ['success' => false, 'error' => 'Nutzername muss mindestens 3 Zeichen lang sein.'];
        }
        if (mb_strlen($password) < 6) {
            return ['success' => false, 'error' => 'Passwort muss mindestens 6 Zeichen lang sein.'];
        }
        $userNameExists = db()->prepare('SELECT 1 FROM `User` WHERE `Name` = ?');
        $userNameExists->execute([$userName]);

        if ($userNameExists->fetch())
            return ['success' => false, 'error' => 'Nutzername ist bereits vergeben.'];

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = db()->prepare('INSERT INTO `User` (`Name`, `PasswordHash`, `CreatedAt`) VALUES (?, ?, NOW())');
        $stmt->execute([$userName, $hash]);
        return ['success' => true, 'error' => null];
    }


    public static function logout(): void
    {
        start_session_once();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function login(string $username, string $password): bool
    {
        $stmt = db()->prepare('SELECT `Id`, `PasswordHash`, `IsBlocked` FROM `User` WHERE `Name` = ?');
        $stmt->execute([$username]);
        $row = $stmt->fetch();
        if (!$row) {
            return false;
        }
        if ((int)$row['IsBlocked'] === 1) {
            return false;
        }
        if (!password_verify($password, $row['PasswordHash'])) {
            return false;
        }
        start_session_once();
        $_SESSION['user_id'] = (int)$row['Id'];

        // Update LastLoggedIn timestamp
        db()->prepare('UPDATE `User` SET `LastLoggedIn` = NOW() WHERE `Id` = ?')->execute([$row['Id']]);
        return true;
    }
}
