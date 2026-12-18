import api from '@/services/axios';
import { ApiResponse, PaginatedResponse, PaginationParams } from '@/types/api';
import { AppNotification } from '@/types/models';

export const notificationService = {
  async getNotifications(
    params?: PaginationParams & { unread?: boolean }
  ): Promise<PaginatedResponse<AppNotification>> {
    const res = await api.get<PaginatedResponse<AppNotification>>('/notifications', { params });
    return res.data;
  },

  async getUnreadCount(): Promise<number> {
    const res = await api.get<ApiResponse<{ unread_count: number }>>('/notifications/unread-count');
    return res.data.data.unread_count;
  },

  async markAsRead(id: number | string): Promise<AppNotification> {
    const res = await api.patch<ApiResponse<AppNotification>>(`/notifications/${id}/read`);
    return res.data.data;
  },

  async markAllAsRead(): Promise<void> {
    await api.post('/notifications/read-all');
  },

  async deleteNotification(id: number | string): Promise<void> {
    await api.delete(`/notifications/${id}`);
  },
};
