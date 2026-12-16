import { useEffect, useState } from "react";
import { Link } from "react-router";
import { api, postJson } from "../lib/api";
import { useSesion } from "../lib/sesion.jsx";
import { FAMILIAS } from "../lib/emociones.js";
import Carton from "../components/Carton.jsx";
import HistorialPartidas from "../components/HistorialPartidas.jsx";

export default function Partida() {
  const { csrf, setUsuario } = useSesion();
  const [partida, setPartida] = useState(null); // lo que devuelve vista_partida()
  const [familia, setFamilia] = useState("serenas");
  const [cargando, setCargando] = useState(true);
  const [ocupado, setOcupado] = useState(false);
  const [mensaje, setMensaje] = useState(null);
  const [error, setError] = useState(null);

  // Al entrar: si tienes una partida en juego guardada, se retoma.
  useEffect(() => {
    let vigente = true;
    api("/api/partida.php")
      .then((datos) => {
        if (vigente) setPartida(datos);
      })
      .catch((e) => {
        if (vigente) setError(e.message);
      })
      .finally(() => {
        if (vigente) setCargando(false);
      });
    return () => {
      vigente = false;
    };
  }, []);

  /** Llama a un endpoint de juego; el servidor decide y devuelve el estado. */
  async function accion(ruta, cuerpo) {
    setError(null);
    setMensaje(null);
    setOcupado(true);
    try {
      return await postJson(ruta, cuerpo, csrf);
    } catch (e) {
      // Sesión caducada: RutaPrivada redirige al login.
      if (e.status === 401) setUsuario(null);
      setError(e.message);
      // Otra pestaña ha jugado: traemos el estado actual para seguir desde ahí.
      if (e.code === "stale_version" && cuerpo.partida_id) {
        api(`/api/partida.php?id=${cuerpo.partida_id}`).then(setPartida).catch(() => {});
      }
      return null;
    } finally {
      setOcupado(false);
    }
  }

  async function empezar(evento) {
    evento.preventDefault();
    const datos = await accion("/api/partida.php", { family: familia });
    if (datos) setPartida(datos);
  }

  /** Abre una partida del historial (PHP responde 404 si no es tuya). */
  async function abrir(id) {
    setError(null);
    setMensaje(null);
    try {
      setPartida(await api(`/api/partida.php?id=${id}`));
    } catch (e) {
      setError(e.message);
    }
  }

  /** Acción sobre la partida actual: siempre con su id y la versión que vemos. */
  function jugar(ruta, extra = {}) {
    return accion(ruta, { partida_id: partida.id, version: partida.version, ...extra });
  }

  async function sacar() {
    const datos = await jugar("/api/bombo.php");
    if (datos) setPartida(datos.partida);
  }

  async function marcar(casilla) {
    const datos = await jugar("/api/marcar.php", { casilla });
    if (datos) setPartida(datos);
  }

  async function cantar(tipo) {
    const datos = await jugar("/api/cantar.php", { tipo });
    if (!datos) return;
    setPartida(datos.partida);
    setMensaje(tipo === "bingo" ? "¡Bingo! Has ganado la partida." : "¡Línea correcta!");
  }

  if (cargando) return <p role="status">Cargando partida…</p>;

  const jugando = partida?.estado === "jugando";
  const ultima = partida?.salidas.at(-1);

  return (
    <main className="contenedor">
      <h1>Bingo musical</h1>
      <p>
        <Link to="/">Volver al catálogo</Link>
      </p>

      {error && (
        <p className="aviso error" role="alert">
          {error}
        </p>
      )}
      {mensaje && (
        <p className="aviso" role="status">
          {mensaje}
        </p>
      )}

      {!jugando && (
        <form className="tarjeta" onSubmit={empezar}>
          {partida && <p>Partida terminada. ¿Otra?</p>}
          <label htmlFor="familia">Familia de emociones</label>{" "}
          <select
            id="familia"
            value={familia}
            onChange={(e) => setFamilia(e.target.value)}
          >
            {FAMILIAS.map((f) => (
              <option key={f.slug} value={f.slug}>
                {f.nombre}
              </option>
            ))}
          </select>{" "}
          <button type="submit" disabled={ocupado}>
            Empezar partida
          </button>
        </form>
      )}

      {partida && (
        <>
          <section className="tarjeta">
            {ultima ? (
              <p>
                Ha salido: <strong>{ultima.title}</strong> — {ultima.artist}
              </p>
            ) : (
              <p>Todavía no ha salido ninguna canción.</p>
            )}
            <p>Quedan {partida.restantes} canciones en el bombo.</p>
            {jugando && (
              <div className="acciones">
                <button
                  type="button"
                  onClick={sacar}
                  disabled={ocupado || partida.restantes === 0}
                >
                  Sacar canción
                </button>
                <button type="button" onClick={() => cantar("linea")} disabled={ocupado}>
                  ¡Línea!
                </button>
                <button type="button" onClick={() => cantar("bingo")} disabled={ocupado}>
                  ¡Bingo!
                </button>
              </div>
            )}
          </section>

          <Carton
            canciones={partida.carton}
            salidas={partida.salidas}
            marcas={partida.marcas}
            onMarcar={jugando ? marcar : null}
          />

          {partida.salidas.length > 0 && (
            <section className="tarjeta">
              <h2>Canciones que han salido</h2>
              <ol>
                {partida.salidas.map((c) => (
                  <li key={c.id}>
                    {c.title} — {c.artist}
                  </li>
                ))}
              </ol>
            </section>
          )}
        </>
      )}
      <HistorialPartidas
        actual={partida?.id}
        cambio={`${partida?.id}-${partida?.version}`}
        onAbrir={abrir}
      />
    </main>
  );
}
