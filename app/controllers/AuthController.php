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

        #region debug-point login-http-500-auth
        Logger::info('Tentativa de login recebida.', [
            'email' => $data['email'],
            'request_uri' => $_SERVER['REQUEST_URI'] ?? '',
            'url_base' => Config::get('URL_BASE'),
            'session_save_path' => Config::get('SESSION_SAVE_PATH'),
        ]);
        #endregion

        $validator = new Validator();
        if (!$validator->validate($data, [
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ])) {
            with_old($data);
            Session::flash('errors', $validator->errors());
            $this->redirect('/login', 'Verifique os dados informados.', 'error');
        }

        try {
            #region debug-point login-http-500-auth
            Logger::info('Validacao de login concluida.', [
                'email' => $data['email'],
            ]);
            #endregion

            if (!Auth::attempt($data['email'], $data['password'])) {
                #region debug-point login-http-500-auth
                Logger::info('Login recusado por credenciais ou usuario inativo.', [
                    'email' => $data['email'],
                ]);
                #endregion

                with_old($data);
                $this->redirect('/login', 'Credenciais invalidas ou usuario inativo.', 'error');
            }

            #region debug-point login-http-500-auth
            Logger::info('Auth::attempt executado com sucesso.', [
                'email' => $data['email'],
                'auth_id' => Auth::id(),
            ]);
            #endregion

            clear_old();
            try {
                (new User())->markLastLogin((int) Auth::id());

                #region debug-point login-http-500-auth
                Logger::info('Ultimo acesso atualizado.', [
                    'auth_id' => Auth::id(),
                ]);
                #endregion
            } catch (Throwable $exception) {
                #region debug-point login-http-500-auth
                Logger::error('Falha ao atualizar ultimo acesso apos login.', [
                    'auth_id' => Auth::id(),
                    'message' => $exception->getMessage(),
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                ]);
                #endregion
            }

            try {
                (new ActivityLog())->add('Autenticacao', 'Login', 'Acesso realizado com sucesso.');

                #region debug-point login-http-500-auth
                Logger::info('ActivityLog de login gravado.', [
                    'auth_id' => Auth::id(),
                ]);
                #endregion
            } catch (Throwable $exception) {
                #region debug-point login-http-500-auth
                Logger::error('Falha ao gravar auditoria de login.', [
                    'auth_id' => Auth::id(),
                    'message' => $exception->getMessage(),
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                ]);
                #endregion
            }

            $this->redirect('/dashboard', 'Login realizado com sucesso.');
        } catch (Throwable $exception) {
            #region debug-point login-http-500-auth
            Logger::error('Falha durante o fluxo de login.', [
                'email' => $data['email'],
                'auth_id' => Auth::id(),
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
            ]);
            #endregion

            with_old($data);
            $this->redirect('/login', 'Nao foi possivel concluir o login no momento. Verifique a configuracao do ambiente ou consulte o log tecnico.', 'error');
        }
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
