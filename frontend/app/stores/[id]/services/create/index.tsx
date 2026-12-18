import { router, useLocalSearchParams } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { ServiceForm } from '@/components/stores/ServiceRow';
import { useAuth } from '@/hooks/useAuth';
import { StoreServicePayload, storeService } from '@/services/store.service';
import { extractApiError } from '@/utils/validation';

export default function CreateStoreServiceScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth(`/stores/${id}/services/create`);
    }
  }, [id, isAuthenticated, isLoading, requireAuth]);

  const handleSubmit = async (payload: StoreServicePayload) => {
    setApiErrors(undefined);
    try {
      await storeService.createService(id, payload);
      showToast('Đã thêm dịch vụ mới!');
      router.replace(`/stores/${id}/services`);
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    }
  };

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Thêm dịch vụ mới" className="px-0" />
      <ServiceForm
        onSubmit={handleSubmit}
        onCancel={() => router.back()}
        submitLabel="Thêm dịch vụ"
        apiErrors={apiErrors}
      />
    </Screen>
  );
}
