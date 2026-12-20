-- Alterações à BD da E3 (correr depois do schema e dos dados da E3).
USE rapidspot;

-- Palavras-passe de teste: todas as contas de exemplo ficam com teste123
UPDATE utilizador SET palavra_passe = '$2y$10$HI/qsJhmhGTjx0bpcByp.ueOzd4oeOTfsggFsHQpTujeaPbvyMN8y'
WHERE palavra_passe LIKE '$2y$10$exemploHash%';

-- Parques sem empresa (id_empresa NULL = qualquer condutor pode entrar)
ALTER TABLE estacionamento MODIFY id_empresa INT NULL;

-- Parque de exemplo sem empresa, com a sua administradora (palavra-passe teste123)
INSERT INTO utilizador (id_empresa, nome, email, palavra_passe, perfil) VALUES
(NULL, 'Marta Lopes', 'marta.lopes@cm-cartaxo.pt', '$2y$10$HI/qsJhmhGTjx0bpcByp.ueOzd4oeOTfsggFsHQpTujeaPbvyMN8y', 'administrador');
SET @marta = LAST_INSERT_ID();

INSERT INTO estacionamento (id_empresa, id_administrador, nome, cidade, morada) VALUES
(NULL, @marta, 'Parque Municipal do Cartaxo', 'Cartaxo', 'Praça 15 de Dezembro');
SET @parque = LAST_INSERT_ID();

INSERT INTO vaga (id_estacionamento, numero, piso, estado) VALUES
(@parque, '1', 0, 'livre'), (@parque, '2', 0, 'ocupada'), (@parque, '3', 0, 'livre'),
(@parque, '4', 0, 'livre'), (@parque, '5', 0, 'livre'),   (@parque, '6', 0, 'livre');

-- Mais vagas no Cartaxo para chegar às 20 (como no Figma)
INSERT INTO vaga (id_estacionamento, numero, piso, estado) VALUES
(@parque, '7', 0, 'livre'),  (@parque, '8', 0, 'livre'),  (@parque, '9', 0, 'livre'),
(@parque, '10', 0, 'livre'), (@parque, '11', 0, 'livre'), (@parque, '12', 0, 'livre'),
(@parque, '13', 0, 'livre'), (@parque, '14', 0, 'livre'), (@parque, '15', 0, 'livre'),
(@parque, '16', 0, 'livre'), (@parque, '17', 0, 'livre'), (@parque, '18', 0, 'livre'),
(@parque, '19', 0, 'livre'), (@parque, '20', 0, 'livre');

-- Recuperar palavra-passe: guarda o código cifrado (SHA-256), vale 1 hora e só serve uma vez
CREATE TABLE recuperacao (
    id_recuperacao INT AUTO_INCREMENT,
    id_utilizador INT NOT NULL,
    codigo CHAR(64) NOT NULL UNIQUE,
    criado_em DATETIME NOT NULL,
    usado_em DATETIME,
    PRIMARY KEY (id_recuperacao),
    FOREIGN KEY (id_utilizador) REFERENCES utilizador(id_utilizador)
);
