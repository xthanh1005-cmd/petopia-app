import { router } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { AdoptionPostForm } from '@/components/adoptions/AdoptionCard';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { useAuth } from '@/hooks/useAuth';
import { AdoptionPostPayload, adoptionService } from '@/services/adoption.service';
import { petService } from '@/services/pet.service';
import { Pet } from '@/types/models';
import { extractApiError } from '@/utils/validation';

export default function CreateAdoptionScreen() {
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();
  const [myPets, setMyPets] = useState<Pet[]>([]);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth('/adoptions/create');
    }
  }, [isAuthenticated, isLoading, requireAuth]);

  useEffect(() => {
    if (isAuthenticated) {
      petService
        .getMyPets({ per_page: 50 })
        .then((res) => setMyPets(res.data))
        .catch(() => {});
    }
  }, [isAuthenticated]);

  const handleSubmit = async (payload: AdoptionPostPayload) => {
    setApiErrors(undefined);
    try {
      const created = await adoptionService.createAdoption(payload);
      showToast('Đã đăng tin nhận nuôi!');
      router.replace(`/adoptions/${created.id}`);
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    }
  };

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Đăng tin cho nhận nuôi" className="px-0" />
      <AdoptionPostForm
        myPets={myPets}
        onSubmit={handleSubmit}
        onCancel={() => router.back()}
        apiErrors={apiErrors}
      />
    </Screen>
  );
}
