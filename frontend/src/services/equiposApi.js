import axios from 'axios';

const API_BASE_URL = (import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000').replace(/\/$/, '');

const apiClient = axios.create({
  baseURL: `${API_BASE_URL}/api`,
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
  timeout: 65000,
});

export async function fetchEquipos() {
  const { data } = await apiClient.get('/equipos');
  return data;
}

export async function validarEquipos(codigos) {
  const { data } = await apiClient.post('/validar-equipos', { codigos });
  return data;
}
