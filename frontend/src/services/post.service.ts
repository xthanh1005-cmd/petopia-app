import api, { appendFileToFormData, postMultipartUpdate } from '@/services/axios';
import { ApiResponse, PaginatedResponse, PaginationParams, PickedFile } from '@/types/api';
import { Comment, Post, PostCategory, PostVisibility, User } from '@/types/models';

export interface PostPayload {
  category_id?: number | null;
  content: string;
  visibility?: PostVisibility;
  images?: string[];
  image_files?: PickedFile[];
  remove_image_ids?: number[];
}

export const postService = {
  async getCategories(): Promise<PostCategory[]> {
    const res = await api.get<ApiResponse<PostCategory[]>>('/post-categories');
    return res.data.data;
  },

  async getCategory(id: number | string): Promise<PostCategory> {
    const res = await api.get<ApiResponse<PostCategory>>(`/post-categories/${id}`);
    return res.data.data;
  },

  async getPosts(
    params?: PaginationParams & {
      feed?: 'all' | 'following';
      category_id?: number;
      user_id?: number;
      q?: string;
    }
  ): Promise<PaginatedResponse<Post>> {
    const res = await api.get<PaginatedResponse<Post>>('/posts', { params });
    return res.data;
  },

  async getPost(id: number | string): Promise<Post> {
    const res = await api.get<ApiResponse<Post>>(`/posts/${id}`);
    return res.data.data;
  },

  async createPost(payload: PostPayload): Promise<Post> {
    if (payload.image_files && payload.image_files.length > 0) {
      const formData = new FormData();
      formData.append('content', payload.content);
      if (payload.category_id) formData.append('category_id', String(payload.category_id));
      if (payload.visibility) formData.append('visibility', payload.visibility);
      payload.images?.forEach((url) => formData.append('images[]', url));
      payload.image_files.forEach((file) => appendFileToFormData(formData, 'image_files[]', file));
      const res = await api.post<ApiResponse<Post>>('/posts', formData);
      return res.data.data;
    }

    const res = await api.post<ApiResponse<Post>>('/posts', payload);
    return res.data.data;
  },

  async updatePost(id: number | string, payload: Partial<PostPayload>): Promise<Post> {
    if (payload.image_files && payload.image_files.length > 0) {
      const formData = new FormData();
      if (payload.content !== undefined) formData.append('content', payload.content);
      if (payload.category_id) formData.append('category_id', String(payload.category_id));
      if (payload.visibility) formData.append('visibility', payload.visibility);
      payload.remove_image_ids?.forEach((imgId) =>
        formData.append('remove_image_ids[]', String(imgId))
      );
      payload.images?.forEach((url) => formData.append('images[]', url));
      payload.image_files.forEach((file) => appendFileToFormData(formData, 'image_files[]', file));
      const data = await postMultipartUpdate<ApiResponse<Post>>(`/posts/${id}`, formData);
      return data.data;
    }

    const clean = { ...payload };
    delete clean.image_files;
    const res = await api.patch<ApiResponse<Post>>(`/posts/${id}`, clean);
    return res.data.data;
  },

  async deletePost(id: number | string): Promise<void> {
    await api.delete(`/posts/${id}`);
  },

  async toggleLike(id: number | string): Promise<{ liked: boolean; likes_count: number }> {
    const res = await api.post<ApiResponse<{ liked: boolean; likes_count: number }>>(
      `/posts/${id}/like`
    );
    return res.data.data;
  },

  async getLikes(id: number | string, params?: PaginationParams): Promise<PaginatedResponse<User>> {
    const res = await api.get<PaginatedResponse<User>>(`/posts/${id}/likes`, { params });
    return res.data;
  },

  async getComments(id: number | string, params?: PaginationParams): Promise<PaginatedResponse<Comment>> {
    const res = await api.get<PaginatedResponse<Comment>>(`/posts/${id}/comments`, { params });
    return res.data;
  },

  async createComment(
    postId: number | string,
    payload: { content: string; parent_id?: number | null }
  ): Promise<Comment> {
    const res = await api.post<ApiResponse<Comment>>(`/posts/${postId}/comments`, payload);
    return res.data.data;
  },

  async updateComment(commentId: number | string, content: string): Promise<Comment> {
    const res = await api.patch<ApiResponse<Comment>>(`/comments/${commentId}`, { content });
    return res.data.data;
  },

  async deleteComment(commentId: number | string): Promise<void> {
    await api.delete(`/comments/${commentId}`);
  },
};
