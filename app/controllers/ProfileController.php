<?php

class ProfileController extends Controller
{
    public function index(): void
    {
        $this->render('profile/index', [
            'title' => 'Perfil',
            'user' => (new User())->find((int) Auth::id()),
        ]);
    }

    public function update(): void
    {
        $data = [
            'name' => trim((string) Request::input('name')),
            'email' => trim((string) Request::input('email')),
        ];

        $validator = new Validator();
        if (!$validator->validate($data, [
            'name' => ['required', 'max:120'],
            'email' => ['required', 'email'],
        ])) {
            Session::flash('errors', $validator->errors());
            $this->redirect('/profile', 'Revise os dados do perfil.', 'error');
        }

        $model = new User();
        if ($model->emailExists($data['email'], (int) Auth::id())) {
            $this->redirect('/profile', 'Ja existe um usuario com este e-mail.', 'error');
        }

        $model->updateProfile((int) Auth::id(), $data['name'], $data['email']);
        $sessionUser = Auth::user();
        $sessionUser['name'] = $data['name'];
        $sessionUser['email'] = $data['email'];
        Session::put('user', $sessionUser);
        (new ActivityLog())->add('Perfil', 'Atualizacao', 'Dados cadastrais do perfil atualizados.', (int) Auth::id());
        $this->redirect('/profile', 'Perfil atualizado com sucesso.');
    }

    public function updatePassword(): void
    {
        $data = [
            'current_password' => (string) Request::input('current_password'),
            'password' => (string) Request::input('password'),
            'password_confirmation' => (string) Request::input('password_confirmation'),
        ];

        $validator = new Validator();
        if (!$validator->validate($data, [
            'current_password' => ['required'],
            'password' => ['required', 'min:6', 'confirmed'],
        ])) {
            Session::flash('errors', $validator->errors());
            $this->redirect('/profile', 'Revise os dados da senha.', 'error');
        }

        $user = (new User())->findByEmail((string) (Auth::user()['email'] ?? ''));
        if (!$user || !password_verify($data['current_password'], (string) $user['password'])) {
            $this->redirect('/profile', 'Senha atual invalida.', 'error');
        }

        (new User())->updatePassword((int) Auth::id(), $data['password']);
        (new ActivityLog())->add('Perfil', 'Senha', 'Senha do perfil atual alterada com sucesso.', (int) Auth::id());
        $this->redirect('/profile', 'Senha atualizada com sucesso.');
    }
}
