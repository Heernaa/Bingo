import { useEffect, useState } from "react";
import { api } from "../lib/api";
import { FAMILIAS, TEMAS } from "../lib/emociones.js";

const nombreFamilia = (slug) => FAMILIAS.find((f) => f.slug === slug)?.nombre ?? slug;

/**
 * Formulario para empezar partida. Cada vez que cambian los temas pide a PHP
 * qué familias tienen canciones suficientes y deshabilita las que no.
 */
export default function NuevaPartida({ terminada, ocupado, onEmpezar }) {
  const [temas, setTemas] = useState([]);
  const [familia, setFamilia] = useState("serenas");
  const [familias, setFamilias] = useState([]); // [{family, songs, needed, available}]
  const [error, setError] = useState(null);

  useEffect(() => {
    let vigente = true;
    api(`/api/disponibilidad.php?themes=${temas.join(",")}`)
      .then((datos) => {
        if (!vigente) return;
        setFamilias(datos.families);
        setError(null);
        // Si la elegida se queda sin canciones, pasamos a la primera disponible.
        const elegida = datos.families.find((f) => f.family === familia);
        if (!elegida?.available) {
          const otra = datos.families.find((f) => f.available);
          if (otra) setFamilia(otra.family);
        }
      })
      .catch((e) => {
        if (vigente) setError(e.message);
      });
    return () => {
      vigente = false;
    };
    // familia no va en las dependencias: solo se vuelve a pedir al cambiar temas.
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [temas]);

  function alternarTema(slug) {
    setTemas((actuales) =>
      actuales.includes(slug) ? actuales.filter((t) => t !== slug) : [...actuales, slug],
    );
  }

  const hayDisponible = familias.some((f) => f.available);

  function enviar(evento) {
    evento.preventDefault();
    onEmpezar(familia, temas);
  }

  return (
    <form className="tarjeta" onSubmit={enviar}>
      <h2>Nueva partida</h2>
      {terminada && <p className="aviso">Partida terminada. ¿Otra?</p>}
      <fieldset>
        <legend>Temas (ninguno = todos)</legend>
        {TEMAS.map((t) => (
          <label key={t.slug} className="chip">
            <input
              type="checkbox"
              checked={temas.includes(t.slug)}
              onChange={() => alternarTema(t.slug)}
            />
            {t.nombre}
          </label>
        ))}
      </fieldset>
      <label htmlFor="familia">Familia de emociones</label>{" "}
      <select id="familia" value={familia} onChange={(e) => setFamilia(e.target.value)}>
        {familias.map((f) => (
          <option key={f.family} value={f.family} disabled={!f.available}>
            {nombreFamilia(f.family)} ({f.songs} canciones
            {f.available ? "" : `, faltan ${f.needed - f.songs}`})
          </option>
        ))}
      </select>{" "}
      <button type="submit" disabled={ocupado || !hayDisponible}>
        Empezar partida
      </button>
      {error && <p className="aviso error" role="alert">{error}</p>}
      {familias.length > 0 && !hayDisponible && (
        <p className="aviso">Con estos temas no hay canciones para ninguna familia.</p>
      )}
    </form>
  );
}
