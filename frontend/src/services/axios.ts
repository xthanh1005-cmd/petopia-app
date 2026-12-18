import axios, { AxiosError, InternalAxiosRequestConfig } from 'axios';
import Constants from 'expo-constants';
import * as SecureStore from 'expo-secure-store';
import { NativeModules, Platform } from 'react-native';
import { ApiError, PickedFile } from '@/types/api';

const TOKEN_STORAGE_KEY = 'petopia_auth_token';

function extractHost(raw?: string | null): string | null {
  if (!raw) return null;
  const cleaned = raw
    .trim()
    .replace(/^[a-zA-Z][a-zA-Z0-9+.-]*:\/\//, '')
    .replace(/[/?#].*$/, '')
    .replace(/:\d+$/, '');
  return cleaned || null;
}

function isLocalWebHost(hostname?: string | null): boolean {
  if (!hostname) return true;
  const normalized = hostname.toLowerCase();
  return normalized === 'localhost' || normalized === '127.0.0.1' || normalized === '[::1]';
}

function resolveApiBaseUrl(): string {
  const envUrl = process.env.EXPO_PUBLIC_API_URL?.trim().replace(/\/+$/, '');

  if (Platform.OS === 'web') {
    const hostname = typeof window !== 'undefined' ? window.location?.hostname : undefined;
    if (envUrl && (!/ngrok/i.test(envUrl) || !isLocalWebHost(hostname))) {
      return envUrl;
    }
    if (hostname) {
      const protocol = window.location.protocol === 'https:' ? 'https:' : 'http:';
      return `${protocol}//${hostname}:8000/api`;
    }
    return 'http://localhost:8000/api';
  }

  if (envUrl) {
    return envUrl;
  }

  const manifestExtra = (
    Constants.manifest2 as {
      extra?: {
        expoGo?: { debuggerHost?: string };
        expoClient?: { hostUri?: string };
      };
    } | null
  )?.extra;

  const sourceCodeUrl = (
    NativeModules as { SourceCode?: { scriptURL?: string } }
  )?.SourceCode?.scriptURL;

  const candidates = [
    Constants.expoConfig?.hostUri,
    manifestExtra?.expoGo?.debuggerHost,
    manifestExtra?.expoClient?.hostUri,
    Constants.linkingUri,
    sourceCodeUrl,
  ];

  for (const candidate of candidates) {
    const host = extractHost(candidate);
    if (host && host !== 'localhost' && host !== '127.0.0.1') {
      return `http://${host}:8000/api`;
    }
  }

  return Platform.OS === 'android' ? 'http://10.0.2.2:8000/api' : 'http://localhost:8000/api';
}

export const API_BASE_URL = resolveApiBaseUrl();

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
    ...(API_BASE_URL.includes('ngrok') ? { 'ngrok-skip-browser-warning': 'true' } : {}),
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
        ? __DEV__
          ? `Không thể kết nối tới máy chủ (${API_BASE_URL}). Vui lòng kiểm tra mạng.`
          : 'Không thể kết nối tới máy chủ. Vui lòng kiểm tra mạng.'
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
  if (Platform.OS === 'web') {
    if (file.file) {
      formData.append(fieldName, file.file, file.name);
      return;
    }
    if (file.uri.startsWith('data:') && typeof atob === 'function') {
      const [header, base64Data] = file.uri.split(',');
      const mimeMatch = header.match(/data:([^;]+)/);
      const mime = mimeMatch?.[1] || file.type || 'image/jpeg';
      const byteStr = atob(base64Data || '');
      const bytes = new Uint8Array(byteStr.length);
      for (let i = 0; i < byteStr.length; i += 1) {
        bytes[i] = byteStr.charCodeAt(i);
      }
      const blob = new Blob([bytes], { type: mime });
      formData.append(fieldName, blob, file.name);
      return;
    }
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
