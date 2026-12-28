-- Alterações à BD da E3 (correr depois do schema e dos dados da E3).
USE rapidspot;

-- Parques sem empresa (id_empresa NULL = qualquer condutor pode entrar)
ALTER TABLE estacionamento MODIFY id_empresa INT NULL;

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

-- Dados da apresentação: tiram-se os exemplos da E3 e entram os nossos
DELETE FROM pedido_outra_vaga;
DELETE FROM senha;
DELETE FROM condutor;
DELETE FROM vaga;
DELETE FROM estacionamento;
DELETE FROM utilizador;
DELETE FROM empresa;
ALTER TABLE pedido_outra_vaga AUTO_INCREMENT = 1;
ALTER TABLE senha AUTO_INCREMENT = 1;
ALTER TABLE condutor AUTO_INCREMENT = 1;
ALTER TABLE vaga AUTO_INCREMENT = 1;
ALTER TABLE estacionamento AUTO_INCREMENT = 1;
ALTER TABLE utilizador AUTO_INCREMENT = 1;
ALTER TABLE empresa AUTO_INCREMENT = 1;

INSERT INTO empresa (nome, codigo, codigo_atualizado_em) VALUES
('ShopTech Centro Tecnológico', 'PSTECH', NOW()),
('Hospital do Tejo Revive', 'TEJOH1', NOW()),
('Universidade Privada VFX', 'VFXPARK', NOW());

-- todas as contas com a palavra-passe teste123
SET @passe = '$2y$10$HI/qsJhmhGTjx0bpcByp.ueOzd4oeOTfsggFsHQpTujeaPbvyMN8y';
INSERT INTO utilizador (id_empresa, nome, email, palavra_passe, perfil) VALUES
(1, 'João Lopes', 'joaolopes@shtech.pt', @passe, 'administrador'),
(2, 'Rute Maria', 'rutemaria@revive.pt', @passe, 'administrador'),
(NULL, 'Nathalia Santos', 'nathaliasantos@hotmail.com', @passe, 'administrador'),
(3, 'Luís Augusto', 'augustoluis@univfx.pt', @passe, 'administrador'),
(NULL, 'Januário Meirelles', 'januariomeirelles@gmail.com', @passe, 'administrador'),
(1, 'Ana Ferreira', 'ana.ferreira@shtech.pt', @passe, 'condutor'),
(3, 'Bruno Costa', 'bruno.costa@univfx.pt', @passe, 'condutor'),
(NULL, 'Daniel Sousa', 'daniel.sousa@hotmail.com', @passe, 'condutor'),
(2, 'Carla Martins', 'carla.martins@revive.pt', @passe, 'condutor'),
(NULL, 'Eduarda Lopes', 'eduarda.lopes@gmail.com', @passe, 'condutor'),
(NULL, 'Mário Gomes', 'mario.gomes@gmail.com', @passe, 'condutor');

INSERT INTO estacionamento (id_empresa, id_administrador, nome, cidade, morada) VALUES
(1, 1, 'ShopTech Centro Tecnológico', 'Lisboa', 'Rua do Peregrino, 4, 1100-410 Lisboa'),
(2, 2, 'Hospital do Tejo Revive', 'Alverca', 'Rua do Hospital, 60, 2615-050 Alverca do Ribatejo'),
(NULL, 3, 'Estacionamento Público de Vila Franca de Xira', 'Vila Franca de Xira', 'Avenida Lucas Eugénio, 20, 2600-180 Vila Franca de Xira'),
(3, 4, 'Universidade Privada VFX', 'Vila Franca de Xira', 'Avenida dos Combatentes, 23, 2600-231 Vila Franca de Xira'),
(NULL, 5, 'Parque Municipal Céu Azul', 'Lisboa', 'Rua da Liberdade, 50, 1250-096 Lisboa');

-- vagas numeradas a partir de 1 em cada piso, todas livres
INSERT INTO vaga (id_estacionamento, numero, piso) VALUES
-- ShopTech: 20 vagas em 2 pisos
(1, '1', 0), (1, '2', 0), (1, '3', 0), (1, '4', 0), (1, '5', 0),
(1, '6', 0), (1, '7', 0), (1, '8', 0), (1, '9', 0), (1, '10', 0),
(1, '1', 1), (1, '2', 1), (1, '3', 1), (1, '4', 1), (1, '5', 1),
(1, '6', 1), (1, '7', 1), (1, '8', 1), (1, '9', 1), (1, '10', 1),
-- Hospital: 20 vagas em 2 pisos
(2, '1', 0), (2, '2', 0), (2, '3', 0), (2, '4', 0), (2, '5', 0),
(2, '6', 0), (2, '7', 0), (2, '8', 0), (2, '9', 0), (2, '10', 0),
(2, '1', 1), (2, '2', 1), (2, '3', 1), (2, '4', 1), (2, '5', 1),
(2, '6', 1), (2, '7', 1), (2, '8', 1), (2, '9', 1), (2, '10', 1),
-- Estacionamento Público de Vila Franca de Xira: 20 vagas no piso 0
(3, '1', 0), (3, '2', 0), (3, '3', 0), (3, '4', 0), (3, '5', 0),
(3, '6', 0), (3, '7', 0), (3, '8', 0), (3, '9', 0), (3, '10', 0),
(3, '11', 0), (3, '12', 0), (3, '13', 0), (3, '14', 0), (3, '15', 0),
(3, '16', 0), (3, '17', 0), (3, '18', 0), (3, '19', 0), (3, '20', 0),
-- Universidade: 20 vagas no piso 0
(4, '1', 0), (4, '2', 0), (4, '3', 0), (4, '4', 0), (4, '5', 0),
(4, '6', 0), (4, '7', 0), (4, '8', 0), (4, '9', 0), (4, '10', 0),
(4, '11', 0), (4, '12', 0), (4, '13', 0), (4, '14', 0), (4, '15', 0),
(4, '16', 0), (4, '17', 0), (4, '18', 0), (4, '19', 0), (4, '20', 0),
-- Céu Azul: 10 vagas em 3 pisos
(5, '1', 0), (5, '2', 0), (5, '3', 0), (5, '4', 0),
(5, '1', 1), (5, '2', 1), (5, '3', 1),
(5, '1', 2), (5, '2', 2), (5, '3', 2);
