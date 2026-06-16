import React, { createContext, useContext, useEffect, useState } from 'react';
import api from './api';
import { getItem, setItem, deleteItem } from './storage';

type User = {
  id: number;
  name: string;
  email: string;
  phone: string;
  role: 'user' | 'mitra' | 'admin';
  foto_profil: string | null;
  mitra?: any;
};

type AuthContextType = {
  user: User | null;
  token: string | null;
  isLoading: boolean;
  login: (email: string, password: string) => Promise<void>;
  register: (data: RegisterData) => Promise<void>;
  logout: () => Promise<void>;
  refreshUser: () => Promise<void>;
};

type RegisterData = {
  name: string;
  email: string;
  phone: string;
  password: string;
  password_confirmation: string;
};

const AuthContext = createContext<AuthContextType>({} as AuthContextType);

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [user, setUser] = useState<User | null>(null);
  const [token, setToken] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);

  useEffect(() => {
    loadStoredAuth();
  }, []);

  async function loadStoredAuth() {
    try {
      const storedToken = await getItem('auth_token');
      const storedUser = await getItem('user_data');

      if (storedToken && storedUser) {
        setToken(storedToken);
        setUser(JSON.parse(storedUser));

        // Verify token is still valid
        try {
          const res = await api.get('/me');
          setUser(res.data);
          await setItem('user_data', JSON.stringify(res.data));
        } catch {
          // Token invalid, clear
          await deleteItem('auth_token');
          await deleteItem('user_data');
          setToken(null);
          setUser(null);
        }
      }
    } catch (e) {
      console.error('Error loading auth:', e);
    } finally {
      setIsLoading(false);
    }
  }

  async function login(email: string, password: string) {
    const res = await api.post('/login', { email, password });
    const { user: userData, token: newToken } = res.data;

    await setItem('auth_token', newToken);
    await setItem('user_data', JSON.stringify(userData));

    setToken(newToken);
    setUser(userData);
  }

  async function register(data: RegisterData) {
    const res = await api.post('/register', data);
    const { user: userData, token: newToken } = res.data;

    await setItem('auth_token', newToken);
    await setItem('user_data', JSON.stringify(userData));

    setToken(newToken);
    setUser(userData);
  }

  async function logout() {
    try {
      await api.post('/logout');
    } catch {}

    await deleteItem('auth_token');
    await deleteItem('user_data');
    setToken(null);
    setUser(null);
  }

  async function refreshUser() {
    const res = await api.get('/me');
    setUser(res.data);
    await setItem('user_data', JSON.stringify(res.data));
  }

  return (
    <AuthContext.Provider value={{ user, token, isLoading, login, register, logout, refreshUser }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  return useContext(AuthContext);
}
