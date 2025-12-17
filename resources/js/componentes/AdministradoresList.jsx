import React, { useEffect, useState } from "react";
import api from "../api/axios";
import AdminForm from "./AdminForm";

function AdministradoresList() {
    const [admins, setAdmins] = useState([]);
    const [editingAdmin, setEditingAdmin] = useState(null);

    // Cargar administradores desde la API
    const fetchAdmins = async () => {
        try {
            const response = await api.get("/administradores");
            setAdmins(response.data);
        } catch (error) {
            console.error("Error al cargar administradores:", error);
        }
    };

    useEffect(() => {
        fetchAdmins();
    }, []);

    // Eliminar administrador
    const handleDelete = async (id) => {
        if (!window.confirm("¿Deseas eliminar este administrador?")) return;

        try {
            await api.delete(`/administradores/${id}`);
            setAdmins(admins.filter(admin => admin.id !== id));
        } catch (error) {
            console.error("Error al eliminar:", error);
        }
    };

    return (
        <div>
            <h2>Administradores</h2>
            <AdminForm
                fetchAdmins={fetchAdmins}
                editingAdmin={editingAdmin}
                setEditingAdmin={setEditingAdmin}
            />
            <table border="1" cellPadding="5">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Email</th>
                        <th>Código</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    {admins.map(admin => (
                        <tr key={admin.id}>
                            <td>{admin.id}</td>
                            <td>{admin.user.persona.nombre}</td>
                            <td>{admin.user.persona.apellido}</td>
                            <td>{admin.user.email}</td>
                            <td>{admin.codigo_administrador}</td>
                            <td>
                                <button onClick={() => setEditingAdmin(admin)}>Editar</button>
                                <button onClick={() => handleDelete(admin.id)}>Eliminar</button>
                            </td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}

export default AdministradoresList;
