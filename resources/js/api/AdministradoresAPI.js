import api from './axios';
import axios from './axios';

const ENDPOINT = '/administradores';
const CREAR_ADMIN_ENDPOINT = '/admin/registrar';

export const getAdministradores = async () => {
    return await axios.get(ENDPOINT);
};

export const getAdministrador = async (id) => {
    return await axios.get(`${ENDPOINT}/${id}`);
};

export const crearAdministrador = async (data, token) => {
    return api.post('/admin/registrar',data,{ //);
    //return await axios.post(CREAR_ADMIN_ENDPOINT, data,{
        headers: {
            Authorization: `Bearer ${token}`
        }
    });
};

export const actualizarAdministrador = async (id, data) => {
    return await axios.put(`${ENDPOINT}/${id}`, data);
};

export const eliminarAdministrador = async (id) => {
    return await axios.delete(`${ENDPOINT}/${id}`);
};

