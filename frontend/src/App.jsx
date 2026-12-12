import { Routes, Route, Link } from "react-router";
import Catalogo from "./pages/Catalogo";
import Registro from "./pages/Registro";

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
