import axios from 'axios';
import { getItem, deleteItem } from './storage';

// IP lokal laptop kamu — HP dan laptop harus di WiFi yang sama
// Cek IP: ipconfig (Windows) atau ifconfig (Mac/Linux)
export const API_URL = 'http://192.168.18.4/bangban_fix/public/api';

const api = axios.create({
  baseURL: API_URL,
  timeout: 10000,
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
});

api.interceptors.request.use(async (config) => {
  const token = await getItem('auth_token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

api.interceptors.response.use(
  (response) => response,
  async (error) => {
    if (error.response?.status === 401) {
      await deleteItem('auth_token');
      await deleteItem('user_data');
    }
    return Promise.reject(error);
  }
);

export default api;
