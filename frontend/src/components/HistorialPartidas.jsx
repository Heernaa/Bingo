import { useEffect, useState } from "react";
import { api } from "../lib/api";
import { FAMILIAS } from "../lib/emociones.js";

const nombreFamilia = (slug) => FAMILIAS.find((f) => f.slug === slug)?.nombre ?? slug;

/**
 * Lista las partidas guardadas en MariaDB. `cambio` es cualquier valor que
 * cambie cuando la partida actual avanza, para volver a pedir la lista.
 */
export default function HistorialPartidas({ actual, cambio, onAbrir }) {
  const [partidas, setPartidas] = useState([]);
  const [error, setError] = useState(null);

  useEffect(() => {
    let vigente = true;
    api("/api/partidas.php")
      .then((datos) => {
        if (vigente) setPartidas(datos);
      })
      .catch((e) => {
        if (vigente) setError(e.message);
      });
    return () => {
      vigente = false;
    };
  }, [cambio]);

  if (error) return <p className="aviso error" role="alert">{error}</p>;
  if (partidas.length === 0) return null;

  return (
    <section className="tarjeta">
      <h2>Mis partidas</h2>
      <ul className="historial">
        {partidas.map((p) => (
          <li key={p.id}>
            <span className="resumen">
              <strong>
                #{p.id} · {nombreFamilia(p.family)}
              </strong>
              <small>
                {p.salidas} sonadas · {p.marcas} marcadas
              </small>
            </span>
            <span className={`estado ${p.estado}`}>
              {p.estado === "jugando" ? "En juego" : "Terminada"}
            </span>
            {p.id === actual ? (
              <span className="abierta">Abierta</span>
            ) : (
              <button type="button" onClick={() => onAbrir(p.id)}>
                {p.estado === "jugando" ? "Continuar" : "Ver"}
              </button>
            )}
          </li>
        ))}
      </ul>
    </section>
  );
}
