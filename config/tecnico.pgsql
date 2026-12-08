-- CREATE TABLE IF NOT EXISTS tecnicos(
--     id SERIAL PRIMARY KEY,
--     nome VARCHAR(100) NOT NULL,
--     especialidade VARCHAR(80) NOT NULL,
--     ativo BOOLEAN NOT NULL DEFAULT true
-- );

-- INSERT INTO tecnicos (nome, especialidade) VALUES (
--     'Jorge','PBE,PSOF'
-- ),(
--     'Platini','BCD'
-- ),(
--     'Morato','LIMA'
-- );

-- ALTER TABLE chamados
-- ADD COLUMN tecnico_id INT NULL,
-- ADD CONSTRAINT fk_chamado_tecnico
--     FOREIGN KEY (tecnico_id) REFERENCES tecnicos(id)
--     ON DELETE SET NULL;