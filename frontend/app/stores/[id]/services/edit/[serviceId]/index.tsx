import { router, useLocalSearchParams } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { ServiceForm } from '@/components/stores/ServiceRow';
import { useAuth } from '@/hooks/useAuth';
import { StoreServicePayload, storeService } from '@/services/store.service';
import { PetStoreService } from '@/types/models';
import { extractApiError } from '@/utils/validation';

export default function EditStoreServiceScreen() {
  const { id, serviceId } = useLocalSearchParams<{ id: string; serviceId: string }>();
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [service, setService] = useState<PetStoreService | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth(`/stores/${id}/services/edit/${serviceId}`);
    }
  }, [id, serviceId, isAuthenticated, isLoading, requireAuth]);

  const loadData = async () => {
    setLoading(true);
    setError(null);
    try {
      const list = await storeService.getServices(id);
      const found = list.find((s) => String(s.id) === String(serviceId)) ?? null;
      if (!found) {
        setError('Không tìm thấy dịch vụ.');
      } else {
        setService(found);
      }
    } catch (err) {
      setError(extractApiError(err).message);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    if (id && serviceId) void loadData();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [id, serviceId]);

  const handleSubmit = async (payload: StoreServicePayload) => {
    setApiErrors(undefined);
    try {
      await storeService.updateService(serviceId, payload);
      showToast('Cập nhật dịch vụ thành công!');
      router.replace(`/stores/${id}/services`);
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    }
  };

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Chỉnh sửa dịch vụ" className="px-0" />
      {loading ? (
        <Loading />
      ) : error || !service ? (
        <ErrorView message={error || 'Không tìm thấy dịch vụ.'} onRetry={loadData} />
      ) : (
        <ServiceForm
          initialValues={service}
          submitLabel="Lưu thay đổi"
          onSubmit={handleSubmit}
          onCancel={() => router.back()}
          apiErrors={apiErrors}
        />
      )}
    </Screen>
  );
}
