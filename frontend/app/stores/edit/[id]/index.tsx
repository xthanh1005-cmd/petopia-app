import { router, useLocalSearchParams } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { StoreForm } from '@/components/stores/StoreCard';
import { useAuth } from '@/hooks/useAuth';
import { StorePayload, storeService } from '@/services/store.service';
import { PetStore, PetStoreCategory } from '@/types/models';
import { extractApiError } from '@/utils/validation';

export default function EditStoreScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [store, setStore] = useState<PetStore | null>(null);
  const [categories, setCategories] = useState<PetStoreCategory[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth(`/stores/edit/${id}`);
    }
  }, [id, isAuthenticated, isLoading, requireAuth]);

  const loadData = async () => {
    setLoading(true);
    setError(null);
    try {
      const [storeData, catData] = await Promise.all([
        storeService.getStore(id),
        storeService.getCategories().catch(() => []),
      ]);
      setStore(storeData);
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

  const handleSubmit = async (payload: StorePayload) => {
    setApiErrors(undefined);
    try {
      await storeService.updateStore(id, payload);
      showToast('Cập nhật thông tin cửa hàng thành công!');
      router.replace(`/stores/${id}`);
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    }
  };

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Chỉnh sửa cửa hàng" className="px-0" />
      {loading ? (
        <Loading />
      ) : error || !store ? (
        <ErrorView message={error || 'Không tìm thấy cửa hàng.'} onRetry={loadData} />
      ) : (
        <StoreForm
          initialValues={store}
          categories={categories}
          isEdit
          submitLabel="Lưu thay đổi"
          onSubmit={handleSubmit}
          onCancel={() => router.back()}
          apiErrors={apiErrors}
        />
      )}
    </Screen>
  );
}
