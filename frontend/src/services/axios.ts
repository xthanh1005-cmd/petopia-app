import axios, { AxiosError, InternalAxiosRequestConfig } from 'axios';
import * as SecureStore from 'expo-secure-store';
import { Platform } from 'react-native';
import { ApiError, PickedFile } from '@/types/api';

const TOKEN_STORAGE_KEY = 'petopia_auth_token';

export const API_BASE_URL =
  process.env.EXPO_PUBLIC_API_URL ||
  (Platform.OS === 'android' ? 'http://10.0.2.2:8000/api' : 'http://localhost:8000/api');

let inMemoryToken: string | null = null;
let unauthorizedListener: (() => void) | null = null;

export function setUnauthorizedListener(listener: (() => void) | null): void {
  unauthorizedListener = listener;
}

export async function getStoredToken(): Promise<string | null> {
  if (inMemoryToken) {
    return inMemoryToken;
  }
  try {
    if (Platform.OS === 'web') {
      const val = typeof window !== 'undefined' ? window.localStorage.getItem(TOKEN_STORAGE_KEY) : null;
      inMemoryToken = val;
      return val;
    }
    const val = await SecureStore.getItemAsync(TOKEN_STORAGE_KEY);
    inMemoryToken = val;
    return val;
  } catch {
    return null;
  }
}

export async function setStoredToken(token: string): Promise<void> {
  inMemoryToken = token;
  try {
    if (Platform.OS === 'web') {
      if (typeof window !== 'undefined') {
        window.localStorage.setItem(TOKEN_STORAGE_KEY, token);
      }
      return;
    }
    await SecureStore.setItemAsync(TOKEN_STORAGE_KEY, token);
  } catch {
    // Ignore storage write errors on restricted environments
  }
}

export async function clearStoredToken(): Promise<void> {
  inMemoryToken = null;
  try {
    if (Platform.OS === 'web') {
      if (typeof window !== 'undefined') {
        window.localStorage.removeItem(TOKEN_STORAGE_KEY);
      }
      return;
    }
    await SecureStore.deleteItemAsync(TOKEN_STORAGE_KEY);
  } catch {
    // Ignore storage delete errors
  }
}

export const api = axios.create({
  baseURL: API_BASE_URL,
  timeout: 20000,
  headers: {
    Accept: 'application/json',
  },
});

api.interceptors.request.use(
  async (config: InternalAxiosRequestConfig) => {
    const token = await getStoredToken();
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }

    if (typeof FormData !== 'undefined' && config.data instanceof FormData) {
      if (typeof config.headers.delete === 'function') {
        config.headers.delete('Content-Type');
      } else {
        delete (config.headers as Record<string, unknown>)['Content-Type'];
      }
    }

    return config;
  },
  (error) => Promise.reject(error)
);

api.interceptors.response.use(
  (response) => response,
  async (error: AxiosError<{ message?: string; errors?: Record<string, string[]> }>) => {
    const status = error.response?.status ?? 0;
    const responseData = error.response?.data;

    if (status === 401) {
      const hadToken = Boolean(inMemoryToken || (await getStoredToken()));
      if (hadToken) {
        await clearStoredToken();
        unauthorizedListener?.();
      }
    }

    const message =
      responseData?.message ||
      (status === 0
        ? 'Không thể kết nối tới máy chủ. Vui lòng kiểm tra mạng.'
        : 'Đã xảy ra lỗi khi xử lý yêu cầu.');

    const normalized: ApiError = {
      status,
      message,
      errors: responseData?.errors,
    };

    return Promise.reject(normalized);
  }
);

export function appendFileToFormData(
  formData: FormData,
  fieldName: string,
  file: PickedFile
): void {
  if (Platform.OS === 'web' && file.file) {
    formData.append(fieldName, file.file, file.name);
    return;
  }

  formData.append(fieldName, {
    uri: file.uri,
    name: file.name,
    type: file.type || 'image/jpeg',
  } as unknown as Blob);
}

export async function postMultipartUpdate<T>(url: string, formData: FormData): Promise<T> {
  formData.append('_method', 'PATCH');
  const response = await api.post<T>(url, formData);
  return response.data;
}

export default api;
