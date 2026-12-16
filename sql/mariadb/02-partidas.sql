-- Partidas guardadas en MariaDB: sobreviven al logout y tienen dueño.
-- Las columnas JSON guardan arrays de ids (MariaDB valida que sean JSON).
CREATE TABLE IF NOT EXISTS partidas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT UNSIGNED NOT NULL,
  familia VARCHAR(20) NOT NULL,
  carton JSON NOT NULL,          -- ids en orden de casilla (0..8)
  bombo JSON NOT NULL,           -- ids pendientes en orden de salida: nunca sale al front
  salidas JSON NOT NULL,         -- ids que ya han sonado, en orden
  lineas_cantadas JSON NOT NULL, -- índices de LINEAS ya premiados
  canciones JSON NOT NULL,       -- mapa id => canción de las 15 del bombo
  estado ENUM('jugando', 'terminada') NOT NULL DEFAULT 'jugando',
  creada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_partidas_usuario FOREIGN KEY (usuario_id)
    REFERENCES usuarios (id) ON DELETE CASCADE,
  INDEX ix_partidas_usuario (usuario_id, estado, actualizada_en)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
