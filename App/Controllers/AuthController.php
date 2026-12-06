<?php
namespace App\Controllers;

use App\Models\User;
use App\Security\Csrf;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AuthController extends BaseController
{
    public function index(Request $request): Response { return $this->redirect($this->url('auth.login')); }

    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) return $this->redirect($this->url('home.index'));
        $message = '';
        if ($request->isPost()) {
            $username = $request->post('username');
            $password = $request->post('password');
            if (!Csrf::valid($request)) {
                $message = 'Neplatný bezpečnostný token. Obnovte stránku.';
            } elseif (!is_string($username) || !is_string($password) ||
                      strlen($username) > 80 || strlen($password) > 256 ||
                      trim($username) === '' || $password === '') {
                $message = 'Vyplňte platné prihlasovacie údaje.';
            } elseif ($this->app->getAuthenticator()->login(trim($username), $password)) {
                session_regenerate_id(true);
                return $this->redirect($this->url('home.index'));
            } else {
                $message = 'Nesprávne prihlasovacie meno alebo heslo.';
            }
        }
        return $this->html(['message' => $message, 'csrfToken' => Csrf::token()]);
    }

    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) return $this->redirect($this->url('home.index'));
        $errors = [];
        $username = '';
        if ($request->isPost()) {
            $rawUsername = $request->post('username');
            $username = is_string($rawUsername) ? trim($rawUsername) : '';
            $password = $request->post('password');
            $confirmation = $request->post('passwordConfirm');
            if (!Csrf::valid($request)) $errors[] = 'Neplatný bezpečnostný token.';
            if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) $errors[] = 'Meno musí mať 3–30 znakov (písmená, čísla alebo _).';
            if (!is_string($password) || strlen($password) < 10 || strlen($password) > 128) $errors[] = 'Heslo musí mať 10–128 znakov.';
            if (!is_string($confirmation) || $password !== $confirmation) $errors[] = 'Heslá sa nezhodujú.';
            if (!$errors && User::getCount('username = ?', [$username]) > 0) $errors[] = 'Toto prihlasovacie meno je už obsadené.';
            if (!$errors) {
                $account = new User();
                $account->username = $username;
                $account->passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $account->role = 'reader';
                $account->active = 1;
                $account->save();
                $this->app->getAuthenticator()->login($username, $password);
                session_regenerate_id(true);
                return $this->redirect($this->url('home.index'));
            }
        }
        return $this->html(['errors' => $errors, 'username' => $username, 'csrfToken' => Csrf::token()]);
    }

    public function logout(Request $request): Response
    {
        if ($request->isPost() && Csrf::valid($request)) {
            $this->app->getAuthenticator()->logout();
        }
        return $this->redirect($this->url('home.index'));
    }
}
