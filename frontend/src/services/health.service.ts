import api, { appendFileToFormData, postMultipartUpdate } from '@/services/axios';
import { ApiResponse, PaginatedResponse, PaginationParams, PickedFile } from '@/types/api';
import {
  HealthReminder,
  PetHealthRecord,
  ReminderRepeatType,
  ReminderStatus,
} from '@/types/models';

export interface HealthRecordPayload {
  record_type: string;
  title: string;
  description?: string | null;
  clinic_name?: string | null;
  record_date: string;
  next_due_date?: string | null;
  attachment?: PickedFile | null;
  attachment_url?: string | null;
}

export interface HealthReminderPayload {
  pet_id: number;
  title: string;
  reminder_type: string;
  reminder_date: string;
  repeat_type?: ReminderRepeatType;
  note?: string | null;
  status?: ReminderStatus;
}

function buildHealthRecordFormData(payload: Partial<HealthRecordPayload>): FormData {
  const formData = new FormData();
  if (payload.record_type !== undefined) formData.append('record_type', payload.record_type);
  if (payload.title !== undefined) formData.append('title', payload.title);
  if (payload.description !== undefined) formData.append('description', payload.description ?? '');
  if (payload.clinic_name !== undefined) formData.append('clinic_name', payload.clinic_name ?? '');
  if (payload.record_date !== undefined) formData.append('record_date', payload.record_date);
  if (payload.next_due_date !== undefined) formData.append('next_due_date', payload.next_due_date ?? '');
  if (payload.attachment_url) formData.append('attachment_url', payload.attachment_url);
  if (payload.attachment) appendFileToFormData(formData, 'attachment', payload.attachment);
  return formData;
}

export const healthService = {
  async getRecords(
    petId: number | string,
    params?: PaginationParams & { record_type?: string }
  ): Promise<PaginatedResponse<PetHealthRecord>> {
    const res = await api.get<PaginatedResponse<PetHealthRecord>>(`/pets/${petId}/health-records`, {
      params,
    });
    return res.data;
  },

  async createRecord(petId: number | string, payload: HealthRecordPayload): Promise<PetHealthRecord> {
    if (payload.attachment) {
      const formData = buildHealthRecordFormData(payload);
      const res = await api.post<ApiResponse<PetHealthRecord>>(
        `/pets/${petId}/health-records`,
        formData
      );
      return res.data.data;
    }
    const clean = { ...payload };
    delete clean.attachment;
    const res = await api.post<ApiResponse<PetHealthRecord>>(`/pets/${petId}/health-records`, clean);
    return res.data.data;
  },

  async getRecord(recordId: number | string): Promise<PetHealthRecord> {
    const res = await api.get<ApiResponse<PetHealthRecord>>(`/health-records/${recordId}`);
    return res.data.data;
  },

  async updateRecord(
    recordId: number | string,
    payload: Partial<HealthRecordPayload>
  ): Promise<PetHealthRecord> {
    if (payload.attachment) {
      const formData = buildHealthRecordFormData(payload);
      const data = await postMultipartUpdate<ApiResponse<PetHealthRecord>>(
        `/health-records/${recordId}`,
        formData
      );
      return data.data;
    }
    const clean = { ...payload };
    delete clean.attachment;
    const res = await api.patch<ApiResponse<PetHealthRecord>>(`/health-records/${recordId}`, clean);
    return res.data.data;
  },

  async deleteRecord(recordId: number | string): Promise<void> {
    await api.delete(`/health-records/${recordId}`);
  },

  async getReminders(
    params?: PaginationParams & {
      pet_id?: number;
      status?: string;
      reminder_type?: string;
      upcoming?: boolean;
    }
  ): Promise<PaginatedResponse<HealthReminder>> {
    const res = await api.get<PaginatedResponse<HealthReminder>>('/health-reminders', { params });
    return res.data;
  },

  async createReminder(payload: HealthReminderPayload): Promise<HealthReminder> {
    const res = await api.post<ApiResponse<HealthReminder>>('/health-reminders', payload);
    return res.data.data;
  },

  async getReminder(reminderId: number | string): Promise<HealthReminder> {
    const res = await api.get<ApiResponse<HealthReminder>>(`/health-reminders/${reminderId}`);
    return res.data.data;
  },

  async updateReminder(
    reminderId: number | string,
    payload: Partial<HealthReminderPayload>
  ): Promise<HealthReminder> {
    const res = await api.patch<ApiResponse<HealthReminder>>(
      `/health-reminders/${reminderId}`,
      payload
    );
    return res.data.data;
  },

  async updateReminderStatus(
    reminderId: number | string,
    status: ReminderStatus
  ): Promise<HealthReminder> {
    const res = await api.patch<ApiResponse<HealthReminder>>(
      `/health-reminders/${reminderId}/status`,
      { status }
    );
    return res.data.data;
  },

  async deleteReminder(reminderId: number | string): Promise<void> {
    await api.delete(`/health-reminders/${reminderId}`);
  },
};
