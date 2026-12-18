import api, { appendFileToFormData, postMultipartUpdate } from '@/services/axios';
import { ApiResponse, PaginatedResponse, PaginationParams, PickedFile } from '@/types/api';
import { Pet, PetGender, PetImage, PetStatus } from '@/types/models';

export interface PetPayload {
  name: string;
  species: string;
  breed?: string | null;
  gender?: PetGender;
  date_of_birth?: string | null;
  weight?: number | string | null;
  height?: number | string | null;
  color?: string | null;
  description?: string | null;
  status?: PetStatus;
  avatar?: string | PickedFile | null;
  image_files?: PickedFile[];
}

function buildPetFormData(payload: Partial<PetPayload>): FormData {
  const formData = new FormData();
  if (payload.name !== undefined) formData.append('name', payload.name);
  if (payload.species !== undefined) formData.append('species', payload.species);
  if (payload.breed !== undefined) formData.append('breed', payload.breed ?? '');
  if (payload.gender !== undefined) formData.append('gender', payload.gender);
  if (payload.date_of_birth !== undefined) formData.append('date_of_birth', payload.date_of_birth ?? '');
  if (payload.weight !== undefined) {
    formData.append('weight', payload.weight !== null ? String(payload.weight) : '');
  }
  if (payload.height !== undefined) {
    formData.append('height', payload.height !== null ? String(payload.height) : '');
  }
  if (payload.color !== undefined) formData.append('color', payload.color ?? '');
  if (payload.description !== undefined) formData.append('description', payload.description ?? '');
  if (payload.status !== undefined) formData.append('status', payload.status);

  if (payload.avatar && typeof payload.avatar !== 'string') {
    appendFileToFormData(formData, 'avatar', payload.avatar);
  } else if (typeof payload.avatar === 'string' && payload.avatar) {
    formData.append('avatar', payload.avatar);
  }

  payload.image_files?.forEach((file) => {
    appendFileToFormData(formData, 'image_files[]', file);
  });

  return formData;
}

export const petService = {
  async getPublicPets(
    params?: PaginationParams & {
      species?: string;
      status?: string;
      q?: string;
      user_id?: number;
      sort?: 'latest';
    }
  ): Promise<PaginatedResponse<Pet>> {
    const res = await api.get<PaginatedResponse<Pet>>('/pets/public', { params });
    return res.data;
  },

  async getMyPets(
    params?: PaginationParams & { species?: string; status?: string; q?: string }
  ): Promise<PaginatedResponse<Pet>> {
    const res = await api.get<PaginatedResponse<Pet>>('/pets', { params });
    return res.data;
  },

  async createPet(payload: PetPayload): Promise<Pet> {
    const hasFiles =
      (payload.avatar && typeof payload.avatar !== 'string') ||
      Boolean(payload.image_files && payload.image_files.length > 0);

    if (hasFiles) {
      const formData = buildPetFormData(payload);
      const res = await api.post<ApiResponse<Pet>>('/pets', formData);
      return res.data.data;
    }

    const res = await api.post<ApiResponse<Pet>>('/pets', payload);
    return res.data.data;
  },

  async getPet(id: number | string): Promise<Pet> {
    const res = await api.get<ApiResponse<Pet>>(`/pets/${id}`);
    return res.data.data;
  },

  async updatePet(id: number | string, payload: Partial<PetPayload>): Promise<Pet> {
    const hasFile = payload.avatar && typeof payload.avatar !== 'string';
    if (hasFile) {
      const formData = buildPetFormData(payload);
      const data = await postMultipartUpdate<ApiResponse<Pet>>(`/pets/${id}`, formData);
      return data.data;
    }

    const cleanPayload = { ...payload };
    delete cleanPayload.image_files;
    const res = await api.patch<ApiResponse<Pet>>(`/pets/${id}`, cleanPayload);
    return res.data.data;
  },

  async deletePet(id: number | string): Promise<void> {
    await api.delete(`/pets/${id}`);
  },

  async getPetImages(id: number | string): Promise<PetImage[]> {
    const res = await api.get<ApiResponse<PetImage[]>>(`/pets/${id}/images`);
    return res.data.data;
  },

  async addPetImage(
    id: number | string,
    payload: { image?: PickedFile; image_url?: string; caption?: string; sort_order?: number }
  ): Promise<PetImage> {
    if (payload.image) {
      const formData = new FormData();
      appendFileToFormData(formData, 'image', payload.image);
      if (payload.caption) formData.append('caption', payload.caption);
      if (payload.sort_order !== undefined) formData.append('sort_order', String(payload.sort_order));
      const res = await api.post<ApiResponse<PetImage>>(`/pets/${id}/images`, formData);
      return res.data.data;
    }
    const res = await api.post<ApiResponse<PetImage>>(`/pets/${id}/images`, payload);
    return res.data.data;
  },

  async deletePetImage(petId: number | string, imageId: number | string): Promise<void> {
    await api.delete(`/pets/${petId}/images/${imageId}`);
  },
};
