import { Routes, Route, Link } from "react-router";
import Catalogo from "./pages/Catalogo.jsx";
import Registro from "./pages/Registro.jsx";

export default function App() {
  return (
    <>
      <Routes>
        <Route path="/" element={<Catalogo />} />
        <Route path="/register" element={<Registro />} />
      </Routes>
    </>
  );
}
