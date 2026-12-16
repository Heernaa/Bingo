-- Marcas del jugador: índices de casilla (0..8) que ha marcado a mano.
-- Solo se puede marcar una casilla cuya canción ya ha sonado (lo valida PHP).
ALTER TABLE partidas
  ADD COLUMN IF NOT EXISTS marcas JSON NOT NULL DEFAULT '[]' AFTER salidas;
