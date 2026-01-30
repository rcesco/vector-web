-- VecView EPI System - Seed Data
-- Dados iniciais para teste

USE vecview_epi;

-- Usuário admin padrão (senha: admin123)
INSERT INTO users (name, email, password, role, department) VALUES
('Administrador', 'admin@vecview.com', '$2y$10$bhlbuPYwmNndGygUqJbAqOV/18fT1Texw5ALdj8ASDUGcRYe7GqOi', 'admin', 'TI'),
('João Silva', 'joao@vecview.com', '$2y$10$bhlbuPYwmNndGygUqJbAqOV/18fT1Texw5ALdj8ASDUGcRYe7GqOi', 'supervisor', 'Operações'),
('Maria Santos', 'maria@vecview.com', '$2y$10$bhlbuPYwmNndGygUqJbAqOV/18fT1Texw5ALdj8ASDUGcRYe7GqOi', 'employee', 'Produção');

-- Tipos de EPI comuns
INSERT INTO epi_types (name, description, category, validity_days) VALUES
('Capacete de Segurança', 'Capacete de proteção para trabalhos em altura e áreas industriais', 'Cabeça', 365),
('Luva de Proteção', 'Luvas para proteção das mãos contra agentes químicos e mecânicos', 'Mãos', 180),
('Óculos de Proteção', 'Óculos de segurança para proteção ocular', 'Face', 365),
('Botina de Segurança', 'Calçado de segurança com biqueira de aço', 'Pés', 365),
('Protetor Auricular', 'Protetor auricular tipo concha ou plug', 'Auditivo', 180),
('Máscara PFF2', 'Máscara de proteção respiratória PFF2/N95', 'Respiratório', 30),
('Colete Refletivo', 'Colete de alta visibilidade', 'Corpo', 365),
('Cinto de Segurança', 'Cinto de segurança tipo paraquedista para trabalhos em altura', 'Corpo', 365),
('Avental de PVC', 'Avental impermeável para proteção contra produtos químicos', 'Corpo', 180),
('Protetor Facial', 'Protetor facial tipo escudo transparente', 'Face', 365);

-- Solicitações de exemplo
INSERT INTO epi_requests (user_id, reason, status, approved_by, approved_at) VALUES
(3, 'Necessidade de EPIs para início das atividades no setor de produção', 'pendente', NULL, NULL),
(3, 'Substituição de EPIs danificados durante operação', 'aprovada', 2, NOW()),
(3, 'EPIs para trabalho em altura programado para próxima semana', 'pendente', NULL, NULL);

-- Itens das solicitações
INSERT INTO epi_request_items (request_id, epi_type_id, epi_name, quantity) VALUES
(1, 1, 'Capacete de Segurança', 1),
(1, 3, 'Óculos de Proteção', 1),
(1, 5, 'Protetor Auricular', 2),
(2, 2, 'Luva de Proteção', 2),
(2, 4, 'Botina de Segurança', 1),
(3, 8, 'Cinto de Segurança', 1),
(3, 1, 'Capacete de Segurança', 1);

-- Notificações de exemplo
INSERT INTO notifications (user_id, title, message, type, link) VALUES
(3, 'Solicitação Aprovada', 'Sua solicitação de EPI #2 foi aprovada. Retire os equipamentos no almoxarifado.', 'success', '/epi/2'),
(3, 'Nova Solicitação', 'Sua solicitação de EPI #1 foi recebida e está em análise.', 'info', '/epi/1');
