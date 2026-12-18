import api, { appendFileToFormData, postMultipartUpdate } from '@/services/axios';
import { ApiResponse, PaginatedResponse, PaginationParams, PickedFile } from '@/types/api';
import {
  AdoptionPost,
  AdoptionRequest,
  AdoptionRequestStatus,
  AdoptionStatus,
  PetGender,
} from '@/types/models';

export interface AdoptionPostPayload {
  pet_id?: number | null;
  title: string;
  description: string;
  species: string;
  breed?: string | null;
  age_description?: string | null;
  gender?: PetGender;
  health_status?: string | null;
  adoption_conditions?: string | null;
  contact_phone: string;
  status?: AdoptionStatus;
  images?: string[];
  image_files?: PickedFile[];
}

export interface AdoptionRequestPayload {
  message: string;
  living_conditions?: string;
  experience?: string;
  contact_phone: string;
  living_images?: string[];
  living_image_files?: PickedFile[];
}

function buildAdoptionFormData(payload: Partial<AdoptionPostPayload>): FormData {
  const formData = new FormData();
  if (payload.pet_id !== undefined) {
    formData.append('pet_id', payload.pet_id ? String(payload.pet_id) : '');
  }
  if (payload.title !== undefined) formData.append('title', payload.title);
  if (payload.description !== undefined) formData.append('description', payload.description);
  if (payload.species !== undefined) formData.append('species', payload.species);
  if (payload.breed !== undefined) formData.append('breed', payload.breed ?? '');
  if (payload.age_description !== undefined) {
    formData.append('age_description', payload.age_description ?? '');
  }
  if (payload.gender !== undefined) formData.append('gender', payload.gender);
  if (payload.health_status !== undefined) formData.append('health_status', payload.health_status ?? '');
  if (payload.adoption_conditions !== undefined) {
    formData.append('adoption_conditions', payload.adoption_conditions ?? '');
  }
  if (payload.contact_phone !== undefined) formData.append('contact_phone', payload.contact_phone);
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

export const adoptionService = {
  async getAdoptions(
    params?: PaginationParams & {
      species?: string;
      gender?: string;
      status?: string;
      user_id?: number;
      q?: string;
    }
  ): Promise<PaginatedResponse<AdoptionPost>> {
    const res = await api.get<PaginatedResponse<AdoptionPost>>('/adoptions', { params });
    return res.data;
  },

  async getAdoption(id: number | string): Promise<AdoptionPost> {
    const res = await api.get<ApiResponse<AdoptionPost>>(`/adoptions/${id}`);
    return res.data.data;
  },

  async createAdoption(payload: AdoptionPostPayload): Promise<AdoptionPost> {
    if (payload.image_files && payload.image_files.length > 0) {
      const formData = buildAdoptionFormData(payload);
      const res = await api.post<ApiResponse<AdoptionPost>>('/adoptions', formData);
      return res.data.data;
    }
    const res = await api.post<ApiResponse<AdoptionPost>>('/adoptions', payload);
    return res.data.data;
  },

  async updateAdoption(id: number | string, payload: Partial<AdoptionPostPayload>): Promise<AdoptionPost> {
    if (payload.image_files && payload.image_files.length > 0) {
      const formData = buildAdoptionFormData(payload);
      const data = await postMultipartUpdate<ApiResponse<AdoptionPost>>(`/adoptions/${id}`, formData);
      return data.data;
    }
    const clean = { ...payload };
    delete clean.image_files;
    const res = await api.patch<ApiResponse<AdoptionPost>>(`/adoptions/${id}`, clean);
    return res.data.data;
  },

  async updateAdoptionStatus(id: number | string, status: AdoptionStatus): Promise<AdoptionPost> {
    const res = await api.patch<ApiResponse<AdoptionPost>>(`/adoptions/${id}/status`, { status });
    return res.data.data;
  },

  async deleteAdoption(id: number | string): Promise<void> {
    await api.delete(`/adoptions/${id}`);
  },

  async getMyAdoptionRequests(params?: PaginationParams): Promise<PaginatedResponse<AdoptionRequest>> {
    const res = await api.get<PaginatedResponse<AdoptionRequest>>('/my-adoption-requests', { params });
    return res.data;
  },

  async getAdoptionRequests(
    adoptionPostId: number | string,
    params?: PaginationParams
  ): Promise<PaginatedResponse<AdoptionRequest>> {
    const res = await api.get<PaginatedResponse<AdoptionRequest>>(
      `/adoptions/${adoptionPostId}/requests`,
      { params }
    );
    return res.data;
  },

  async createAdoptionRequest(
    adoptionPostId: number | string,
    payload: AdoptionRequestPayload
  ): Promise<AdoptionRequest> {
    if (payload.living_image_files && payload.living_image_files.length > 0) {
      const formData = new FormData();
      formData.append('message', payload.message);
      formData.append('contact_phone', payload.contact_phone);
      if (payload.living_conditions) formData.append('living_conditions', payload.living_conditions);
      if (payload.experience) formData.append('experience', payload.experience);
      payload.living_images?.forEach((url) => formData.append('living_images[]', url));
      payload.living_image_files.forEach((file) =>
        appendFileToFormData(formData, 'living_image_files[]', file)
      );
      const res = await api.post<ApiResponse<AdoptionRequest>>(
        `/adoptions/${adoptionPostId}/requests`,
        formData
      );
      return res.data.data;
    }

    const res = await api.post<ApiResponse<AdoptionRequest>>(
      `/adoptions/${adoptionPostId}/requests`,
      payload
    );
    return res.data.data;
  },

  async updateAdoptionRequestStatus(
    requestId: number | string,
    status: Exclude<AdoptionRequestStatus, 'pending'>,
    adminNote?: string
  ): Promise<AdoptionRequest> {
    const res = await api.patch<ApiResponse<AdoptionRequest>>(
      `/adoption-requests/${requestId}/status`,
      { status, admin_note: adminNote }
    );
    return res.data.data;
  },
};
