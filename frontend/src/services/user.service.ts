import api from '@/services/axios';
import { ApiResponse, PaginatedResponse, PaginationParams } from '@/types/api';
import { Pet, Post, ReportTargetType, User, ViolationReport } from '@/types/models';

export interface CreateReportPayload {
  target_type: ReportTargetType;
  target_id: number;
  reason: string;
  description?: string;
}

export const userService = {
  async getUsers(params?: PaginationParams & { q?: string; role?: string }): Promise<PaginatedResponse<User>> {
    const res = await api.get<PaginatedResponse<User>>('/users', { params });
    return res.data;
  },

  async getUser(id: number | string): Promise<User> {
    const res = await api.get<ApiResponse<User>>(`/users/${id}`);
    return res.data.data;
  },

  async toggleFollow(id: number | string): Promise<{ following: boolean; followers_count: number }> {
    const res = await api.post<ApiResponse<{ following: boolean; followers_count: number }>>(
      `/users/${id}/follow`
    );
    return res.data.data;
  },

  async getFollowers(id: number | string, params?: PaginationParams): Promise<PaginatedResponse<User>> {
    const res = await api.get<PaginatedResponse<User>>(`/users/${id}/followers`, { params });
    return res.data;
  },

  async getFollowing(id: number | string, params?: PaginationParams): Promise<PaginatedResponse<User>> {
    const res = await api.get<PaginatedResponse<User>>(`/users/${id}/following`, { params });
    return res.data;
  },

  async getUserPets(id: number | string, params?: PaginationParams): Promise<PaginatedResponse<Pet>> {
    const res = await api.get<PaginatedResponse<Pet>>(`/users/${id}/pets`, { params });
    return res.data;
  },

  async getUserPosts(id: number | string, params?: PaginationParams): Promise<PaginatedResponse<Post>> {
    const res = await api.get<PaginatedResponse<Post>>(`/users/${id}/posts`, { params });
    return res.data;
  },

  async getMyReports(params?: PaginationParams): Promise<PaginatedResponse<ViolationReport>> {
    const res = await api.get<PaginatedResponse<ViolationReport>>('/reports/my', { params });
    return res.data;
  },

  async createReport(payload: CreateReportPayload): Promise<ViolationReport> {
    const res = await api.post<ApiResponse<ViolationReport>>('/reports', payload);
    return res.data.data;
  },
};
