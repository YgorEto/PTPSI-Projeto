-- Links de recuperação da palavra-passe (condutor e administrador).
-- Cada link tem um código aleatório, vale 1 hora e só pode ser usado uma vez.
USE rapidspot;

CREATE TABLE IF NOT EXISTS recuperacao (
    id_recuperacao INT AUTO_INCREMENT,
    id_utilizador INT NOT NULL,
    codigo CHAR(32) NOT NULL UNIQUE,
    criado_em DATETIME NOT NULL,
    usado_em DATETIME,
    PRIMARY KEY (id_recuperacao),
    FOREIGN KEY (id_utilizador) REFERENCES utilizador(id_utilizador)
);
