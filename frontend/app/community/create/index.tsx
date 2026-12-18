import { router } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { PostComposer } from '@/components/community/PostComposer';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { useAuth } from '@/hooks/useAuth';
import { postService, PostPayload } from '@/services/post.service';
import { PostCategory } from '@/types/models';
import { extractApiError } from '@/utils/validation';

export default function CreatePostScreen() {
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();
  const [categories, setCategories] = useState<PostCategory[]>([]);
  const [loadingCats, setLoadingCats] = useState(true);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth('/community/create');
    }
  }, [isAuthenticated, isLoading, requireAuth]);

  useEffect(() => {
    postService
      .getCategories()
      .then(setCategories)
      .catch(() => {})
      .finally(() => setLoadingCats(false));
  }, []);

  const handleSubmit = async (payload: PostPayload) => {
    setApiErrors(undefined);
    try {
      const created = await postService.createPost(payload);
      showToast('Đã đăng bài viết thành công!');
      router.replace(`/community/${created.id}`);
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    }
  };

  if (loadingCats) {
    return (
      <Screen>
        <Header title="Tạo bài viết" />
        <Loading />
      </Screen>
    );
  }

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Tạo bài viết" className="px-0" />
      <PostComposer
        categories={categories}
        onSubmit={handleSubmit}
        onCancel={() => router.back()}
        apiErrors={apiErrors}
      />
    </Screen>
  );
}
