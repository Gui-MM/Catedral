-- ==========================================================
-- BANCO DE DADOS: catedral_ppi
-- Sistema da Catedral Angelopolitana – Santo Ângelo/RS
-- ----------------------------------------------------------
-- Como usar: phpMyAdmin > Importar > escolher este arquivo
--   ou no terminal:  mysql -u root < banco/catedral_ppi.sql
--
-- Script SEGURO: não apaga nada. Cria apenas o que não existe
-- (CREATE ... IF NOT EXISTS) e ignora dados já cadastrados
-- (INSERT IGNORE). Pode ser executado mais de uma vez.
--
-- Todos os dados de exemplo são FICTÍCIOS, apenas para teste.
-- Senha de todos os usuários de exemplo: catedral123
--   Administrador: secretaria@catedral.exemplo
--   Fiel:          maria.kurtz@exemplo.com
-- ==========================================================

CREATE DATABASE IF NOT EXISTS catedral_ppi
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE catedral_ppi;

-- ----------------------------------------------------------
-- ENDEREÇO
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS endereco (
    id_Endereco  INT AUTO_INCREMENT PRIMARY KEY,
    rua          VARCHAR(100) NOT NULL,
    numero       VARCHAR(10)  NULL,
    bairro       VARCHAR(60)  NULL,
    cidade       VARCHAR(60)  NOT NULL,
    UF           CHAR(2)      NOT NULL,
    CEP          CHAR(8)      NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- USUÁRIO (fiel / administrador)
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuario (
    id_Usuario          INT AUTO_INCREMENT PRIMARY KEY,
    nome                VARCHAR(100) NOT NULL,
    CPF                 CHAR(11)     NOT NULL,
    data_Nascimento     DATE         NULL,
    email               VARCHAR(100) NOT NULL,
    telefone            VARCHAR(20)  NULL,
    id_Endereco         INT          NULL,
    estado_Civil        VARCHAR(20)  NOT NULL,
    sexo                CHAR(1)      NOT NULL,             -- M / F
    tipo_Usuario        CHAR(1)      NOT NULL DEFAULT 'N', -- N = fiel, A = administrador
    senha               VARCHAR(255) NOT NULL,             -- password_hash()
    dizimista           TINYINT(1)   NOT NULL DEFAULT 0,
    consentimento_LGPD  TINYINT(1)   NOT NULL DEFAULT 0,   -- autorizou o tratamento dos dados?
    data_Consentimento  DATETIME     NULL,

    CONSTRAINT uq_usuario_cpf   UNIQUE (CPF),
    CONSTRAINT uq_usuario_email UNIQUE (email),
    CONSTRAINT fk_usuario_endereco FOREIGN KEY (id_Endereco) REFERENCES endereco (id_Endereco)
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- LIVRO DE SACRAMENTOS (antigo "registro eclesiástico")
-- tipo_Sacramento: B = Batismo, E = Primeira Eucaristia,
--                  C = Crisma,  M = Matrimônio
-- No Matrimônio: nome_Fiel = noivo(a), nome_Conjuge = cônjuge,
--                padrinho/madrinha = testemunhas.
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS eclesiastico (
    id_Eclesiastico    INT AUTO_INCREMENT PRIMARY KEY,
    tipo_Sacramento    CHAR(1)      NOT NULL DEFAULT 'B',
    nome_Fiel          VARCHAR(100) NOT NULL,
    data_Nascimento    DATE         NULL,
    naturalidade       VARCHAR(60)  NULL,
    nome_Pai           VARCHAR(100) NULL,
    nome_Mae           VARCHAR(100) NULL,
    nome_Conjuge       VARCHAR(100) NULL,
    padrinho           VARCHAR(100) NULL,
    madrinha           VARCHAR(100) NULL,
    pastor_celebrante  VARCHAR(100) NOT NULL,
    data_Sacramento    DATE         NOT NULL,
    livro              VARCHAR(10)  NOT NULL,
    folha              VARCHAR(10)  NOT NULL,
    termo              VARCHAR(10)  NOT NULL,
    observacoes        VARCHAR(255) NULL,
    id_Usuario         INT          NULL,                  -- cadastro do fiel no sistema (opcional)

    CONSTRAINT uq_sacramento_registro UNIQUE (tipo_Sacramento, livro, folha, termo),
    CONSTRAINT fk_sacramento_usuario FOREIGN KEY (id_Usuario) REFERENCES usuario (id_Usuario) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- EVENTO
-- tipo_Evento: Missa, Celebração, Sacramento, Encontro, Formação, Festa, Outro
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS evento (
    id_Evento     INT AUTO_INCREMENT PRIMARY KEY,
    tipo_Evento   VARCHAR(20)  NOT NULL DEFAULT 'Missa',
    nome_Evento   VARCHAR(100) NOT NULL,
    data_evento   DATE         NOT NULL,
    hora_evento   TIME         NULL,
    descricao     TEXT         NULL,
    id_Endereco   INT          NOT NULL,

    CONSTRAINT fk_evento_endereco FOREIGN KEY (id_Endereco) REFERENCES endereco (id_Endereco)
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- HORÁRIOS FIXOS DE MISSA (dia_Semana: 0 = domingo ... 6 = sábado)
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS horario_missa (
    id_Horario   INT AUTO_INCREMENT PRIMARY KEY,
    dia_Semana   TINYINT      NOT NULL,
    hora         TIME         NOT NULL,
    descricao    VARCHAR(100) NULL,
    id_Endereco  INT          NULL,

    CONSTRAINT fk_horario_endereco FOREIGN KEY (id_Endereco) REFERENCES endereco (id_Endereco)
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- INTENÇÃO
-- tipo_Intencao: A Ação de Graças · B Falecidos · C Saúde · D Aniversário
--                E Bodas · F Família · G Particular
-- status: P = pendente, A = aprovada, R = recusada
-- origem: S = secretaria, O = pedido online (site público / área do fiel)
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS intencao (
    id_Intencao          INT AUTO_INCREMENT PRIMARY KEY,
    tipo_Intencao        CHAR(1)      NOT NULL,
    id_Usuario           INT          NULL,
    id_Evento            INT          NULL,               -- missa em que será lida
    nome_Descricao       VARCHAR(150) NOT NULL,
    nome_Solicitante     VARCHAR(100) NULL,               -- quando não é um fiel cadastrado
    contato_Solicitante  VARCHAR(100) NULL,
    status               CHAR(1)      NOT NULL DEFAULT 'A',
    origem               CHAR(1)      NOT NULL DEFAULT 'S',
    data_Pedido          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_intencao_usuario FOREIGN KEY (id_Usuario) REFERENCES usuario (id_Usuario),
    CONSTRAINT fk_intencao_evento  FOREIGN KEY (id_Evento)  REFERENCES evento (id_Evento) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- PASTORAIS E MOVIMENTOS
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS pastoral (
    id_Pastoral     INT AUTO_INCREMENT PRIMARY KEY,
    nome            VARCHAR(80)  NOT NULL,
    descricao       VARCHAR(255) NULL,
    encontros       VARCHAR(100) NULL,                    -- ex.: "Terças, 19h30, Salão Paroquial"
    icone           VARCHAR(40)  NOT NULL DEFAULT 'bi-people',
    id_Coordenador  INT          NULL,
    ativa           TINYINT(1)   NOT NULL DEFAULT 1,

    CONSTRAINT uq_pastoral_nome UNIQUE (nome),
    CONSTRAINT fk_pastoral_coordenador FOREIGN KEY (id_Coordenador) REFERENCES usuario (id_Usuario) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pastoral_membro (
    id_Pastoral   INT          NOT NULL,
    id_Usuario    INT          NOT NULL,
    funcao        VARCHAR(40)  NOT NULL DEFAULT 'Membro',
    data_Entrada  DATE         NULL,

    PRIMARY KEY (id_Pastoral, id_Usuario),
    CONSTRAINT fk_membro_pastoral FOREIGN KEY (id_Pastoral) REFERENCES pastoral (id_Pastoral) ON DELETE CASCADE,
    CONSTRAINT fk_membro_usuario  FOREIGN KEY (id_Usuario)  REFERENCES usuario (id_Usuario)  ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- DÍZIMO (uma contribuição por fiel por mês de competência)
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS dizimo (
    id_Dizimo        INT AUTO_INCREMENT PRIMARY KEY,
    id_Usuario       INT            NOT NULL,
    competencia      DATE           NOT NULL,             -- sempre dia 1 do mês (2026-12-01)
    valor            DECIMAL(10,2)  NOT NULL,
    data_Pagamento   DATE           NOT NULL,
    forma_Pagamento  VARCHAR(20)    NOT NULL DEFAULT 'Pix',

    CONSTRAINT uq_dizimo_mes UNIQUE (id_Usuario, competencia),
    CONSTRAINT fk_dizimo_usuario FOREIGN KEY (id_Usuario) REFERENCES usuario (id_Usuario)
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- REGISTRO DE CONSENTIMENTO (LGPD – Lei 13.709/2018)
-- Guarda QUEM aceitou (ou revogou), PARA QUÊ, QUANDO e DE ONDE.
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS consentimento (
    id_Consentimento  INT AUTO_INCREMENT PRIMARY KEY,
    id_Usuario        INT          NULL,
    nome              VARCHAR(100) NOT NULL,
    email             VARCHAR(100) NULL,
    finalidade        VARCHAR(80)  NOT NULL,
    aceito            TINYINT(1)   NOT NULL,              -- 1 = aceitou, 0 = revogou/recusou
    versao_Termo      VARCHAR(10)  NOT NULL,
    ip                VARCHAR(45)  NULL,
    data_Registro     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_consentimento_usuario FOREIGN KEY (id_Usuario) REFERENCES usuario (id_Usuario) ON DELETE SET NULL
) ENGINE=InnoDB;


-- ==========================================================
-- DADOS DE EXEMPLO (fictícios)
-- ==========================================================

INSERT IGNORE INTO endereco (id_Endereco, rua, numero, bairro, cidade, UF, CEP) VALUES
(1,  'Praça Pinheiro Machado',        's/n',  'Centro',     'Santo Ângelo', 'RS', '98801000'),
(2,  'Salão Paroquial da Catedral',   's/n',  'Centro',     'Santo Ângelo', 'RS', '98801000'),
(3,  'Rua Marechal Floriano',         '1450', 'Centro',     'Santo Ângelo', 'RS', '98801010'),
(4,  'Rua Antônio Manoel',            '320',  'Centro',     'Santo Ângelo', 'RS', '98801130'),
(5,  'Avenida Brasil',                '2210', 'Aliança',    'Santo Ângelo', 'RS', '98803000'),
(6,  'Rua Três de Outubro',           '87',   'Dido',       'Santo Ângelo', 'RS', '98805110'),
(7,  'Rua Bento Gonçalves',           '1033', 'Harmonia',   'Santo Ângelo', 'RS', '98806200'),
(8,  'Rua Sete de Setembro',          '560',  'Centro',     'Santo Ângelo', 'RS', '98801400'),
(9,  'Rua Tiradentes',                '41',   'Indubras',   'Santo Ângelo', 'RS', '98808050'),
(10, 'Centro de Pastoral Diocesano',  '100',  'São Carlos', 'Santo Ângelo', 'RS', '98804000');

-- senha de todos: catedral123
INSERT IGNORE INTO usuario (id_Usuario, nome, CPF, data_Nascimento, email, telefone, id_Endereco, estado_Civil, sexo, tipo_Usuario, senha, dizimista, consentimento_LGPD, data_Consentimento) VALUES
(1,  'Secretaria Paroquial',     '54861770033', '1980-01-15', 'secretaria@catedral.exemplo', '(55) 3300-0000', 2,    'Outro',        'F', 'A', '$2y$10$UfH8wy6WeDR1diFoejvlJ.Skm2mDNgh/eCC8q1BaWvN6xYeJcM9s.', 0, 1, '2026-01-10 09:00:00'),
(2,  'Maria Helena Kurtz',       '97344287307', '1958-03-22', 'maria.kurtz@exemplo.com',     '(55) 99900-0002', 3,   'Viúvo(a)',     'F', 'N', '$2y$10$UfH8wy6WeDR1diFoejvlJ.Skm2mDNgh/eCC8q1BaWvN6xYeJcM9s.', 1, 1, '2026-02-03 10:15:00'),
(3,  'João Pedro Fagundes',      '89769103896', '1985-02-10', 'joao.fagundes@exemplo.com',   '(55) 99900-0003', 4,   'Casado(a)',    'M', 'N', '$2y$10$UfH8wy6WeDR1diFoejvlJ.Skm2mDNgh/eCC8q1BaWvN6xYeJcM9s.', 1, 1, '2026-02-03 10:20:00'),
(4,  'Ana Paula Bertoldo',       '89034078140', '1990-07-30', 'ana.bertoldo@exemplo.com',    '(55) 99900-0004', 5,   'Casado(a)',    'F', 'N', '$2y$10$UfH8wy6WeDR1diFoejvlJ.Skm2mDNgh/eCC8q1BaWvN6xYeJcM9s.', 1, 1, '2026-03-11 14:00:00'),
(5,  'Carlos Eduardo Dallmann',  '69714355834', '1972-12-05', 'carlos.dallmann@exemplo.com', '(55) 99900-0005', 6,   'Casado(a)',    'M', 'N', '$2y$10$UfH8wy6WeDR1diFoejvlJ.Skm2mDNgh/eCC8q1BaWvN6xYeJcM9s.', 1, 1, '2026-03-11 14:05:00'),
(6,  'Luciana Ferreira Bauer',   '09836730982', '1998-05-12', 'luciana.bauer@exemplo.com',   NULL,              7,   'Solteiro(a)',  'F', 'N', '$2y$10$UfH8wy6WeDR1diFoejvlJ.Skm2mDNgh/eCC8q1BaWvN6xYeJcM9s.', 0, 1, '2026-04-20 16:30:00'),
(7,  'Rafael Mendes Pires',      '17215418103', '2003-10-20', 'rafael.pires@exemplo.com',    NULL,              8,   'Solteiro(a)',  'M', 'N', '$2y$10$UfH8wy6WeDR1diFoejvlJ.Skm2mDNgh/eCC8q1BaWvN6xYeJcM9s.', 0, 1, '2026-04-20 16:35:00'),
(8,  'Irmã Teresinha Vogel',     '59168978804', '1965-08-15', 'ir.teresinha@exemplo.com',    '(55) 99900-0008', 10,  'Religioso(a)', 'F', 'A', '$2y$10$UfH8wy6WeDR1diFoejvlJ.Skm2mDNgh/eCC8q1BaWvN6xYeJcM9s.', 0, 1, '2026-01-10 09:10:00'),
(9,  'Gabriela Souza Lemos',     '43195216922', '2010-02-14', 'gabi.lemos@exemplo.com',      NULL,              9,   'Solteiro(a)',  'F', 'N', '$2y$10$UfH8wy6WeDR1diFoejvlJ.Skm2mDNgh/eCC8q1BaWvN6xYeJcM9s.', 0, 0, NULL),
(10, 'Pedro Henrique Lemos',     '89045866153', '2016-07-01', 'pedro.lemos@exemplo.com',     NULL,              9,   'Solteiro(a)',  'M', 'N', '$2y$10$UfH8wy6WeDR1diFoejvlJ.Skm2mDNgh/eCC8q1BaWvN6xYeJcM9s.', 0, 0, NULL),
(11, 'Fernanda Rosa Kehl',       '89645320402', '1993-12-08', 'fernanda.kehl@exemplo.com',   '(55) 99900-0011', 5,   'Casado(a)',    'F', 'N', '$2y$10$UfH8wy6WeDR1diFoejvlJ.Skm2mDNgh/eCC8q1BaWvN6xYeJcM9s.', 1, 1, '2026-05-02 11:00:00'),
(12, 'José Valdir Hoffmann',     '25346613293', '1949-06-24', 'jose.hoffmann@exemplo.com',   '(55) 99900-0012', NULL, 'Casado(a)',   'M', 'N', '$2y$10$UfH8wy6WeDR1diFoejvlJ.Skm2mDNgh/eCC8q1BaWvN6xYeJcM9s.', 1, 1, '2026-05-02 11:10:00');

INSERT IGNORE INTO eclesiastico (id_Eclesiastico, tipo_Sacramento, nome_Fiel, data_Nascimento, naturalidade, nome_Pai, nome_Mae, nome_Conjuge, padrinho, madrinha, pastor_celebrante, data_Sacramento, livro, folha, termo, id_Usuario) VALUES
(1,  'B', 'João Pedro Fagundes',     '1985-02-10', 'Santo Ângelo/RS', 'Osmar Fagundes',       'Lúcia Fagundes',        NULL,                   'Arlindo Fagundes',   'Neusa Fagundes',     'Pe. Antônio Lisboa',        '1985-04-14', '12', '045', '178', 3),
(2,  'B', 'Ana Paula Bertoldo',      '1990-07-30', 'Santo Ângelo/RS', 'Valmir Bertoldo',      'Rosane Bertoldo',       NULL,                   'Ivo Bertoldo',       'Cleci Bertoldo',     'Pe. Antônio Lisboa',        '1990-09-02', '15', '102', '407', 4),
(3,  'B', 'Luciana Ferreira Bauer',  '1998-05-12', 'Ijuí/RS',         'Marcos Bauer',         'Simone Ferreira Bauer', NULL,                   'Paulo Ferreira',     'Ivone Bauer',        'Pe. Marcos Weber',          '1998-06-21', '19', '033', '131', 6),
(4,  'B', 'Rafael Mendes Pires',     '2003-10-20', 'Santo Ângelo/RS', 'Jorge Pires',          'Sandra Mendes',         NULL,                   'Elton Mendes',       'Márcia Pires',       'Pe. Marcos Weber',          '2003-11-16', '22', '088', '350', 7),
(5,  'B', 'Gabriela Souza Lemos',    '2010-02-14', 'Santo Ângelo/RS', 'Daniel Lemos',         'Patrícia Souza Lemos',  NULL,                   'André Souza',        'Viviane Lemos',      'Diác. Luiz Fernando Rocha', '2010-03-07', '27', '011', '042', 9),
(6,  'B', 'Pedro Henrique Lemos',    '2016-07-01', 'Santo Ângelo/RS', 'Daniel Lemos',         'Patrícia Souza Lemos',  NULL,                   'Rodrigo Souza',      'Camila Lemos',       'Pe. Rafael Schneider',      '2016-08-28', '31', '140', '559', 10),
(7,  'B', 'Helena Kehl',             '2024-03-30', 'Santo Ângelo/RS', 'Tiago Kehl',           'Fernanda Rosa Kehl',    NULL,                   'Lucas Rosa',         'Bianca Kehl',        'Pe. Rafael Schneider',      '2024-05-19', '36', '077', '305', NULL),
(8,  'B', 'Davi Bertoldo Fagundes',  '2026-09-10', 'Santo Ângelo/RS', 'João Pedro Fagundes',  'Ana Paula Bertoldo',    NULL,                   'Carlos Dallmann',    'Luciana Bauer',      'Diác. Luiz Fernando Rocha', '2026-11-29', '38', '015', '058', NULL),
(9,  'E', 'Rafael Mendes Pires',     '2003-10-20', 'Santo Ângelo/RS', 'Jorge Pires',          'Sandra Mendes',         NULL,                   NULL,                 'Catequista Rosa Lima','Pe. Marcos Weber',         '2013-11-17', '7',  '052', '206', 7),
(10, 'E', 'Gabriela Souza Lemos',    '2010-02-14', 'Santo Ângelo/RS', 'Daniel Lemos',         'Patrícia Souza Lemos',  NULL,                   NULL,                 NULL,                 'Pe. Rafael Schneider',      '2019-11-24', '9',  '018', '070', 9),
(11, 'C', 'Rafael Mendes Pires',     '2003-10-20', 'Santo Ângelo/RS', 'Jorge Pires',          'Sandra Mendes',         NULL,                   'Elton Mendes',       NULL,                 'Dom Bispo Diocesano',       '2019-08-11', '5',  '030', '118', 7),
(12, 'C', 'Luciana Ferreira Bauer',  '1998-05-12', 'Ijuí/RS',         'Marcos Bauer',         'Simone Ferreira Bauer', NULL,                   NULL,                 'Ivone Bauer',        'Dom Bispo Diocesano',       '2014-09-07', '4',  '061', '241', 6),
(13, 'M', 'João Pedro Fagundes',     '1985-02-10', 'Santo Ângelo/RS', 'Osmar Fagundes',       'Lúcia Fagundes',        'Ana Paula Bertoldo',   'Ivo Bertoldo',       'Neusa Fagundes',     'Pe. Marcos Weber',          '2011-12-03', '8',  '120', '480', 3),
(14, 'M', 'José Valdir Hoffmann',    '1949-06-24', 'Santo Ângelo/RS', 'Ernesto Hoffmann',     'Elsa Hoffmann',         'Maria Hoffmann',       'Bruno Hoffmann',     'Clara Weber',        'Pe. Antônio Lisboa',        '1976-12-11', '2',  '090', '357', 12);

INSERT IGNORE INTO evento (id_Evento, tipo_Evento, nome_Evento, data_evento, hora_evento, descricao, id_Endereco) VALUES
(1,  'Festa',      'Festa do Santo Anjo da Guarda – Padroeiro',   '2026-10-02', '19:00:00', 'Missa solene, procissão e confraternização da comunidade.', 1),
(2,  'Encontro',   'Encontro de Preparação para Noivos',          '2026-11-14', '08:30:00', 'Encontro obrigatório para casais que vão se casar na Catedral. Inscrição na secretaria.', 2),
(3,  'Sacramento', 'Batizado Comunitário',                        '2026-11-29', '10:00:00', 'Pais e padrinhos devem ter participado do encontro de preparação.', 1),
(4,  'Missa',      'Solenidade da Imaculada Conceição',           '2026-12-08', '19:30:00', 'Dia santo de guarda.', 1),
(5,  'Encontro',   'Encontro de Pais e Padrinhos para o Batismo', '2026-12-12', '15:00:00', 'Preparação para o batizado de janeiro.', 2),
(6,  'Celebração', 'Novena de Natal nos Grupos de Família',       '2026-12-16', '20:00:00', 'Encontros nas casas. Retire o livreto da novena na secretaria.', 2),
(7,  'Missa',      'Missa Dominical',                             '2026-12-13', '10:00:00', '3º Domingo do Advento – Domingo da Alegria (Gaudete).', 1),
(8,  'Missa',      'Missa Dominical',                             '2026-12-20', '10:00:00', '4º Domingo do Advento.', 1),
(9,  'Missa',      'Missa da Noite de Natal',                     '2026-12-24', '20:00:00', 'Celebração do nascimento do Senhor. Chegue com antecedência.', 1),
(10, 'Missa',      'Missa do Natal do Senhor',                    '2026-12-25', '10:00:00', NULL, 1),
(11, 'Missa',      'Missa em Ação de Graças pelo Ano',            '2026-12-31', '19:00:00', 'Te Deum em ação de graças pelo ano de 2026.', 1),
(12, 'Missa',      'Solenidade de Santa Maria, Mãe de Deus',      '2027-01-01', '10:00:00', 'Dia Mundial da Paz.', 1),
(13, 'Formação',   'Retiro de Jovens da Catedral',                '2027-01-16', '08:00:00', 'Para jovens de 15 a 29 anos. Levar Bíblia e caderno.', 10),
(14, 'Missa',      'Quarta-feira de Cinzas – Início da Quaresma', '2027-02-10', '19:30:00', 'Dia de jejum e abstinência. Imposição das cinzas.', 1);

-- Horários fixos (FICTÍCIOS – confirme com a secretaria antes de publicar)
INSERT IGNORE INTO horario_missa (id_Horario, dia_Semana, hora, descricao, id_Endereco) VALUES
(1, 0, '07:30:00', NULL, 1),
(2, 0, '10:00:00', 'Missa das famílias', 1),
(3, 0, '19:00:00', 'Missa dos jovens', 1),
(4, 2, '19:30:00', 'Missa com novena ao Santo Anjo', 1),
(5, 3, '07:00:00', NULL, 1),
(6, 4, '19:30:00', 'Seguida de Adoração ao Santíssimo', 1),
(7, 5, '15:00:00', 'Missa pelos enfermos', 1),
(8, 6, '18:00:00', 'Missa vespertina do domingo', 1);

INSERT IGNORE INTO intencao (id_Intencao, tipo_Intencao, id_Usuario, id_Evento, nome_Descricao, nome_Solicitante, contato_Solicitante, status, origem, data_Pedido) VALUES
(1,  'A', 3,    7,    'Em ação de graças pelos 15 anos de casamento de João Pedro e Ana Paula', NULL, NULL, 'A', 'S', '2026-12-01 09:12:00'),
(2,  'B', 2,    7,    'Pela alma de Arno Kurtz, no 1º ano de falecimento',                      NULL, NULL, 'A', 'S', '2026-12-01 10:40:00'),
(3,  'C', 5,    7,    'Pela saúde e pronta recuperação de Dona Iolanda Dallmann',               NULL, NULL, 'A', 'O', '2026-12-02 18:03:00'),
(4,  'D', 11,   7,    'Pelo aniversário de Fernanda Rosa Kehl',                                 NULL, NULL, 'A', 'S', '2026-12-03 08:55:00'),
(5,  'E', 12,   8,    'Pelas Bodas de Ouro de José Valdir e Maria Hoffmann',                    NULL, NULL, 'A', 'S', '2026-12-04 15:20:00'),
(6,  'F', 4,    8,    'Pela união e proteção da família Bertoldo',                              NULL, NULL, 'A', 'O', '2026-12-05 21:10:00'),
(7,  'G', 6,    8,    'Por uma intenção particular',                                            NULL, NULL, 'A', 'O', '2026-12-05 22:45:00'),
(8,  'A', 7,    9,    'Em ação de graças pela aprovação no vestibular',                         NULL, NULL, 'A', 'S', '2026-12-06 11:00:00'),
(9,  'B', 5,    9,    'Pelas almas dos falecidos da família Dallmann',                          NULL, NULL, 'A', 'S', '2026-12-06 11:30:00'),
(10, 'C', 8,    9,    'Pelos enfermos da comunidade e pelos agentes da Pastoral da Saúde',      NULL, NULL, 'A', 'S', '2026-12-06 14:00:00'),
(11, 'F', 9,    10,   'Pela família Lemos e pelo batizado de Pedro Henrique',                   NULL, NULL, 'A', 'S', '2026-12-07 09:00:00'),
(12, 'B', 12,   4,    'Pela alma de Ernesto Hoffmann, 7º dia de falecimento',                   NULL, NULL, 'A', 'S', '2026-12-02 16:00:00'),
(13, 'A', 1,    11,   'Em ação de graças pelos dizimistas e voluntários da Catedral',           NULL, NULL, 'A', 'S', '2026-12-07 10:00:00'),
(14, 'G', 2,    NULL, 'Pelas vocações sacerdotais e religiosas da Diocese',                     NULL, NULL, 'A', 'S', '2026-12-07 10:30:00'),
(15, 'C', NULL, 7,    'Pela saúde de Seu Alcides Brum, que fará cirurgia',                      'Rosângela Brum', '(55) 99911-2233', 'P', 'O', '2026-12-08 07:42:00'),
(16, 'B', NULL, 8,    'Pela alma de Teresa Kunz, 30º dia',                                      'Marcos Kunz',    'marcos.kunz@exemplo.com', 'P', 'O', '2026-12-08 08:15:00'),
(17, 'D', 2,    9,    'Pelo aniversário da neta Júlia',                                         NULL, NULL, 'P', 'O', '2026-12-08 09:05:00');

INSERT IGNORE INTO pastoral (id_Pastoral, nome, descricao, encontros, icone, id_Coordenador) VALUES
(1, 'Pastoral da Liturgia',   'Preparação das celebrações: leitores, salmistas, acólitos e ministros.',         'Quintas, 20h – Salão Paroquial',      'bi-book',          3),
(2, 'Catequese',              'Formação de crianças, jovens e adultos para os sacramentos de iniciação cristã.','Sábados, 14h – Salas da Catequese',   'bi-mortarboard',   8),
(3, 'Pastoral da Saúde',      'Visitas a enfermos, idosos e hospitais; levar a Comunhão aos doentes.',         '1ª segunda do mês, 15h',              'bi-heart-pulse',   5),
(4, 'Pastoral do Batismo',    'Preparação de pais e padrinhos e organização dos batizados comunitários.',      '2º sábado do mês, 15h',               'bi-droplet',       4),
(5, 'Pastoral Familiar',      'Acompanhamento de casais, preparação para o matrimônio e grupos de família.',   'Última sexta do mês, 20h',            'bi-house-heart',   12),
(6, 'Pastoral da Juventude',  'Grupos de jovens, retiros e missões.',                                          'Domingos, após a missa das 19h',      'bi-lightning-charge', 7),
(7, 'Ministério de Música',   'Coral e grupos de canto das celebrações.',                                      'Quartas, 19h30 – Catedral',           'bi-music-note-beamed', 6),
(8, 'Pastoral do Dízimo',     'Acolhida e acompanhamento dos dizimistas da comunidade.',                       '1º sábado do mês, 9h',                'bi-coin',          2);

INSERT IGNORE INTO pastoral_membro (id_Pastoral, id_Usuario, funcao, data_Entrada) VALUES
(1, 3, 'Coordenador(a)', '2018-03-01'), (1, 4, 'Leitor(a)', '2019-02-10'), (1, 6, 'Salmista', '2021-05-05'), (1, 7, 'Acólito', '2020-03-15'),
(2, 8, 'Coordenador(a)', '2015-02-01'), (2, 6, 'Catequista', '2022-03-01'), (2, 9, 'Auxiliar', '2025-03-01'),
(3, 5, 'Coordenador(a)', '2017-08-01'), (3, 2, 'Visitador(a)', '2016-04-01'), (3, 8, 'Ministro(a) da Eucaristia', '2015-02-01'),
(4, 4, 'Coordenador(a)', '2023-01-15'), (4, 11, 'Membro', '2024-06-01'),
(5, 12, 'Coordenador(a)', '2010-05-01'), (5, 3, 'Casal coordenador', '2015-05-01'), (5, 4, 'Casal coordenador', '2015-05-01'),
(6, 7, 'Coordenador(a)', '2023-02-01'), (6, 9, 'Membro', '2025-02-01'),
(7, 6, 'Coordenador(a)', '2021-01-01'), (7, 11, 'Soprano', '2022-08-01'),
(8, 2, 'Coordenador(a)', '2012-01-01'), (8, 5, 'Membro', '2019-01-01');

INSERT IGNORE INTO dizimo (id_Usuario, competencia, valor, data_Pagamento, forma_Pagamento) VALUES
(2, '2026-07-01', 50.00, '2026-07-05', 'Dinheiro'), (2, '2026-08-01', 50.00, '2026-08-04', 'Dinheiro'), (2, '2026-09-01', 50.00, '2026-09-06', 'Dinheiro'),
(2, '2026-10-01', 50.00, '2026-10-05', 'Dinheiro'), (2, '2026-11-01', 50.00, '2026-11-03', 'Dinheiro'), (2, '2026-12-01', 50.00, '2026-12-06', 'Dinheiro'),
(3, '2026-07-01', 120.00, '2026-07-10', 'Pix'), (3, '2026-08-01', 120.00, '2026-08-10', 'Pix'), (3, '2026-09-01', 120.00, '2026-09-10', 'Pix'),
(3, '2026-10-01', 120.00, '2026-10-10', 'Pix'), (3, '2026-11-01', 120.00, '2026-11-10', 'Pix'),
(4, '2026-07-01', 80.00, '2026-07-15', 'Pix'), (4, '2026-09-01', 80.00, '2026-09-14', 'Pix'), (4, '2026-10-01', 80.00, '2026-10-15', 'Pix'),
(4, '2026-11-01', 80.00, '2026-11-16', 'Pix'), (4, '2026-12-01', 80.00, '2026-12-07', 'Pix'),
(5, '2026-07-01', 100.00, '2026-07-02', 'Cartão'), (5, '2026-08-01', 100.00, '2026-08-03', 'Cartão'), (5, '2026-09-01', 100.00, '2026-09-02', 'Cartão'),
(5, '2026-10-01', 100.00, '2026-10-02', 'Cartão'), (5, '2026-11-01', 100.00, '2026-11-02', 'Cartão'), (5, '2026-12-01', 100.00, '2026-12-02', 'Cartão'),
(11, '2026-09-01', 60.00, '2026-09-20', 'Pix'), (11, '2026-10-01', 60.00, '2026-10-20', 'Pix'), (11, '2026-11-01', 60.00, '2026-11-20', 'Pix'),
(12, '2026-07-01', 40.00, '2026-07-08', 'Envelope'), (12, '2026-08-01', 40.00, '2026-08-08', 'Envelope'), (12, '2026-10-01', 40.00, '2026-10-09', 'Envelope'),
(12, '2026-11-01', 40.00, '2026-11-07', 'Envelope');

INSERT IGNORE INTO consentimento (id_Consentimento, id_Usuario, nome, email, finalidade, aceito, versao_Termo, ip, data_Registro) VALUES
(1,  1,    'Secretaria Paroquial',    'secretaria@catedral.exemplo', 'Cadastro de fiel',           1, '1.0', '127.0.0.1', '2026-01-10 09:00:00'),
(2,  2,    'Maria Helena Kurtz',      'maria.kurtz@exemplo.com',     'Cadastro de fiel',           1, '1.0', '127.0.0.1', '2026-02-03 10:15:00'),
(3,  3,    'João Pedro Fagundes',     'joao.fagundes@exemplo.com',   'Cadastro de fiel',           1, '1.0', '127.0.0.1', '2026-02-03 10:20:00'),
(4,  5,    'Carlos Eduardo Dallmann', 'carlos.dallmann@exemplo.com', 'Pedido de intenção',         1, '1.0', '127.0.0.1', '2026-12-02 18:03:00'),
(5,  NULL, 'Rosângela Brum',          NULL,                          'Pedido de intenção',         1, '1.0', '127.0.0.1', '2026-12-08 07:42:00'),
(6,  NULL, 'Marcos Kunz',             'marcos.kunz@exemplo.com',     'Pedido de intenção',         1, '1.0', '127.0.0.1', '2026-12-08 08:15:00');
