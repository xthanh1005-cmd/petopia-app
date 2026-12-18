import { router, useLocalSearchParams } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { LostPetForm } from '@/components/lostPets/LostPetCard';
import { useAuth } from '@/hooks/useAuth';
import { LostPetPayload, lostPetService } from '@/services/lostPet.service';
import { petService } from '@/services/pet.service';
import { LostPetReport, Pet } from '@/types/models';
import { extractApiError } from '@/utils/validation';

export default function EditLostPetScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [report, setReport] = useState<LostPetReport | null>(null);
  const [myPets, setMyPets] = useState<Pet[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth(`/lost-pets/edit/${id}`);
    }
  }, [id, isAuthenticated, isLoading, requireAuth]);

  const loadData = async () => {
    setLoading(true);
    setError(null);
    try {
      const [data, petsRes] = await Promise.all([
        lostPetService.getLostPet(id),
        petService.getMyPets({ per_page: 50 }).catch(() => ({ data: [] })),
      ]);
      setReport(data);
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

  const handleSubmit = async (payload: LostPetPayload) => {
    setApiErrors(undefined);
    try {
      await lostPetService.updateLostPet(id, payload);
      showToast('Cập nhật tin báo thất lạc thành công!');
      router.replace(`/lost-pets/${id}`);
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    }
  };

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Chỉnh sửa tin thất lạc" className="px-0" />
      {loading ? (
        <Loading />
      ) : error || !report ? (
        <ErrorView message={error || 'Không tìm thấy tin báo.'} onRetry={loadData} />
      ) : (
        <LostPetForm
          initialValues={report}
          myPets={myPets}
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
