import { router } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { StoreForm } from '@/components/stores/StoreCard';
import { useAuth } from '@/hooks/useAuth';
import { StorePayload, storeService } from '@/services/store.service';
import { PetStoreCategory } from '@/types/models';
import { extractApiError } from '@/utils/validation';

export default function CreateStoreScreen() {
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();
  const [categories, setCategories] = useState<PetStoreCategory[]>([]);
  const [loadingCats, setLoadingCats] = useState(true);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth('/stores/create');
    }
  }, [isAuthenticated, isLoading, requireAuth]);

  useEffect(() => {
    storeService
      .getCategories()
      .then(setCategories)
      .catch(() => {})
      .finally(() => setLoadingCats(false));
  }, []);

  const handleSubmit = async (payload: StorePayload) => {
    setApiErrors(undefined);
    try {
      const created = await storeService.createStore(payload);
      showToast('Đã gửi đăng ký cửa hàng!');
      router.replace(`/stores/${created.id}`);
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    }
  };

  if (loadingCats) {
    return (
      <Screen>
        <Header title="Đăng ký cửa hàng" />
        <Loading />
      </Screen>
    );
  }

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Đăng ký cửa hàng" className="px-0" />
      <StoreForm
        categories={categories}
        onSubmit={handleSubmit}
        onCancel={() => router.back()}
        submitLabel="Đăng ký cửa hàng"
        apiErrors={apiErrors}
      />
    </Screen>
  );
}
