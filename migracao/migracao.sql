USE caminhos_sus;

-- 1) Especialidades: categoria e "ativo"
ALTER TABLE especialidades
    MODIFY nome VARCHAR(180) NOT NULL,
    ADD COLUMN categoria VARCHAR(60) NOT NULL DEFAULT 'Especialidade Médica' AFTER nome,
    ADD COLUMN ativo TINYINT(1) NOT NULL DEFAULT 1;

INSERT IGNORE INTO especialidades (nome, categoria) VALUES
    ('Endocrinologia e Metabologia',        'Especialidade Médica'),
    ('Neurologia',                          'Especialidade Médica'),
    ('Ortopedia e Traumatologia',           'Especialidade Médica'),
    ('Ginecologia e Obstetrícia',           'Especialidade Médica'),
    ('Urologia',                            'Especialidade Médica'),
    ('Otorrinolaringologia',                'Especialidade Médica'),
    ('Pneumologia',                         'Especialidade Médica'),
    ('Gastroenterologia',                   'Especialidade Médica'),
    ('Reumatologia',                        'Especialidade Médica'),
    ('Nefrologia',                          'Especialidade Médica'),
    ('Hematologia',                         'Especialidade Médica'),
    ('Infectologia',                        'Especialidade Médica'),
    ('Mastologia',                          'Especialidade Médica'),
    ('Psiquiatria',                         'Especialidade Médica'),
    ('Cirurgia Geral / Ambulatorial',       'Especialidade Médica'),
    ('Cirurgia Vascular',                   'Especialidade Médica'),
    ('Proctologia / Coloproctologia',       'Especialidade Médica'),
    ('Endodontia',                          'Odontologia Especializada'),
    ('Periodontia',                         'Odontologia Especializada'),
    ('Cirurgia Bucomaxilofacial',           'Odontologia Especializada'),
    ('Estomatologia / Diagnóstico Bucal',   'Odontologia Especializada'),
    ('Atendimento Odontológico a PNE',      'Odontologia Especializada'),
    ('Fisioterapia Ambulatorial',           'Multiprofissional'),
    ('Fonoaudiologia',                      'Multiprofissional'),
    ('Terapia Ocupacional',                 'Multiprofissional'),
    ('Nutrição Clínica',                    'Multiprofissional'),
    ('Psicologia Ambulatorial',             'Multiprofissional'),
    ('Ultrassonografia Geral / Doppler',    'Exame / Apoio Diagnóstico'),
    ('Ecocardiograma',                      'Exame / Apoio Diagnóstico'),
    ('Eletrocardiograma / Holter / MAPA',   'Exame / Apoio Diagnóstico'),
    ('Mamografia',                          'Exame / Apoio Diagnóstico'),
    ('Tomografia Computadorizada',          'Exame / Apoio Diagnóstico'),
    ('Ressonância Magnética',               'Exame / Apoio Diagnóstico'),
    ('Endoscopia Digestiva Alta',           'Exame / Apoio Diagnóstico'),
    ('Colonoscopia',                        'Exame / Apoio Diagnóstico'),
    ('Espirometria',                        'Exame / Apoio Diagnóstico'),
    ('Eletroneuromiografia / EEG',          'Exame / Apoio Diagnóstico');

DROP TABLE IF EXISTS tipos_solicitacao;

-- 2) Solicitações: status controlado e data de conclusão
UPDATE solicitacoes
SET status = 'Aguardando regulação'
WHERE status NOT IN ('Aguardando regulação', 'Em análise', 'Aguardando agendamento', 'Concluída');

ALTER TABLE solicitacoes
    MODIFY status ENUM('Aguardando regulação', 'Em análise', 'Aguardando agendamento', 'Concluída')
        NOT NULL DEFAULT 'Aguardando regulação',
    ADD COLUMN data_conclusao DATETIME NULL AFTER status,
    DROP COLUMN disponibilidade;

-- 3) Índices
CREATE INDEX idx_solicitacoes_status     ON solicitacoes (status, data_registro);
CREATE INDEX idx_movimentacoes_historico ON movimentacoes (id_solicitacao, data_hora);
CREATE INDEX idx_codigos_validade        ON codigos_acesso (utilizado_em, expiracao);
CREATE INDEX idx_tentativas_ip           ON tentativas_acesso (ip_usuario, data_tentativa);