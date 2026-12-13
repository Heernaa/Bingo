import { Routes, Route, Link } from "react-router";
import Catalogo from "./pages/Catalogo.jsx";
import Registro from "./pages/Registro.jsx";
import Login from "./pages/Login.jsx";

export default function App() {
  return (
    <>
      <Routes>
        <Route path="/" element={<Catalogo />} />
        <Route path="/register" element={<Registro />} />
        <Route path="/login" element={<Login />} />
      </Routes>
    </>
  );
}
