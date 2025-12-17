import { useState } from "react";
import { login } from "../api/AuthAPI";
import { useNavigate } from "react-router-dom";
import "./login.css";

export default function Login({ onLogin }) {
    const [email, setEmail] = useState("");
    const [password, setPassword] = useState("");
    const [showPassword, setShowPassword]=useState(false);
    const navigate = useNavigate();

    const handleSubmit = async (e) => {
        e.preventDefault();

        try {
            const response = await login(email, password);
            const user = response.data.user; // el usuario recibido del Backend
            //const token = response.data.token;

            localStorage.setItem("user", JSON.stringify(user));
            //localStorage.setItem("token", token);
            localStorage.setItem("role", user.role);

            onLogin(user); // estado en App

            if (user.role === "superadmin") {
                navigate("/administradores");
            } else if(user.role === 'admin'){
                navigate("/asistentes");
            }else if (user.role === "asistente") {
                navigate("/afiliados");
            } else if(user.role === 'afiliado'){
                navigate("/perfil");
            }else {
                navigate("/");
            }
        } catch (error) {
            console.error("Error al iniciar sesión:", error);
            alert("Credenciales inválidas");
        }
    };

    return (
        <div className="login-container">
            <h1 className="login-title">Bienvenido al Colegio de Auditores y Contadores Públicos</h1>

            <p className="login-subtitle">Inicie sesión aquí</p>
            <form className="login-box" onSubmit={handleSubmit}>
                <h2>Iniciar sesión</h2>

                <input className="input-field" type="email" placeholder="Correo" value={email} onChange={(e) => setEmail(e.target.value)} />

                <div className="password-group">
                    <input className="input-field" type={showPassword ? "text" : "password"} placeholder="Contraseña" value={password} onChange={(e) => setPassword(e.target.value)} />
                    <span className="toggle-password" onClick={() => setShowPassword(!showPassword)} >
                        {showPassword ? "🙈" : "👁️"}
                    </span>
                </div>

                <div className="forgot-password"><a href="#">¿Olvidó su contraseña?</a></div>

                <button className="btn-login" type="submit">Ingresar</button>
            </form>
        </div>

    );
}
