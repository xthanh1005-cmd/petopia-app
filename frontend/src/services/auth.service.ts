import api, { appendFileToFormData, postMultipartUpdate } from '@/services/axios';
import { ApiResponse, PickedFile } from '@/types/api';
import { Gender, Role, User } from '@/types/models';

export interface LoginPayload {
  email: string;
  password: string;
}

export interface RegisterPayload {
  full_name: string;
  email: string;
  phone?: string;
  password: string;
  password_confirmation: string;
  date_of_birth?: string;
  gender?: Gender;
  address?: string;
  role_slug?: 'pet_owner' | 'store_owner';
}

export interface UpdateProfilePayload {
  full_name?: string;
  phone?: string | null;
  date_of_birth?: string | null;
  gender?: Gender;
  address?: string | null;
  avatar?: PickedFile | string | null;
}

export interface ChangePasswordPayload {
  current_password: string;
  password: string;
  password_confirmation: string;
}

export interface AuthSessionData {
  user: User;
  token: string;
}

export const authService = {
  async getRoles(): Promise<Role[]> {
    const res = await api.get<ApiResponse<Role[]>>('/roles');
    return res.data.data;
  },

  async register(payload: RegisterPayload): Promise<AuthSessionData> {
    const res = await api.post<ApiResponse<AuthSessionData>>('/auth/register', payload);
    return res.data.data;
  },

  async login(payload: LoginPayload): Promise<AuthSessionData> {
    const res = await api.post<ApiResponse<AuthSessionData>>('/auth/login', payload);
    return res.data.data;
  },

  async logout(): Promise<void> {
    await api.post('/auth/logout');
  },

  async me(): Promise<User> {
    const res = await api.get<ApiResponse<User>>('/auth/me');
    return res.data.data;
  },

  async updateProfile(payload: UpdateProfilePayload): Promise<User> {
    if (payload.avatar && typeof payload.avatar !== 'string') {
      const formData = new FormData();
      if (payload.full_name !== undefined) formData.append('full_name', payload.full_name);
      if (payload.phone !== undefined) formData.append('phone', payload.phone ?? '');
      if (payload.date_of_birth !== undefined) formData.append('date_of_birth', payload.date_of_birth ?? '');
      if (payload.gender !== undefined) formData.append('gender', payload.gender);
      if (payload.address !== undefined) formData.append('address', payload.address ?? '');
      appendFileToFormData(formData, 'avatar', payload.avatar);
      const data = await postMultipartUpdate<ApiResponse<User>>('/auth/profile', formData);
      return data.data;
    }

    const res = await api.patch<ApiResponse<User>>('/auth/profile', payload);
    return res.data.data;
  },

  async uploadAvatar(file: PickedFile): Promise<{ avatar: string; user: User }> {
    const formData = new FormData();
    appendFileToFormData(formData, 'avatar', file);
    const res = await api.post<ApiResponse<{ avatar: string; user: User }>>('/auth/avatar', formData);
    return res.data.data;
  },

  async changePassword(payload: ChangePasswordPayload): Promise<void> {
    await api.put('/auth/password', payload);
  },
};
