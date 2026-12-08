CREATE TABLE IF NOT EXISTS tecnicos (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(120) NOT NULL UNIQUE,
    especialidade VARCHAR(120) NOT NULL
);

CREATE TABLE IF NOT EXISTS chamados (
    id SERIAL PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    prioridade VARCHAR(20) NOT NULL DEFAULT 'Media',
    status VARCHAR(20) NOT NULL DEFAULT 'Aberto',
    tecnico_id INTEGER NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_chamados_tecnico
        FOREIGN KEY (tecnico_id)
        REFERENCES tecnicos(id)
        ON DELETE SET NULL,
    CONSTRAINT chk_chamados_prioridade
        CHECK (prioridade IN ('Baixa', 'Media', 'Alta')),
    CONSTRAINT chk_chamados_status
        CHECK (status IN ('Aberto', 'Em Andamento', 'Fechado'))
);

INSERT INTO tecnicos (nome, especialidade)
VALUES
    ('Ana Silva', 'Rede e infraestrutura'),
    ('Carlos Souza', 'Hardware e computadores')
ON CONFLICT DO NOTHING;

