import api, { getCsrfCookie } from "./axios";

export const login = async (email, password) => {
    await api.get('/sanctum/csrf-cookie');
    return await api.post('/login', { email, password });
};

export const logout = async () => {
    return await api.post('/logout');
};
