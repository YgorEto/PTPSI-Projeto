-- Palavra-passe de teste para as contas de exemplo: teste123
-- (as hashes em dadosRapidSpot1.sql são apenas exemplos e não funcionam)
USE rapidspot;
UPDATE utilizador SET palavra_passe = '$2y$10$HI/qsJhmhGTjx0bpcByp.ueOzd4oeOTfsggFsHQpTujeaPbvyMN8y' WHERE palavra_passe LIKE '$2y$10$exemploHash%';
