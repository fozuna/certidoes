<?php
$router->get('/', [AuthController::class, 'redirectHome']);
$router->get('/login', [AuthController::class, 'showLogin'], ['guest']);
$router->post('/login', [AuthController::class, 'login'], ['guest']);
$router->get('/logout', [AuthController::class, 'logout'], ['auth']);
$router->get('/forgot-password', [AuthController::class, 'showForgotPassword'], ['guest']);
$router->post('/forgot-password', [AuthController::class, 'sendReset'], ['guest']);
$router->get('/reset-password/{token}', [AuthController::class, 'showResetPassword'], ['guest']);
$router->post('/reset-password/{token}', [AuthController::class, 'resetPassword'], ['guest']);

$router->get('/dashboard', [DashboardController::class, 'index'], ['auth']);

$router->get('/users', [UserController::class, 'index'], ['auth', 'role:Administrador']);
$router->get('/users/create', [UserController::class, 'create'], ['auth', 'role:Administrador']);
$router->post('/users/store', [UserController::class, 'store'], ['auth', 'role:Administrador']);
$router->get('/users/view/{id}', [UserController::class, 'show'], ['auth', 'role:Administrador']);
$router->get('/users/edit/{id}', [UserController::class, 'edit'], ['auth', 'role:Administrador']);
$router->post('/users/update/{id}', [UserController::class, 'update'], ['auth', 'role:Administrador']);
$router->post('/users/toggle/{id}', [UserController::class, 'toggle'], ['auth', 'role:Administrador']);
$router->post('/users/destroy/{id}', [UserController::class, 'destroy'], ['auth', 'role:Administrador']);

$router->get('/companies', [CompanyController::class, 'index'], ['auth']);
$router->get('/companies/create', [CompanyController::class, 'create'], ['auth', 'role:Administrador,Gestor']);
$router->post('/companies/store', [CompanyController::class, 'store'], ['auth', 'role:Administrador,Gestor']);
$router->get('/companies/view/{id}', [CompanyController::class, 'show'], ['auth']);
$router->get('/companies/edit/{id}', [CompanyController::class, 'edit'], ['auth', 'role:Administrador,Gestor']);
$router->post('/companies/update/{id}', [CompanyController::class, 'update'], ['auth', 'role:Administrador,Gestor']);
$router->post('/companies/destroy/{id}', [CompanyController::class, 'destroy'], ['auth', 'role:Administrador,Gestor']);

$router->get('/certificate-types', [CertificateTypeController::class, 'index'], ['auth']);
$router->get('/certificate-types/create', [CertificateTypeController::class, 'create'], ['auth', 'role:Administrador,Gestor']);
$router->post('/certificate-types/store', [CertificateTypeController::class, 'store'], ['auth', 'role:Administrador,Gestor']);
$router->get('/certificate-types/view/{id}', [CertificateTypeController::class, 'show'], ['auth']);
$router->get('/certificate-types/edit/{id}', [CertificateTypeController::class, 'edit'], ['auth', 'role:Administrador,Gestor']);
$router->post('/certificate-types/update/{id}', [CertificateTypeController::class, 'update'], ['auth', 'role:Administrador,Gestor']);
$router->post('/certificate-types/destroy/{id}', [CertificateTypeController::class, 'destroy'], ['auth', 'role:Administrador,Gestor']);

$router->get('/certificates', [CertificateController::class, 'index'], ['auth']);
$router->get('/certificates/create', [CertificateController::class, 'create'], ['auth', 'role:Administrador,Gestor']);
$router->post('/certificates/store', [CertificateController::class, 'store'], ['auth', 'role:Administrador,Gestor']);
$router->get('/certificates/edit/{id}', [CertificateController::class, 'edit'], ['auth', 'role:Administrador,Gestor']);
$router->post('/certificates/update/{id}', [CertificateController::class, 'update'], ['auth', 'role:Administrador,Gestor']);
$router->get('/certificates/view/{id}', [CertificateController::class, 'show'], ['auth']);
$router->post('/certificates/destroy/{id}', [CertificateController::class, 'destroy'], ['auth', 'role:Administrador,Gestor']);

$router->get('/reports', [ReportController::class, 'index'], ['auth']);
$router->get('/reports/export/excel', [ReportController::class, 'exportExcel'], ['auth']);
$router->get('/reports/export/pdf', [ReportController::class, 'exportPdf'], ['auth']);

$router->get('/profile', [ProfileController::class, 'index'], ['auth']);
$router->post('/profile/update', [ProfileController::class, 'update'], ['auth']);
$router->post('/profile/password', [ProfileController::class, 'updatePassword'], ['auth']);

$router->get('/settings', [SettingsController::class, 'index'], ['auth', 'role:Administrador']);
$router->post('/settings/update', [SettingsController::class, 'update'], ['auth', 'role:Administrador']);
