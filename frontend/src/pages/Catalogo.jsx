import { useState, useEffect } from "react";
import { Link } from "react-router";
import { api } from "../lib/api";
import Carton from "../components/Carton.jsx";
import SelectorEmocion from "../components/SelectorEmocion.jsx";
import { useSesion } from "../lib/sesion.jsx";

export default function Catalogo() {
  const [canciones, setCanciones] = useState([]);
  const [cargando, setCargando] = useState(true);
  const [error, setError] = useState("");

  const { cerrarSesion } = useSesion();

  useEffect(() => {
    let vigente = true;
    api("/api/catalogo.php")
      .then((datos) => {
        if (vigente) setCanciones(datos);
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
  return (
    <main className="contenedor">
      <h1>Bingo musical</h1>
      <p>
        <Link to="/partida">Jugar una partida</Link>
      </p>
      <SelectorEmocion className="selector" />
      {cargando && <p role="status">Cargando canciones…</p>}
      {error && (
        <p className="aviso error" role="alert">
          {error}
        </p>
      )}
      {!cargando && !error && <Carton canciones={canciones.slice(0, 9)} />}
      <p>
        Cerrar sesión{" "}
        <button type="button" onClick={cerrarSesion}>
          Cerrar sesión
        </button>
      </p>
    </main>
  );
}
