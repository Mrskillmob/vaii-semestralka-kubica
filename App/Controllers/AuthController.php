<?php

namespace App\Controllers;

use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AuthController extends BaseController
{
    public function index(Request $request): Response
    {
        return $this->redirect($this->url('auth.login'));
    }

    // Prihlásenie používateľa
    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $errors = [];
        $email = '';

        if ($request->isPost()) {
            $this->checkCsrf($request);

            $email = trim((string)$request->post('email'));
            $password = (string)$request->post('password');

            $loggedIn = $this->app->getAuthenticator()->login(
                $email,
                $password
            );

            if ($loggedIn) {
                return $this->redirect($this->url('home.index'));
            }

            $errors[] = 'Nesprávny e-mail alebo heslo.';
        }

        return $this->html([
            'errors' => $errors,
            'email' => $email,
            'csrfToken' => $this->getCsrfToken()
        ]);
    }

    // Registrácia zákazníka
    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $errors = [];
        $name = '';
        $email = '';

        if ($request->isPost()) {
            $this->checkCsrf($request);

            $name = trim((string)$request->post('name'));
            $email = trim((string)$request->post('email'));
            $password = (string)$request->post('password');
            $password2 = (string)$request->post('password2');

            if ($name === '' || mb_strlen($name) > 100) {
                $errors[] = 'Zadajte platné meno.';
            }

            if (
                !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                strlen($email) > 255
            ) {
                $errors[] = 'Zadajte platný e-mail.';
            }

            if (strlen($password) < 8 || strlen($password) > 72
                || str_contains($password, "\0")) {
                $errors[] = 'Heslo musí mať platnú dĺžku 8 až 72 bajtov.';
            }

            if ($password !== $password2) {
                $errors[] = 'Heslá sa nezhodujú.';
            }

            if (User::getAll('email = ?', [$email]) !== []) {
                $errors[] = 'Tento e-mail je už zaregistrovaný.';
            }

            if ($errors === []) {
                $user = new User();

                $user->setName($name);
                $user->setEmail($email);
                $user->setPassword(
                    password_hash($password, PASSWORD_DEFAULT)
                );
                $user->setRole('customer');
                $user->setCreatedAt(date('Y-m-d H:i:s'));

                $user->save();

                return $this->redirect(
                    $this->url('auth.login')
                );
            }
        }

        return $this->html([
            'errors' => $errors,
            'name' => $name,
            'email' => $email,
            'csrfToken' => $this->getCsrfToken()
        ]);
    }

    // Odhlásenie používateľa
    public function logout(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->checkCsrf($request);

        $this->app->getAuthenticator()->logout();

        return $this->redirect($this->url('home.index'));
    }

    // Vytvorenie bezpečnostného tokenu
    private function getCsrfToken(): string
    {
        $session = $this->app->getSession();
        $token = $session->get('csrf_token');

        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            $session->set('csrf_token', $token);
        }

        return $token;
    }

    // Overenie bezpečnostného tokenu
    private function checkCsrf(Request $request): void
    {
        $expected = $this->app->getSession()->get('csrf_token');
        $submitted = $request->post('csrf_token');

        if (
            !is_string($expected) ||
            !is_string($submitted) ||
            !hash_equals($expected, $submitted)
        ) {
            throw new HttpException(403);
        }
    }
}
