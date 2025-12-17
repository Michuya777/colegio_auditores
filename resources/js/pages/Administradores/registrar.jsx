import React, { useState } from "react";
import { crearAdministrador } from "../../api/AdministradoresAPI";

import api, { getCsrfCookie } from "../../api/axios";
import { useNavigate } from "react-router-dom";
import Button from "../../componentes/Button";

export default function Crear() {
    const navigate = useNavigate();
    const [form, setForm] = useState({
        nombre: "",
        apellido: "",
        carnet_identidad: "",
        direccion: "",
        sexo: "",
        fecha_nacimiento: "",
        num_ref: "",
        email: "",
        password: "",
        codigo_administrador: ""
    });
    const [error, setError] = useState(null);

    const handleChange = (e) => {
        setForm({ ...form, [e.target.name]: e.target.value });
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setError(null);

        //const dataToSend = { ...form };




        try {
            await getCsrfCookie();
            //await api.get("/sanctum/csrf-cookie");  // obtiene cookie CSRF
            //await api.post("/login", { email: superadminEmail, password: superadminPassword });
            //await api.post("/login", { email, password });
            console.log("Datos que se enviarán:", form);
            await crearAdministrador(form);
            navigate("/administradores"); // Redirige a la lista
        } catch (err) {
            console.error("Error al registrar administrador:", err.response?.data || err);
            setError(err.response?.data?.message || "No se pudo registrar el administrador");
        }

    };

    const handleCancel = () => {
        navigate("/administradores"); // Regresa a la lista de administradores
    };

    return (
        <div>
            <h1>Registrar Administrador</h1>
            {error && <p style={{ color: "red" }}>{error}</p>}

            <form onSubmit={handleSubmit}>
                {/* Campos del formulario */}
                <div>
                    <label>Nombre:</label>
                    <input name="nombre" value={form.nombre} onChange={handleChange} required />
                </div>
                <div>
                    <label>Apellido:</label>
                    <input name="apellido" value={form.apellido} onChange={handleChange} required />
                </div>
                <div>
                    <label>CI:</label>
                    <input name="carnet_identidad" value={form.carnet_identidad} onChange={handleChange} required />
                </div>
                <div>
                    <label>Dirección:</label>
                    <input name="direccion" value={form.direccion} onChange={handleChange} required />
                </div>
                <div>
                    <label>Sexo:</label>
                    <select name="sexo" value={form.sexo} onChange={handleChange} required>
                        <option value="">Seleccione</option>
                        <option value="MASCULINO">Masculino</option>
                        <option value="FEMENINO">Femenino</option>
                    </select>
                </div>
                <div>
                    <label>Fecha de Nacimiento:</label>
                    <input type="date" name="fecha_nacimiento" value={form.fecha_nacimiento} onChange={handleChange} required />
                </div>
                <div>
                    <label>Número de Referencia:</label>
                    <input name="num_ref" value={form.num_ref} onChange={handleChange} required />
                </div>
                <div>
                    <label>Código Administrador:</label>
                    <input name="codigo_administrador" value={form.codigo_administrador} onChange={handleChange} required />
                </div>
                <div>
                    <label>Email:</label>
                    <input type="email" name="email" value={form.email} onChange={handleChange} required />
                </div>
                <div>
                    <label>Contraseña:</label>
                    <input type="password" name="password" value={form.password} onChange={handleChange} required />
                    <small>El administrador podrá cambiarla después.</small>
                </div>

                <div style={{ marginTop: "20px" }}>
                    <Button type="submit">Registrar</Button>
                    <Button type="button" onClick={handleCancel} style={{ marginLeft: "10px" }}>Cancelar</Button>
                </div>
            </form>
        </div>
    );
}

