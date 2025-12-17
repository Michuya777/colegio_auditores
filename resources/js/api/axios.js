import axios from 'axios';

const api = axios.create({
    baseURL: "http://localhost:8000/api", // tu backend Laravel
    withCredentials: true,
    headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
    },
});

/*api.interceptors.request.use((config) => {
    const token = localStorage.getItem("token");

    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }

    return config;
}, (error) => {
    return Promise.reject(error);
});*/

export const getCsrfCookie = () => { return api.get("/sanctum/csrf-cookie");};

export default api;
