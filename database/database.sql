SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS certificate_history;
DROP TABLE IF EXISTS activity_logs;
DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS certificates;
DROP TABLE IF EXISTS certificate_types;
DROP TABLE IF EXISTS companies;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('Administrador', 'Gestor', 'Visualizador') NOT NULL DEFAULT 'Visualizador',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    last_login_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_users_role (role),
    INDEX idx_users_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(120) NOT NULL UNIQUE,
    setting_value TEXT NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_settings_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE companies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    legal_name VARCHAR(180) NOT NULL,
    trade_name VARCHAR(150) NOT NULL,
    cnpj CHAR(14) NOT NULL UNIQUE,
    responsible_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    status ENUM('Ativa', 'Inativa') NOT NULL DEFAULT 'Ativa',
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_companies_status (status),
    INDEX idx_companies_trade_name (trade_name),
    INDEX idx_companies_legal_name (legal_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE certificate_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    issuing_body VARCHAR(120) NOT NULL,
    description VARCHAR(500) NOT NULL,
    periodicity_days INT UNSIGNED NULL,
    alert_days INT UNSIGNED NOT NULL DEFAULT 15,
    is_required TINYINT(1) NOT NULL DEFAULT 1,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_certificate_types_name (name),
    INDEX idx_certificate_types_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE certificates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id INT UNSIGNED NOT NULL,
    certificate_type_id INT UNSIGNED NOT NULL,
    number VARCHAR(120) NOT NULL,
    issue_date DATE NULL,
    expiry_date DATE NULL,
    status ENUM('Vigente', 'Proxima do vencimento', 'Vencida', 'Pendente', 'Renovada') NOT NULL DEFAULT 'Pendente',
    responsible_name VARCHAR(120) NOT NULL,
    notes TEXT NULL,
    file_name VARCHAR(255) NULL,
    created_by INT UNSIGNED NULL,
    updated_by INT UNSIGNED NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    CONSTRAINT fk_certificates_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_certificates_type FOREIGN KEY (certificate_type_id) REFERENCES certificate_types(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_certificates_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_certificates_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_certificates_company (company_id),
    INDEX idx_certificates_type (certificate_type_id),
    INDEX idx_certificates_status (status),
    INDEX idx_certificates_expiry (expiry_date),
    INDEX idx_certificates_company_type (company_id, certificate_type_id),
    INDEX idx_certificates_number (number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE certificate_history (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    certificate_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NULL,
    action VARCHAR(80) NOT NULL,
    details VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_certificate_history_certificate FOREIGN KEY (certificate_id) REFERENCES certificates(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_certificate_history_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_certificate_history_certificate (certificate_id),
    INDEX idx_certificate_history_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE password_resets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    token VARCHAR(80) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    INDEX idx_password_resets_email (email),
    INDEX idx_password_resets_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    module VARCHAR(80) NOT NULL,
    action VARCHAR(80) NOT NULL,
    entity_id INT UNSIGNED NULL,
    description VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_activity_logs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_activity_logs_user (user_id),
    INDEX idx_activity_logs_module (module),
    INDEX idx_activity_logs_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (name, email, password, role, is_active, last_login_at, created_at, updated_at) VALUES
('Administrador Master', 'admin@certidoes.com', '$2y$10$/qs7/YuIAvVzGpfA8CwV3.580oZE9f.wo937k7BmXDY7JcwyLQzj2', 'Administrador', 1, NULL, NOW(), NOW()),
('Gestor Operacional', 'gestor@certidoes.com', '$2y$10$/qs7/YuIAvVzGpfA8CwV3.580oZE9f.wo937k7BmXDY7JcwyLQzj2', 'Gestor', 1, NULL, NOW(), NOW()),
('Usuario Consulta', 'visualizador@certidoes.com', '$2y$10$/qs7/YuIAvVzGpfA8CwV3.580oZE9f.wo937k7BmXDY7JcwyLQzj2', 'Visualizador', 1, NULL, NOW(), NOW());

INSERT INTO settings (setting_key, setting_value, updated_at) VALUES
('company_label', 'Controle de Certidoes Empresariais', NOW()),
('support_email', 'suporte@empresa.com.br', NOW()),
('dashboard_message', 'Monitoramento operacional de certidoes com foco em compliance, prazo e governanca.', NOW()),
('default_alert_days', '15', NOW());

INSERT INTO companies (legal_name, trade_name, cnpj, responsible_name, email, phone, status, created_at, updated_at) VALUES
('Alfa Engenharia e Consultoria LTDA', 'Alfa Engenharia', '12345678000195', 'Marina Costa', 'contato@alfaengenharia.com.br', '(11) 3333-1111', 'Ativa', NOW(), NOW()),
('Beta Servicos Industriais S.A.', 'Beta Industrial', '23456789000182', 'Renato Moura', 'fiscal@betaindustrial.com.br', '(21) 3555-2020', 'Ativa', NOW(), NOW()),
('Gamma Saude Ocupacional LTDA', 'Gamma Saude', '34567890000161', 'Paula Nascimento', 'documentos@gammasaude.com.br', '(31) 3222-4545', 'Ativa', NOW(), NOW());

INSERT INTO certificate_types (name, issuing_body, description, periodicity_days, alert_days, is_required, is_active, created_at, updated_at) VALUES
('FGTS', 'Caixa Economica Federal', 'Regularidade do FGTS para fins de contratacao e compliance.', 30, 10, 1, 1, NOW(), NOW()),
('Debitos Trabalhistas', 'Justica do Trabalho', 'Certidao negativa de debitos trabalhistas.', 30, 10, 1, 1, NOW(), NOW()),
('Receita Federal', 'Receita Federal do Brasil', 'Regularidade fiscal federal e divida ativa.', 30, 15, 1, 1, NOW(), NOW()),
('Estadual', 'SEFAZ Estadual', 'Regularidade fiscal estadual.', 30, 15, 1, 1, NOW(), NOW()),
('Municipal', 'Prefeitura Municipal', 'Regularidade de tributos municipais.', 30, 15, 1, 1, NOW(), NOW()),
('Falencia', 'Tribunal de Justica', 'Certidao de falencia e concordata.', 90, 20, 1, 1, NOW(), NOW()),
('INSS', 'Receita Federal / Previdencia', 'Regularidade previdenciaria.', 30, 10, 1, 1, NOW(), NOW()),
('Licencas', 'Orgao Regulador', 'Licencas operacionais e alvaras.', 365, 30, 1, 1, NOW(), NOW()),
('Vigilancia Sanitaria', 'Vigilancia Sanitaria', 'Regularidade sanitaria da operacao.', 365, 45, 0, 1, NOW(), NOW()),
('CREA', 'CREA', 'Registro tecnico e regularidade profissional.', 365, 45, 0, 1, NOW(), NOW()),
('IBAMA', 'IBAMA', 'Regularidade ambiental.', 365, 45, 0, 1, NOW(), NOW()),
('ISO', 'Organismo Certificador', 'Certificacao de processos e qualidade.', 365, 60, 0, 1, NOW(), NOW()),
('Bombeiros', 'Corpo de Bombeiros', 'AVCB e documentacao correlata.', 365, 45, 1, 1, NOW(), NOW());

INSERT INTO certificates (company_id, certificate_type_id, number, issue_date, expiry_date, status, responsible_name, notes, file_name, created_by, updated_by, created_at, updated_at) VALUES
(1, 1, 'FGTS-2026-001', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 8 DAY), 'Proxima do vencimento', 'Marina Costa', 'Documento em monitoramento preventivo.', NULL, 1, 1, NOW(), NOW()),
(1, 3, 'RFB-2026-010', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 45 DAY), 'Vigente', 'Marina Costa', 'Regularidade federal acompanhada mensalmente.', NULL, 1, 1, NOW(), NOW()),
(2, 2, 'TRAB-2026-020', CURDATE(), DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Vencida', 'Renato Moura', 'Necessita renovacao imediata.', NULL, 1, 1, NOW(), NOW()),
(3, 13, 'AVCB-2026-002', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 25 DAY), 'Proxima do vencimento', 'Paula Nascimento', 'Contato com despachante em andamento.', NULL, 1, 1, NOW(), NOW());

INSERT INTO certificate_history (certificate_id, user_id, action, details, created_at) VALUES
(1, 1, 'Criacao', 'Certidao cadastrada no sistema.', NOW()),
(2, 1, 'Criacao', 'Certidao cadastrada no sistema.', NOW()),
(3, 1, 'Criacao', 'Certidao cadastrada no sistema.', NOW()),
(4, 1, 'Criacao', 'Certidao cadastrada no sistema.', NOW());

INSERT INTO activity_logs (user_id, module, action, entity_id, description, ip_address, created_at) VALUES
(1, 'Sistema', 'Seed', NULL, 'Base inicial implantada com usuarios, empresas e certidoes.', '127.0.0.1', NOW());

SET FOREIGN_KEY_CHECKS = 1;
