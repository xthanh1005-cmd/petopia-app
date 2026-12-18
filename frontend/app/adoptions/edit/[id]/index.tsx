import { router, useLocalSearchParams } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { Alert, View } from 'react-native';
import { AdoptionPostForm } from '@/components/adoptions/AdoptionCard';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { Button } from '@/components/ui/Button';
import { useAuth } from '@/hooks/useAuth';
import { AdoptionPostPayload, adoptionService } from '@/services/adoption.service';
import { petService } from '@/services/pet.service';
import { AdoptionPost, Pet } from '@/types/models';
import { extractApiError } from '@/utils/validation';

export default function EditAdoptionScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [post, setPost] = useState<AdoptionPost | null>(null);
  const [myPets, setMyPets] = useState<Pet[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth(`/adoptions/edit/${id}`);
    }
  }, [id, isAuthenticated, isLoading, requireAuth]);

  const loadData = async () => {
    setLoading(true);
    setError(null);
    try {
      const [postData, petsRes] = await Promise.all([
        adoptionService.getAdoption(id),
        petService.getMyPets({ per_page: 50 }).catch(() => ({ data: [] })),
      ]);
      setPost(postData);
      setMyPets(petsRes.data);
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

  const handleSubmit = async (payload: AdoptionPostPayload) => {
    setApiErrors(undefined);
    try {
      await adoptionService.updateAdoption(id, payload);
      showToast('Cập nhật tin nhận nuôi thành công!');
      router.replace(`/adoptions/${id}`);
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    }
  };

  const handleClosePost = () => {
    Alert.alert('Đóng tin nhận nuôi', 'Bạn muốn đóng tin này và ngừng nhận yêu cầu?', [
      { text: 'Hủy', style: 'cancel' },
      {
        text: 'Đóng tin',
        style: 'destructive',
        onPress: async () => {
          try {
            await adoptionService.updateAdoptionStatus(id, 'closed');
            showToast('Đã đóng tin nhận nuôi.');
            router.replace(`/adoptions/${id}`);
          } catch (err) {
            showToast(extractApiError(err).message, 'error');
          }
        },
      },
    ]);
  };

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Chỉnh sửa tin nhận nuôi" className="px-0" />
      {loading ? (
        <Loading />
      ) : error || !post ? (
        <ErrorView message={error || 'Không tìm thấy tin nhận nuôi.'} onRetry={loadData} />
      ) : (
        <>
          <AdoptionPostForm
            initialValues={post}
            myPets={myPets}
            isEdit
            submitLabel="Lưu thay đổi"
            onSubmit={handleSubmit}
            onCancel={() => router.back()}
            apiErrors={apiErrors}
          />
          {post.status !== 'closed' && (
            <View className="mb-6">
              <Button title="Đóng tin nhận nuôi" variant="danger" onPress={handleClosePost} />
            </View>
          )}
        </>
      )}
    </Screen>
  );
}
