import api, { appendFileToFormData, postMultipartUpdate } from '@/services/axios';
import { ApiResponse, PaginatedResponse, PaginationParams, PickedFile } from '@/types/api';
import { LostPetReport, LostPetStatus } from '@/types/models';

export interface LostPetPayload {
  pet_id?: number | null;
  title: string;
  description: string;
  species: string;
  breed?: string | null;
  last_seen_address: string;
  latitude?: number | string | null;
  longitude?: number | string | null;
  lost_date: string;
  contact_phone: string;
  reward?: number | string | null;
  status?: LostPetStatus;
  images?: string[];
  image_files?: PickedFile[];
}

function buildLostPetFormData(payload: Partial<LostPetPayload>): FormData {
  const formData = new FormData();
  if (payload.pet_id !== undefined) {
    formData.append('pet_id', payload.pet_id ? String(payload.pet_id) : '');
  }
  if (payload.title !== undefined) formData.append('title', payload.title);
  if (payload.description !== undefined) formData.append('description', payload.description);
  if (payload.species !== undefined) formData.append('species', payload.species);
  if (payload.breed !== undefined) formData.append('breed', payload.breed ?? '');
  if (payload.last_seen_address !== undefined) {
    formData.append('last_seen_address', payload.last_seen_address);
  }
  if (payload.latitude !== undefined) {
    formData.append('latitude', payload.latitude !== null ? String(payload.latitude) : '');
  }
  if (payload.longitude !== undefined) {
    formData.append('longitude', payload.longitude !== null ? String(payload.longitude) : '');
  }
  if (payload.lost_date !== undefined) formData.append('lost_date', payload.lost_date);
  if (payload.contact_phone !== undefined) formData.append('contact_phone', payload.contact_phone);
  if (payload.reward !== undefined) {
    formData.append('reward', payload.reward !== null ? String(payload.reward) : '');
  }
  if (payload.status !== undefined) formData.append('status', payload.status);

  if (payload.images !== undefined) {
    if (payload.images.length === 0) {
      formData.append('images', '');
    } else {
      payload.images.forEach((url) => formData.append('images[]', url));
    }
  }
  payload.image_files?.forEach((file) => appendFileToFormData(formData, 'image_files[]', file));

  return formData;
}

export const lostPetService = {
  async getLostPets(
    params?: PaginationParams & {
      species?: string;
      status?: string;
      user_id?: number;
      q?: string;
      lat?: number;
      lng?: number;
      radius_km?: number;
    }
  ): Promise<PaginatedResponse<LostPetReport>> {
    const res = await api.get<PaginatedResponse<LostPetReport>>('/lost-pets', { params });
    return res.data;
  },

  async getLostPet(id: number | string): Promise<LostPetReport> {
    const res = await api.get<ApiResponse<LostPetReport>>(`/lost-pets/${id}`);
    return res.data.data;
  },

  async createLostPet(payload: LostPetPayload): Promise<LostPetReport> {
    if (payload.image_files && payload.image_files.length > 0) {
      const formData = buildLostPetFormData(payload);
      const res = await api.post<ApiResponse<LostPetReport>>('/lost-pets', formData);
      return res.data.data;
    }
    const res = await api.post<ApiResponse<LostPetReport>>('/lost-pets', payload);
    return res.data.data;
  },

  async updateLostPet(
    id: number | string,
    payload: Partial<LostPetPayload>
  ): Promise<LostPetReport> {
    if (payload.image_files && payload.image_files.length > 0) {
      const formData = buildLostPetFormData(payload);
      const data = await postMultipartUpdate<ApiResponse<LostPetReport>>(`/lost-pets/${id}`, formData);
      return data.data;
    }
    const clean = { ...payload };
    delete clean.image_files;
    const res = await api.patch<ApiResponse<LostPetReport>>(`/lost-pets/${id}`, clean);
    return res.data.data;
  },

  async updateLostPetStatus(id: number | string, status: LostPetStatus): Promise<LostPetReport> {
    const res = await api.patch<ApiResponse<LostPetReport>>(`/lost-pets/${id}/status`, { status });
    return res.data.data;
  },

  async deleteLostPet(id: number | string): Promise<void> {
    await api.delete(`/lost-pets/${id}`);
  },
};
