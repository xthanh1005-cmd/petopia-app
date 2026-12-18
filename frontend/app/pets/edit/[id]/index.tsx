import { router, useLocalSearchParams } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { PetForm } from '@/components/pets/PetCard';
import { useAuth } from '@/hooks/useAuth';
import { PetPayload, petService } from '@/services/pet.service';
import { Pet } from '@/types/models';
import { extractApiError } from '@/utils/validation';

export default function EditPetScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [pet, setPet] = useState<Pet | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth(`/pets/edit/${id}`);
    }
  }, [id, isAuthenticated, isLoading, requireAuth]);

  const loadData = async () => {
    setLoading(true);
    setError(null);
    try {
      const data = await petService.getPet(id);
      setPet(data);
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

  const handleSubmit = async (payload: PetPayload) => {
    setApiErrors(undefined);
    try {
      await petService.updatePet(id, payload);
      showToast('Cập nhật hồ sơ thú cưng thành công!');
      router.replace(`/pets/${id}`);
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    }
  };

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Chỉnh sửa thú cưng" className="px-0" />
      {loading ? (
        <Loading />
      ) : error || !pet ? (
        <ErrorView message={error || 'Không tìm thấy thú cưng.'} onRetry={loadData} />
      ) : (
        <PetForm
          initialValues={pet}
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
