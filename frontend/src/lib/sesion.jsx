import { createContext, useContext, useEffect, useState } from "react";
import { api } from "./api";

const SesionContext = createContext(null);

/** Pide la sesión a PHP al arrancar y la comparte con toda la app. */
export function SesionProvider({ children }) {
  const [csrf, setCsrf] = useState(null);
  const [usuario, setUsuario] = useState(null);
  const [cargando, setCargando] = useState(true);

  useEffect(() => {
    let vigente = true;
    api("/api/sesion.php")
      .then((datos) => {
        if (!vigente) return;
        setCsrf(datos.csrf);
        setUsuario(datos.usuario);
      })
      .catch((e) => console.error("Sesión:", e.message))
      .finally(() => {
        if (vigente) setCargando(false);
      });
    return () => {
      vigente = false;
    };
  }, []);

  return (
    <SesionContext value={{ csrf, usuario, setUsuario, cargando }}>
      {children}
    </SesionContext>
  );
}

export function useSesion() {
  return useContext(SesionContext);
}
