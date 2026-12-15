import Cancion from "./Cancion.jsx";

/** salidas (opcional): canciones que ya han salido del bombo, para marcarlas. */
export default function Carton({ canciones, salidas = [] }) {
  const idsSalidos = new Set(salidas.map((c) => c.id));
  return (
    <div className="carton">
      {canciones.map((c) => (
        <Cancion key={c.id} cancion={c} marcada={idsSalidos.has(c.id)} />
      ))}
    </div>
  );
}
