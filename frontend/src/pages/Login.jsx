import { useState } from "react";
import { postJson } from "../lib/api";
import { useNavigate } from "react-router";

const VACIO = { email: "", password: "" };

export default function Login() {
  const navigate = useNavigate();
  const [datos, setDatos] = useState(VACIO);
  const [error, setError] = useState(null);
  const [enviando, setEnviando] = useState(false);

  // Un solo handler para los dos inputs: usa el atributo name como clave.
  function cambiar(evento) {
    const { name, value } = evento.target;
    setDatos((previo) => ({ ...previo, [name]: value }));
  }

  async function enviar(evento) {
    evento.preventDefault();
    setError(null);
    setEnviando(true);
    try {
      const usuario = await postJson("/api/login.php", datos);
      setDatos(VACIO);
      console.log(usuario);
      navigate("/");
    } catch (e) {
      setError(e.message);
      // Se mantiene el email; solo se borra la contraseña.
      setDatos((previo) => ({ ...previo, password: "" }));
    } finally {
      setEnviando(false);
    }
  }

  return (
    <main className="contenedor">
      <form className="tarjeta" onSubmit={enviar}>
        <h1>Iniciar sesión</h1>

        <label>
          Email
          <input
            type="email"
            name="email"
            value={datos.email}
            onChange={cambiar}
            autoComplete="email"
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
            autoComplete="current-password"
            required
          />
        </label>

        {error && <p className="error">{error}</p>}

        <button type="submit" disabled={enviando}>
          {enviando ? "Entrando…" : "Entrar"}
        </button>
      </form>
    </main>
  );
}
