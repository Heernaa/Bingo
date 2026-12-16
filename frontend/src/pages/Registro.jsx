import { useState } from "react";
import { postJson } from "../lib/api";
import { Link, useNavigate } from "react-router";
import { useSesion } from "../lib/sesion.jsx";

const VACIO = { email: "", alias: "", password: "" };

export default function Registro() {
  const navigate = useNavigate();
  const { csrf } = useSesion();
  const [datos, setDatos] = useState(VACIO);
  const [error, setError] = useState(null);
  const [enviando, setEnviando] = useState(false);

  // Un solo handler para los tres inputs: usa el atributo name como clave.
  function cambiar(evento) {
    const { name, value } = evento.target;
    setDatos((previo) => ({ ...previo, [name]: value }));
  }

  async function enviar(evento) {
    evento.preventDefault();
    setError(null);
    setEnviando(true);
    try {
      // El csrf viaja en la cabecera X-CSRF-Token (lo pone postJson).
      const usuario = await postJson("/api/usuario.php", datos, csrf);
      setDatos(VACIO);
      console.log(usuario);
      navigate("/login");
    } catch (e) {
      setError(e.message);
    } finally {
      setEnviando(false);
    }
  }

  return (
    <main className="contenedor acceso">
      <div className="marca">Bingo musical</div>
      <form className="tarjeta" onSubmit={enviar}>
        <h1>Registro</h1>

        <label>
          Email
          <input
            type="email"
            name="email"
            value={datos.email}
            onChange={cambiar}
            maxLength={254}
            autoComplete="email"
            required
          />
        </label>

        <label>
          Alias
          <input
            type="text"
            name="alias"
            value={datos.alias}
            onChange={cambiar}
            maxLength={30}
            autoComplete="nickname"
            required
          />
        </label>

        <label>
          Contraseña
          <input
            type="password"
            name="password"
            value={datos.password}
            onChange={cambiar}
            minLength={8}
            maxLength={72}
            autoComplete="new-password"
            required
          />
        </label>

        {error && <p className="error">{error}</p>}

        <button type="submit" disabled={enviando}>
          {enviando ? "Enviando…" : "Crear cuenta"}
        </button>
      </form>
      <p>¿Ya tienes una cuenta? <Link to="/login">Inicia sesión</Link></p>
    </main>
  );
}
