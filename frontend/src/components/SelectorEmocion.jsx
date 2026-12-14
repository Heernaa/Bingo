import { useState } from "react";
import { postJson } from "../lib/api.js";
import { EMOCIONES, FAMILIAS, TEMAS } from "../lib/emociones.js";

/** "calma" -> "Calma", para listar las emociones de cada familia. */
function nombreEmocion(slug) {
  return EMOCIONES.find((e) => e.slug === slug)?.nombre ?? slug;
}

export default function SelectorEmocion() {
  const [family, setFamily] = useState("serenas");
  const [temas, setTemas] = useState([]);
  const [mensaje, setMensaje] = useState("");

  function alternarTema(slug) {
    setTemas((actuales) =>
      actuales.includes(slug)
        ? actuales.filter((t) => t !== slug) // quitar
        : [...actuales, slug],
    ); // añadir (copia nueva)
  }

  async function enviar(evento) {
    evento.preventDefault(); // sin recargar la página
    try {
      const datos = await postJson("/api/disponibilidad.php", {
        family,
        themes: temas,
      });
      setMensaje(`PHP acepta «${datos.family}»: ${datos.emotions.join(", ")}`);
    } catch (e) {
      setMensaje(`Error ${e.status}: ${e.message}`);
    }
  }

  return (
    <form className="tarjeta" onSubmit={enviar}>
      <label htmlFor="family">Familia de emociones</label>
      <select
        id="family"
        value={family}
        onChange={(e) => setFamily(e.target.value)}
      >
        {FAMILIAS.map((f) => (
          <option key={f.slug} value={f.slug}>
            {f.nombre} ({f.emociones.map(nombreEmocion).join(", ")})
          </option>
        ))}
        {/* Una emoción suelta ya no es una familia: PHP la rechaza. */}
        <option value="calma">Calma (provoca un 422)</option>
      </select>
      <fieldset>
        <legend>Temas</legend>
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
      <button type="submit">Comprobar con PHP</button>
      {mensaje && <p role="status">{mensaje}</p>}
    </form>
  );
}
