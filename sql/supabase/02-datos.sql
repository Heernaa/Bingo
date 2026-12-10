INSERT INTO public.canciones
  (id, title, artist, audio_path, theme_slug, emotion_slug, active) VALUES
  -- calma
  (1, 'Lago de cristal', 'Orquesta Brisa', '/audio/lago-de-cristal.mp3', 'clasicos', 'calma', true),
  (2, 'Pausa', 'Luna Llena', '/audio/pausa.mp3', 'pop', 'calma', true),
  (3, 'Té de jazmín', 'Yume Ensemble', '/audio/te-de-jazmin.mp3', 'anime', 'calma', true),
  (4, 'Aldea tranquila', 'Pixel Orquesta', '/audio/aldea-tranquila.mp3', 'videojuegos', 'calma', true),
  (5, 'Marea baja', 'Delta Sur', '/audio/marea-baja.mp3', 'electronica', 'calma', true),
  -- alegria
  (6, 'Domingo de sol', 'Los Satélites', '/audio/domingo-de-sol.mp3', 'pop', 'alegria', true),
  (7, 'Fiesta de estreno', 'Gran Pantalla', '/audio/fiesta-de-estreno.mp3', 'cine', 'alegria', true),
  (8, 'Moneda dorada', 'Turbo Kids', '/audio/moneda-dorada.mp3', 'videojuegos', 'alegria', true),
  (9, 'Primavera en danza', 'Cuarteto Aurora', '/audio/primavera-en-danza.mp3', 'clasicos', 'alegria', true),
  (10, 'Festival de linternas', 'Studio Hikari', '/audio/festival-de-linternas.mp3', 'anime', 'alegria', true),
  -- energia
  (11, 'Pulso de neón', 'Delta Sur', '/audio/pulso-de-neon.mp3', 'electronica', 'energia', true),
  (12, 'Ruta nocturna', 'Turbo Kids', '/audio/ruta-nocturna.mp3', 'videojuegos', 'energia', true),
  (13, 'Sin freno', 'Mar de Neón', '/audio/sin-freno.mp3', 'pop', 'energia', true),
  (14, 'Entrenamiento relámpago', 'Hoshi Club', '/audio/entrenamiento-relampago.mp3', 'anime', 'energia', true),
  (15, 'Persecución en la ciudad', 'Orquesta del Estreno', '/audio/persecucion-en-la-ciudad.mp3', 'cine', 'energia', true),
  -- euforia
  (16, 'Drop infinito', 'Delta Sur', '/audio/drop-infinito.mp3', 'electronica', 'euforia', true),
  (17, 'Todo el mundo salta', 'Los Satélites', '/audio/todo-el-mundo-salta.mp3', 'pop', 'euforia', true),
  (18, 'Transformación final', 'Hoshi Club', '/audio/transformacion-final.mp3', 'anime', 'euforia', true),
  (19, 'Gran final', 'Gran Pantalla', '/audio/gran-final.mp3', 'cine', 'euforia', true),
  (20, 'Nivel máximo', 'Pixel Orquesta', '/audio/nivel-maximo.mp3', 'videojuegos', 'euforia', true),
  -- tension
  (21, 'Jefe final', 'Turbo Kids', '/audio/jefe-final.mp3', 'videojuegos', 'tension', true),
  (22, 'Cuenta atrás', 'Los Créditos Finales', '/audio/cuenta-atras.mp3', 'cine', 'tension', true),
  (23, 'Alarma silenciosa', 'Vacío Digital', '/audio/alarma-silenciosa.mp3', 'electronica', 'tension', true),
  (24, 'Tormenta en el valle', 'Trío Marfil', '/audio/tormenta-en-el-valle.mp3', 'clasicos', 'tension', true),
  (25, 'Sombras en el templo', 'Studio Hikari', '/audio/sombras-en-el-templo.mp3', 'anime', 'tension', true),
  -- nostalgia
  (26, 'Cinta de casete', 'Luna Llena', '/audio/cinta-de-casete.mp3', 'pop', 'nostalgia', true),
  (27, 'Cartucho soplado', 'Turbo Kids', '/audio/cartucho-soplado.mp3', 'videojuegos', 'nostalgia', true),
  (28, 'Cine de barrio', 'Orquesta del Estreno', '/audio/cine-de-barrio.mp3', 'cine', 'nostalgia', true),
  (29, 'Vals del recuerdo', 'Orquesta Brisa', '/audio/vals-del-recuerdo.mp3', 'clasicos', 'nostalgia', true),
  (30, 'Radio de madrugada', 'Cinta Magnética', '/audio/radio-de-madrugada.mp3', 'electronica', 'nostalgia', true),
  -- tristeza
  (31, 'Adiós en el andén', 'Gran Pantalla', '/audio/adios-en-el-anden.mp3', 'cine', 'tristeza', true),
  (32, 'Réquiem de otoño', 'Cuarteto Aurora', '/audio/requiem-de-otono.mp3', 'clasicos', 'tristeza', true),
  (33, 'Lluvia sobre el tejado', 'Yume Ensemble', '/audio/lluvia-sobre-el-tejado.mp3', 'anime', 'tristeza', true),
  (34, 'Mensaje sin respuesta', 'Mar de Neón', '/audio/mensaje-sin-respuesta.mp3', 'pop', 'tristeza', true),
  -- rabia
  (35, 'Circuito en llamas', 'Vacío Digital', '/audio/circuito-en-llamas.mp3', 'electronica', 'rabia', true),
  (36, 'Modo difícil', 'Pixel Orquesta', '/audio/modo-dificil.mp3', 'videojuegos', 'rabia', true),
  (37, 'Portazo', 'Los Satélites', '/audio/portazo.mp3', 'pop', 'rabia', true),
  (38, 'Venganza al amanecer', 'Los Créditos Finales', '/audio/venganza-al-amanecer.mp3', 'cine', 'rabia', true),
  -- melancolia
  (39, 'Nocturno gris', 'Trío Marfil', '/audio/nocturno-gris.mp3', 'clasicos', 'melancolia', true),
  (40, 'Pétalos', 'Studio Hikari', '/audio/petalos.mp3', 'anime', 'melancolia', true),
  (41, 'Luces de autopista', 'Cinta Magnética', '/audio/luces-de-autopista.mp3', 'electronica', 'melancolia', true),
  (42, 'Café vacío', 'Orquesta del Estreno', '/audio/cafe-vacio.mp3', 'cine', 'melancolia', true),
  -- esperanza
  (43, 'Nuevo comienzo', 'Los Satélites', '/audio/nuevo-comienzo.mp3', 'pop', 'esperanza', true),
  (44, 'Punto de guardado', 'Pixel Orquesta', '/audio/punto-de-guardado.mp3', 'videojuegos', 'esperanza', true),
  (45, 'Amanecer en la sierra', 'Cuarteto Aurora', '/audio/amanecer-en-la-sierra.mp3', 'clasicos', 'esperanza', true),
  (46, 'Cometa de papel', 'Hoshi Club', '/audio/cometa-de-papel.mp3', 'anime', 'esperanza', true),
  -- ternura
  (47, 'Siesta con gatos', 'Yume Ensemble', '/audio/siesta-con-gatos.mp3', 'anime', 'ternura', true),
  (48, 'Cuna de estrellas', 'Gran Pantalla', '/audio/cuna-de-estrellas.mp3', 'cine', 'ternura', true),
  (49, 'Nana para dos', 'Trío Marfil', '/audio/nana-para-dos.mp3', 'clasicos', 'ternura', true),
  (50, 'Mañanas contigo', 'Mar de Neón', '/audio/mananas-contigo.mp3', 'pop', 'ternura', true),
  -- sorpresa
  (51, 'Cofre misterioso', 'Turbo Kids', '/audio/cofre-misterioso.mp3', 'videojuegos', 'sorpresa', true),
  (52, 'Giro inesperado', 'Delta Sur', '/audio/giro-inesperado.mp3', 'electronica', 'sorpresa', true),
  (53, 'Silencio y estallido', 'Vacío Digital', '/audio/silencio-y-estallido.mp3', 'electronica', 'sorpresa', true),
  (54, 'Fanfarria sorpresa', 'Orquesta Brisa', '/audio/fanfarria-sorpresa.mp3', 'clasicos', 'sorpresa', true),
  -- inactiva a propósito: comparte tema y emoción con la 2 para probar el filtro
  (55, 'Canción retirada', 'Luna Llena', '/audio/cancion-retirada.mp3', 'pop', 'calma', false);
