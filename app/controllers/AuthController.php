<?php

class AuthController extends Controller
{
    public function redirectHome(): void
    {
        redirect(Auth::check() ? '/dashboard' : '/login');
    }

    public function showLogin(): void
    {
        $this->render('auth/login', ['title' => 'Login'], 'guest');
    }

    public function login(): void
    {
        $data = [
            'email' => trim((string) Request::input('email')),
            'password' => (string) Request::input('password'),
        ];

        $validator = new Validator();
        if (!$validator->validate($data, [
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ])) {
            with_old($data);
            Session::flash('errors', $validator->errors());
            $this->redirect('/login', 'Verifique os dados informados.', 'error');
        }

        if (!Auth::attempt($data['email'], $data['password'])) {
            with_old($data);
            $this->redirect('/login', 'Credenciais invalidas ou usuario inativo.', 'error');
        }

        clear_old();
        (new User())->markLastLogin((int) Auth::id());
        (new ActivityLog())->add('Autenticacao', 'Login', 'Acesso realizado com sucesso.');
        $this->redirect('/dashboard', 'Login realizado com sucesso.');
    }

    public function logout(): void
    {
        (new ActivityLog())->add('Autenticacao', 'Logout', 'Sessao encerrada pelo usuario.');
        Auth::logout();
        $this->redirect('/login', 'Sessao encerrada com seguranca.');
    }

    public function showForgotPassword(): void
    {
        $this->render('auth/forgot_password', ['title' => 'Recuperar senha'], 'guest');
    }

    public function sendReset(): void
    {
        $email = trim((string) Request::input('email'));
        $user = (new User())->findByEmail($email);
        $resetLink = null;

        if ($user) {
            $token = (new PasswordReset())->create($email);
            $resetLink = app_url('/reset-password/' . $token);
            (new ActivityLog())->add('Autenticacao', 'Recuperacao', 'Token de redefinicao gerado para o usuario.');
        }

        $this->render('auth/forgot_password', [
            'title' => 'Recuperar senha',
            'resetLink' => $resetLink,
            'emailSent' => true,
        ], 'guest');
    }

    public function showResetPassword(string $token): void
    {
        $reset = (new PasswordReset())->findValid($token);
        if (!$reset) {
            $this->redirect('/login', 'Link de redefinicao invalido ou expirado.', 'error');
        }

        $this->render('auth/reset_password', [
            'title' => 'Redefinir senha',
            'token' => $token,
        ], 'guest');
    }

    public function resetPassword(string $token): void
    {
        $resetModel = new PasswordReset();
        $reset = $resetModel->findValid($token);
        if (!$reset) {
            $this->redirect('/login', 'Link de redefinicao invalido ou expirado.', 'error');
        }

        $data = [
            'password' => (string) Request::input('password'),
            'password_confirmation' => (string) Request::input('password_confirmation'),
        ];

        $validator = new Validator();
        if (!$validator->validate($data, [
            'password' => ['required', 'min:6', 'confirmed'],
        ])) {
            Session::flash('errors', $validator->errors());
            $this->redirect('/reset-password/' . $token, 'Nao foi possivel redefinir a senha.', 'error');
        }

        $userModel = new User();
        $user = $userModel->findByEmail((string) $reset['email']);
        if (!$user) {
            $this->redirect('/login', 'Usuario nao encontrado.', 'error');
        }

        $userModel->updatePassword((int) $user['id'], $data['password']);
        $resetModel->consume($token);
        (new ActivityLog())->add('Autenticacao', 'Senha', 'Senha redefinida via token seguro.', (int) $user['id']);
        $this->redirect('/login', 'Senha redefinida com sucesso.');
    }
}

