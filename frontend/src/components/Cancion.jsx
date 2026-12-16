export default function Cancion({ cancion, sonada = false, marcada = false, onMarcar = null }) {
  const clase = ["casilla", sonada && "sonada", marcada && "marcada"].filter(Boolean).join(" ");
  const contenido = (
    <>
      <strong>{cancion.title}</strong>
      <small>{cancion.artist}</small>
    </>
  );
  // Sin onMarcar (catálogo) es solo una ficha. Con onMarcar, un botón: el
  // front deja pulsar cualquiera a propósito, porque quien decide es PHP.
  if (!onMarcar) return <div className={clase}>{contenido}</div>;
  return (
    <button type="button" className={clase} onClick={onMarcar} aria-pressed={marcada} disabled={marcada}>
      {contenido}
    </button>
  );
}
