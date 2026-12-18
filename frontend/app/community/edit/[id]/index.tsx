import { router, useLocalSearchParams } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { PostComposer } from '@/components/community/PostComposer';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { useAuth } from '@/hooks/useAuth';
import { PostPayload, postService } from '@/services/post.service';
import { Post, PostCategory } from '@/types/models';
import { extractApiError } from '@/utils/validation';

export default function EditPostScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [post, setPost] = useState<Post | null>(null);
  const [categories, setCategories] = useState<PostCategory[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth(`/community/edit/${id}`);
    }
  }, [id, isAuthenticated, isLoading, requireAuth]);

  const loadData = async () => {
    setLoading(true);
    setError(null);
    try {
      const [postData, catData] = await Promise.all([
        postService.getPost(id),
        postService.getCategories().catch(() => []),
      ]);
      setPost(postData);
      setCategories(catData);
    } catch (err) {
      setError(extractApiError(err).message);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    if (id) void loadData();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [id]);

  const handleSubmit = async (payload: PostPayload) => {
    setApiErrors(undefined);
    try {
      await postService.updatePost(id, payload);
      showToast('Cập nhật bài viết thành công!');
      router.replace(`/community/${id}`);
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    }
  };

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Chỉnh sửa bài viết" className="px-0" />
      {loading ? (
        <Loading />
      ) : error || !post ? (
        <ErrorView message={error || 'Không tìm thấy bài viết.'} onRetry={loadData} />
      ) : (
        <PostComposer
          initialValues={post}
          categories={categories}
          onSubmit={handleSubmit}
          onCancel={() => router.back()}
          submitLabel="Lưu thay đổi"
          apiErrors={apiErrors}
        />
      )}
    </Screen>
  );
}
