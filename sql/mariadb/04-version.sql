-- Versión de la partida: sube en cada cambio. Una pestaña que envía una
-- versión antigua recibe 409 en vez de pisar lo que hizo la otra.
ALTER TABLE partidas
  ADD COLUMN IF NOT EXISTS version INT UNSIGNED NOT NULL DEFAULT 1 AFTER estado;
