import api, { appendFileToFormData } from '@/services/axios';
import { ApiResponse, PickedFile } from '@/types/api';
import { UploadResult } from '@/types/models';

export type UploadFolder =
  | 'avatars'
  | 'pets'
  | 'health'
  | 'posts'
  | 'lost_pets'
  | 'adoptions'
  | 'messages'
  | 'stores'
  | 'general';

export const uploadService = {
  async uploadFile(file: PickedFile, folder: UploadFolder = 'general'): Promise<UploadResult> {
    const formData = new FormData();
    appendFileToFormData(formData, 'file', file);
    formData.append('folder', folder);

    const res = await api.post<ApiResponse<UploadResult>>('/uploads', formData);
    return res.data.data;
  },
};
