<?php
namespace Controllers;

use Models\User;

class UserController
{
    public function register(): void
    {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify()) {
                $error = 'Ungültiges Formular-Token. Bitte versuche es erneut.';
                http_response_code(400);
            } else {
                $name = trim((string)($_POST['name'] ?? ''));
                $pw = (string)($_POST['password'] ?? '');
                $pwConfirm = (string)($_POST['passwordConfirm'] ?? '');
                if ($pw !== $pwConfirm) {
                    $error = 'Passwörter stimmen nicht überein.';
                    http_response_code(400);
                } else {
                    $res = User::register($name, $pw);
                    if ($res['success']) {
                        if (User::login($name, $pw)) {
                            redirect('/index.php');
                        } else {
                            redirect('/login.php');
                        }
                    } else {
                        $error = (string)$res['error'];
                        http_response_code(400);
                    }
                }
            }
        }

        // Add input values to repopulate form in case of error
        view('register', [
            'error' => $error,
            'userName' => $_POST['name'] ?? '',
            'title' => 'Registrieren'
        ]);
    }

    public function login(): void
    {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify()) {
                $error = 'Ungültiges Formular-Token.';
                http_response_code(400);
            } else {
                $name = trim((string)($_POST['name'] ?? ''));
                $pw = (string)($_POST['password'] ?? '');
                if (User::login($name, $pw)) {
                    redirect('/home');
                } else {
                    $error = 'Anmeldedaten ungültig.';
                    http_response_code(400);
                }
            }
        }

        view('login', [
            'error' => $error,
            'userName' => $_POST['name'] ?? '',
            'title' => 'Startseite'
        ]);
    }

    public function logout(): void
    {
        User::logout();
        redirect('/home');
    }
}
