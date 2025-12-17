import React, { useEffect, useState } from "react";
import { getAdministradores, eliminarAdministrador } from "../../api/AdministradoresAPI";
import Table from "../../componentes/Table";
import Button from "../../componentes/Button";
import { useNavigate } from "react-router-dom";

export default function Administradores() {
    const navigate = useNavigate();
    const [administradores, setAdministradores] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    // Cargar administradores al montar el componente
    useEffect(() => {
        fetchAdministradores();
    }, []);

    const fetchAdministradores = async () => {
        setLoading(true);
        setError(null);
        try {
            const res = await getAdministradores();
            // Asegurar que sea un array
            const admins = Array.isArray(res.data) ? res.data : [];
            setAdministradores(admins);
        } catch (err) {
            console.error("Error al obtener administradores:", err);
            setError("No se pudo cargar la lista de administradores.");
        } finally {
            setLoading(false);
        }
    };

    const handleEliminar = async (id) => {
        if (!window.confirm("¿Desea eliminar este administrador?")) return;

        try {
            await eliminarAdministrador(id);
            // Recargar lista después de eliminar
            fetchAdministradores();
        } catch (err) {
            console.error("Error al eliminar administrador:", err);
            setError("No se pudo eliminar el administrador.");
        }
    };

    // Preparar datos para la tabla
    const data = administradores.map((admin) => ({
        id: admin.id,
        codigo: admin.codigo_administrador,
        email: admin.user?.email || "-",
        nombre: admin.user?.persona?.nombre || "-",
        apellido: admin.user?.persona?.apellido || "-",
        acciones: (
            <>
                <Button onClick={() => alert("Editar pendiente")}>Editar</Button>
                <Button onClick={() => handleEliminar(admin.id)}>Eliminar</Button>
            </>
        ),
    }));

    const columns = ["Código", "Email", "Nombre", "Apellido", "Acciones"];

    return (
        <div>
            <h1>Administradores</h1>

            {/* Botón para crear administrador */}
            <Button onClick={() => navigate("/administradores/registrar")} style={{ marginBottom: "20px" }}>
                Registrar Administrador
            </Button>

            {loading && <p>Cargando administradores...</p>}
            {error && <p style={{ color: "red" }}>{error}</p>}

            {!loading && !error && (
                <Table columns={columns} data={data} />
            )}
        </div>
    );
}
