import api, { appendFileToFormData } from '@/services/axios';
import { ApiResponse, PaginatedResponse, PaginationParams, PickedFile } from '@/types/api';
import {
  PetStore,
  PetStoreCategory,
  PetStoreImage,
  PetStoreReview,
  PetStoreService,
  ServiceStatus,
} from '@/types/models';

export interface StorePayload {
  category_id?: number | null;
  name: string;
  description?: string | null;
  phone: string;
  email?: string | null;
  website?: string | null;
  address: string;
  province_code: string;
  district_code: string;
  ward_code: string;
  latitude?: number | string | null;
  longitude?: number | string | null;
  opening_hours?: string | null;
  image_files?: PickedFile[];
}

export interface StoreServicePayload {
  service_name: string;
  description?: string;
  price_from?: number | string;
  price_to?: number | string;
  status?: ServiceStatus;
}

export interface StoreReviewPayload {
  rating: number;
  content?: string;
}

export const storeService = {
  async getCategories(): Promise<PetStoreCategory[]> {
    const res = await api.get<ApiResponse<PetStoreCategory[]>>('/store-categories');
    return res.data.data;
  },

  async getCategory(id: number | string): Promise<PetStoreCategory> {
    const res = await api.get<ApiResponse<PetStoreCategory>>(`/store-categories/${id}`);
    return res.data.data;
  },

  async getStores(
    params?: PaginationParams & {
      category_id?: number;
      province_code?: string;
      district_code?: string;
      ward_code?: string;
      q?: string;
      lat?: number;
      lng?: number;
      radius_km?: number;
      sort?: 'latest' | 'rating';
    }
  ): Promise<PaginatedResponse<PetStore>> {
    const res = await api.get<PaginatedResponse<PetStore>>('/stores', { params });
    return res.data;
  },

  async getStore(id: number | string): Promise<PetStore> {
    const res = await api.get<ApiResponse<PetStore>>(`/stores/${id}`);
    return res.data.data;
  },

  async getMyStores(params?: PaginationParams): Promise<PaginatedResponse<PetStore>> {
    const res = await api.get<PaginatedResponse<PetStore>>('/my-stores', { params });
    return res.data;
  },

  async createStore(payload: StorePayload): Promise<PetStore> {
    if (payload.image_files && payload.image_files.length > 0) {
      const formData = new FormData();
      if (payload.category_id) formData.append('category_id', String(payload.category_id));
      formData.append('name', payload.name);
      if (payload.description) formData.append('description', payload.description);
      formData.append('phone', payload.phone);
      if (payload.email) formData.append('email', payload.email);
      if (payload.website) formData.append('website', payload.website);
      formData.append('address', payload.address);
      formData.append('province_code', payload.province_code);
      formData.append('district_code', payload.district_code);
      formData.append('ward_code', payload.ward_code);
      if (payload.latitude !== undefined && payload.latitude !== null && payload.latitude !== '') {
        formData.append('latitude', String(payload.latitude));
      }
      if (payload.longitude !== undefined && payload.longitude !== null && payload.longitude !== '') {
        formData.append('longitude', String(payload.longitude));
      }
      if (payload.opening_hours) formData.append('opening_hours', payload.opening_hours);
      payload.image_files.forEach((file) => appendFileToFormData(formData, 'image_files[]', file));

      const res = await api.post<ApiResponse<PetStore>>('/stores', formData);
      return res.data.data;
    }

    const res = await api.post<ApiResponse<PetStore>>('/stores', payload);
    return res.data.data;
  },

  async updateStore(id: number | string, payload: Partial<StorePayload>): Promise<PetStore> {
    const clean = { ...payload };
    delete clean.image_files;
    const res = await api.patch<ApiResponse<PetStore>>(`/stores/${id}`, clean);
    return res.data.data;
  },

  async deleteStore(id: number | string): Promise<void> {
    await api.delete(`/stores/${id}`);
  },

  async addStoreImage(
    storeId: number | string,
    payload: { image?: PickedFile; image_url?: string; caption?: string; sort_order?: number }
  ): Promise<PetStoreImage> {
    if (payload.image) {
      const formData = new FormData();
      appendFileToFormData(formData, 'image', payload.image);
      if (payload.caption) formData.append('caption', payload.caption);
      if (payload.sort_order !== undefined) formData.append('sort_order', String(payload.sort_order));
      const res = await api.post<ApiResponse<PetStoreImage>>(`/stores/${storeId}/images`, formData);
      return res.data.data;
    }
    const res = await api.post<ApiResponse<PetStoreImage>>(`/stores/${storeId}/images`, payload);
    return res.data.data;
  },

  async deleteStoreImage(storeId: number | string, imageId: number | string): Promise<void> {
    await api.delete(`/stores/${storeId}/images/${imageId}`);
  },

  async getServices(storeId: number | string): Promise<PetStoreService[]> {
    const res = await api.get<ApiResponse<PetStoreService[]>>(`/stores/${storeId}/services`);
    return res.data.data;
  },

  async createService(storeId: number | string, payload: StoreServicePayload): Promise<PetStoreService> {
    const res = await api.post<ApiResponse<PetStoreService>>(`/stores/${storeId}/services`, payload);
    return res.data.data;
  },

  async updateService(
    serviceId: number | string,
    payload: Partial<StoreServicePayload>
  ): Promise<PetStoreService> {
    const res = await api.patch<ApiResponse<PetStoreService>>(`/store-services/${serviceId}`, payload);
    return res.data.data;
  },

  async deleteService(serviceId: number | string): Promise<void> {
    await api.delete(`/store-services/${serviceId}`);
  },

  async getReviews(
    storeId: number | string,
    params?: PaginationParams
  ): Promise<PaginatedResponse<PetStoreReview>> {
    const res = await api.get<PaginatedResponse<PetStoreReview>>(`/stores/${storeId}/reviews`, { params });
    return res.data;
  },

  async createReview(storeId: number | string, payload: StoreReviewPayload): Promise<PetStoreReview> {
    const res = await api.post<ApiResponse<PetStoreReview>>(`/stores/${storeId}/reviews`, payload);
    return res.data.data;
  },

  async updateReview(
    reviewId: number | string,
    payload: Partial<StoreReviewPayload>
  ): Promise<PetStoreReview> {
    const res = await api.patch<ApiResponse<PetStoreReview>>(`/store-reviews/${reviewId}`, payload);
    return res.data.data;
  },

  async deleteReview(reviewId: number | string): Promise<void> {
    await api.delete(`/store-reviews/${reviewId}`);
  },
};
