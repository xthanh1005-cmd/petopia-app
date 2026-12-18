import { ApiError } from '@/types/api';

export function validateRequired(value: string | undefined | null, fieldLabel: string): string | undefined {
  if (!value || !value.trim()) {
    return `Vui lòng nhập ${fieldLabel.toLowerCase()}.`;
  }
  return undefined;
}

export function validateEmail(value: string | undefined | null): string | undefined {
  if (!value || !value.trim()) {
    return 'Vui lòng nhập email.';
  }
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(value.trim())) {
    return 'Email không đúng định dạng.';
  }
  return undefined;
}

export function validatePhone(value: string | undefined | null, required = false): string | undefined {
  const trimmed = value?.trim() ?? '';
  if (!trimmed) {
    return required ? 'Vui lòng nhập số điện thoại.' : undefined;
  }
  if (trimmed.length < 8 || trimmed.length > 20 || !/^[0-9+\-\s().]+$/.test(trimmed)) {
    return 'Số điện thoại không hợp lệ.';
  }
  return undefined;
}

export function extractApiError(error: unknown): ApiError {
  if (error && typeof error === 'object' && 'status' in error && 'message' in error) {
    return error as ApiError;
  }
  if (error instanceof Error) {
    return { status: 0, message: error.message || 'Đã có lỗi xảy ra.' };
  }
  return { status: 0, message: 'Không thể kết nối tới máy chủ.' };
}

export function getFieldError(
  apiErrors: Record<string, string[]> | undefined,
  field: string,
  localError?: string
): string | undefined {
  if (localError) return localError;
  if (!apiErrors) return undefined;
  const list = apiErrors[field];
  if (Array.isArray(list) && list.length > 0) {
    return list[0];
  }
  return undefined;
}
