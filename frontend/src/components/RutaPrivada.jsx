import { Navigate, Outlet } from "react-router";
import { useSesion } from "../lib/sesion.jsx";

/** Solo deja pasar a las rutas hijas si hay un usuario conectado. */
export default function RutaPrivada() {
  const { usuario, cargando } = useSesion();

  // Mientras sesion.php no ha respondido, no sabemos si hay usuario.
  if (cargando) return <p role="status">Cargando sesión…</p>;

  // replace: sin él, "atrás" desde /login volvería aquí y redirigiría otra vez.
  if (!usuario) return <Navigate to="/login" replace />;

  return <Outlet />; // aquí se pinta la ruta hija (Catalogo, etc.)
}
