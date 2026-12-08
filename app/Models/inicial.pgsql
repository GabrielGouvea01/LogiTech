-- CREATE TYPE prioridade_chamado AS ENUM ('Baixa','Media','Alta');
-- CREATE TYPE status_chamado AS ENUM ('Aberto','Em Andamento','Concluida');

-- CREATE TABLE IF NOT EXISTS chamados(
--     id SERIAL PRIMARY KEY,
--     titulo VARCHAR(120) NOT NULL,
--     descricao TEXT NOT NULL,
--     prioridade prioridade_chamado NOT NULL DEFAULT 'Media',
--     status status_chamado NOT NULL DEFAULT 'Aberto',
--     criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
-- );

INSERT INTO chamados (titulo, descricao, prioridade, status) VALUES(
    'Servidor de arquivos offline',
    'O compartilhamento \\SRV01 não responde na rede interna',
    'Alta',
    'Aberto'
),
(
    'Troca de teclado na máquina 14',
    'Tecla Enter danificada no setor financeiro',
    'Baixa',
    'Concluida'

);