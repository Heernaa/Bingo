import Cancion from "./Cancion.jsx";

/**
 * salidas (opcional): canciones que ya han sonado, se resaltan.
 * marcas (opcional): índices de casilla que el jugador ha marcado.
 * onMarcar (opcional): si llega, cada casilla es un botón que pide marcarla.
 */
export default function Carton({ canciones, salidas = [], marcas = [], onMarcar = null }) {
  const idsSalidos = new Set(salidas.map((c) => c.id));
  return (
    <div className="carton">
      {canciones.map((c, casilla) => (
        <Cancion
          key={c.id}
          cancion={c}
          sonada={idsSalidos.has(c.id)}
          marcada={marcas.includes(casilla)}
          onMarcar={onMarcar && (() => onMarcar(casilla))}
        />
      ))}
    </div>
  );
}
