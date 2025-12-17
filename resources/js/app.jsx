//import './bootstrap';

import React, { useState, useEffect } from 'react';
import ReactDOM from 'react-dom/client';
import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import Administradores from './pages/Administradores/index';
import CrearAdministrador from './pages/Administradores/registrar';
//import Asistentes from './pages/Asistentes';
//import Afiliados from './pages/Afiliados';
//import Aportes from './pages/Aportes';
import Login from './pages/Login';


function App() {

    const [user, setUser] = useState(null);

    // Recuperar sesión si ya hay usuario guardado
    useEffect(() => {
        const savedUser = localStorage.getItem('user');
        if (savedUser) setUser(JSON.parse(savedUser));
    }, []);

    // Función para cerrar sesión
    const handleLogout = () => {
        setUser(null);
        localStorage.removeItem('user');
    };

    return (

        //<div style={{ textAlign: 'center', marginTop: '40px' }}>
        //    <h1>🚀 React está funcionando con Laravel!</h1>
        //    <p>Frontend y Backend integrados correctamente 😎</p>
        //</div>

        <BrowserRouter>
            <div>
                {/* Botón de cerrar sesión si hay usuario */}
                {user && (
                    <button onClick={handleLogout} style={{ marginBottom: "20px" }}>
                        Cerrar sesión
                    </button>
                )}


                <Routes>
                    {/* Ruta principal */}
                    <Route
                        path="/"
                        element={
                            user ? (
                                user.role === 'superadmin' ? (
                                    <Navigate to="/administradores" />
                                ) : (
                                    <h1>Bienvenido al sistema</h1>
                                )
                            ) : (
                                <Login onLogin={setUser} />
                            )
                        }
                    />

                    {/* Ruta de administradores */}
                    <Route
                        path="/administradores"
                        element={
                            user && (user.role === 'superadmin') ? (
                                <Administradores />
                            ) : (
                                <Navigate to="/" />
                            )
                        }
                    />

                    <Route
                        path="/administradores/registrar"
                        element={
                            user && (user.role === 'superadmin') ? (
                                <CrearAdministrador />
                            ) : (
                                <Navigate to="/" />
                            )
                        }
                    />
                </Routes>
            </div>

        </BrowserRouter>



    );
}

// Crear el "root" para React
//const root = ReactDOM.createRoot(document.getElementById('root'));
//root.render(<App />);
ReactDOM.createRoot(document.getElementById('app')).render(<App />);
