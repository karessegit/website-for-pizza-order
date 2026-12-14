<?php
declare(strict_types=1);

require_once 'App/Core/BaseController.php';

class LoginController extends BaseController
{
    private string $error = '';

    public function processData(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if ($username === 'baker' && $password === 'baker123') {

            session_regenerate_id(true);
            $_SESSION['role'] = 'baker';

            header('Location: ' . Router::generateUrl('baker'), true, 303);
            exit;

        } elseif ($username === 'driver' && $password === 'driver123') {

            session_regenerate_id(true);
            $_SESSION['role'] = 'driver';

            header('Location: ' . Router::generateUrl('driver'), true, 303);
            exit;

        } else {
            $this->error = 'Benutzername oder Passwort ist falsch.';
        }
    }

    public function generateResponse(): void
    {
        $this->renderHtml(
            'App/View/login.view.php',
            [
                'data' => [
                    'title' => 'Login',
                    'error' => $this->error
                ]
            ]
        );
    }

    public function handleRequest(): void
    {
        $this->processData();
        $this->generateResponse();
    }
}