<?php

class Controller
{
    protected function render(string $view, array $data = [], string $layout = 'app'): void
    {
        extract($data, EXTR_SKIP);
        $flashSuccess = Session::consumeFlash('success');
        $flashError = Session::consumeFlash('error');
        $flashErrors = Session::consumeFlash('errors', []);
        $viewFile = __DIR__ . '/../app/views/' . $view . '.php';
        $layoutFile = __DIR__ . '/../app/views/layouts/' . $layout . '.php';

        if (!is_file($viewFile) || !is_file($layoutFile)) {
            throw new RuntimeException('View ou layout nao encontrado.');
        }

        require $layoutFile;
    }

    protected function redirect(string $path, ?string $message = null, string $type = 'success'): void
    {
        if ($message) {
            Session::flash($type, $message);
        }

        redirect($path);
    }

    protected function validateCurrentPasswordOrFail(string $redirectPath): void
    {
        $password = trim((string) Request::input('current_password', ''));
        if ($password === '') {
            $this->redirect($redirectPath, 'Informe sua senha atual para confirmar a exclusao.', 'error');
        }

        $authEmail = (string) (Auth::user()['email'] ?? '');
        $user = (new User())->findByEmail($authEmail);
        if (!$user || !password_verify($password, (string) $user['password'])) {
            $this->redirect($redirectPath, 'Senha de confirmacao invalida. Exclusao nao executada.', 'error');
        }
    }

    protected function blockDeletionWhenDependenciesExist(array $dependencies, string $redirectPath, string $entityLabel): void
    {
        $activeDependencies = array_filter($dependencies, static fn (int $count): bool => $count > 0);
        if ($activeDependencies === []) {
            return;
        }

        $parts = [];
        foreach ($activeDependencies as $label => $count) {
            $parts[] = sprintf('%s: %d', $label, $count);
        }

        $message = sprintf(
            'Exclusao bloqueada para %s. Existem vinculos dependentes: %s.',
            $entityLabel,
            implode(' | ', $parts)
        );

        $this->redirect($redirectPath, $message, 'error');
    }
}
