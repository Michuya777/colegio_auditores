import React, { useEffect, useState } from "react";
import api from "../api/axios";

function AdminForm({ fetchAdmins, editingAdmin, setEditingAdmin }) {
    const [form, setForm] = useState({
        nombre: "",
        apellido: "",
        carnet_identidad: "",
        fecha_nacimiento: "",
        sexo: "MASCULINO",
        direccion: "",
        correo: "",
        num_ref: "",
        email: "",
        password: "",
        codigo_administrador: ""
    });

    useEffect(() => {
        if (editingAdmin) {
            const { user, ...rest } = editingAdmin;
            setForm({
                nombre: user.persona.nombre,
                apellido: user.persona.apellido,
                carnet_identidad: user.persona.carnet_identidad,
                fecha_nacimiento: user.persona.fecha_nacimiento,
                sexo: user.persona.sexo,
                direccion: user.persona.direccion,
                correo: user.persona.correo,
                num_ref: user.persona.num_ref,
                email: user.email,
                password: "",
                codigo_administrador: rest.codigo_administrador
            });
        }
    }, [editingAdmin]);

    const handleChange = (e) => {
        setForm({ ...form, [e.target.name]: e.target.value });
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        try {
            if (editingAdmin) {
                await api.put(`/administradores/${editingAdmin.id}`, form);
                setEditingAdmin(null);
            } else {
                await api.post("/administradores", form);
            }
            setForm({
                nombre: "",
                apellido: "",
                carnet_identidad: "",
                fecha_nacimiento: "",
                sexo: "MASCULINO",
                direccion: "",
                correo: "",
                num_ref: "",
                email: "",
                password: "",
                codigo_administrador: ""
            });
            fetchAdmins();
        } catch (error) {
            console.error("Error al guardar:", error);
        }
    };

    return (
        <form onSubmit={handleSubmit}>
            <h3>{editingAdmin ? "Editar Administrador" : "Nuevo Administrador"}</h3>
            <input name="nombre" placeholder="Nombre" value={form.nombre} onChange={handleChange} required />
            <input name="apellido" placeholder="Apellido" value={form.apellido} onChange={handleChange} required />
            <input name="carnet_identidad" placeholder="CI" value={form.carnet_identidad} onChange={handleChange} required />
            <input name="fecha_nacimiento" type="date" value={form.fecha_nacimiento} onChange={handleChange} required />
            <select name="sexo" value={form.sexo} onChange={handleChange}>
                <option value="MASCULINO">MASCULINO</option>
                <option value="FEMENINO">FEMENINO</option>
            </select>
            <input name="direccion" placeholder="Dirección" value={form.direccion} onChange={handleChange} required />
            <input name="correo" type="email" placeholder="Correo" value={form.correo} onChange={handleChange} required />
            <input name="num_ref" placeholder="Teléfono" value={form.num_ref} onChange={handleChange} required />
            <input name="email" type="email" placeholder="Email Usuario" value={form.email} onChange={handleChange} required />
            {!editingAdmin && <input name="password" type="password" placeholder="Contraseña" value={form.password} onChange={handleChange} required />}
            <input name="codigo_administrador" placeholder="Código Admin" value={form.codigo_administrador} onChange={handleChange} required />
            <button type="submit">{editingAdmin ? "Actualizar" : "Crear"}</button>
        </form>
    );
}

export default AdminForm;
