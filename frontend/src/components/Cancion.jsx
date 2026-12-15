export default function Cancion({ cancion, marcada = false }) {
  return (
    <div className={marcada ? "casilla marcada" : "casilla"}>
      <strong>{cancion.title}</strong>
      <small>{cancion.artist}</small>
    </div>
  );
}
