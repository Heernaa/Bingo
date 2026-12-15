import { Routes, Route, Link } from "react-router";
import Catalogo from "./pages/Catalogo.jsx";
import Registro from "./pages/Registro.jsx";
import Login from "./pages/Login.jsx";
import Partida from "./pages/Partida.jsx";
import RutaPrivada from "./components/RutaPrivada.jsx";

export default function App() {
  return (
    <>
      <Routes>
        {/* Públicas */}
        <Route path="/register" element={<Registro />} />
        <Route path="/login" element={<Login />} />

        {/* Privadas: todas las que estén dentro pasan por RutaPrivada */}
        <Route element={<RutaPrivada />}>
          <Route path="/" element={<Catalogo />} />
          <Route path="/partida" element={<Partida />} />
        </Route>
      </Routes>
    </>
  );
}
