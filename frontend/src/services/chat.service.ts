import api, { appendFileToFormData } from '@/services/axios';
import { ApiResponse, PaginatedResponse, PaginationParams, PickedFile } from '@/types/api';
import { Conversation, Message, MessageType } from '@/types/models';

export interface SendMessagePayload {
  message_type?: MessageType;
  content?: string;
  attachment?: PickedFile | null;
  attachment_url?: string;
}

export const chatService = {
  async getConversations(params?: PaginationParams): Promise<PaginatedResponse<Conversation>> {
    const res = await api.get<PaginatedResponse<Conversation>>('/conversations', { params });
    return res.data;
  },

  async createOrGetConversation(payload: {
    conversation_type?: 'direct' | 'group';
    participant_id?: number;
    user_ids?: number[];
  }): Promise<Conversation> {
    const res = await api.post<ApiResponse<Conversation>>('/conversations', payload);
    return res.data.data;
  },

  async getConversation(id: number | string): Promise<Conversation> {
    const res = await api.get<ApiResponse<Conversation>>(`/conversations/${id}`);
    return res.data.data;
  },

  async markAsRead(id: number | string): Promise<void> {
    await api.post(`/conversations/${id}/read`);
  },

  async getMessages(
    conversationId: number | string,
    params?: PaginationParams
  ): Promise<PaginatedResponse<Message>> {
    const res = await api.get<PaginatedResponse<Message>>(
      `/conversations/${conversationId}/messages`,
      { params }
    );
    return res.data;
  },

  async sendMessage(conversationId: number | string, payload: SendMessagePayload): Promise<Message> {
    if (payload.attachment) {
      const formData = new FormData();
      if (payload.message_type) formData.append('message_type', payload.message_type);
      if (payload.content) formData.append('content', payload.content);
      appendFileToFormData(formData, 'attachment', payload.attachment);
      const res = await api.post<ApiResponse<Message>>(
        `/conversations/${conversationId}/messages`,
        formData
      );
      return res.data.data;
    }

    const res = await api.post<ApiResponse<Message>>(
      `/conversations/${conversationId}/messages`,
      payload
    );
    return res.data.data;
  },

  async deleteMessage(messageId: number | string): Promise<void> {
    await api.delete(`/messages/${messageId}`);
  },
};
