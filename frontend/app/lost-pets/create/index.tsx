import { router } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { LostPetForm } from '@/components/lostPets/LostPetCard';
import { useAuth } from '@/hooks/useAuth';
import { LostPetPayload, lostPetService } from '@/services/lostPet.service';
import { petService } from '@/services/pet.service';
import { Pet } from '@/types/models';
import { extractApiError } from '@/utils/validation';

export default function CreateLostPetScreen() {
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();
  const [myPets, setMyPets] = useState<Pet[]>([]);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth('/lost-pets/create');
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

  const handleSubmit = async (payload: LostPetPayload) => {
    setApiErrors(undefined);
    try {
      const created = await lostPetService.createLostPet(payload);
      showToast('Đã đăng tin báo thất lạc thú cưng!');
      router.replace(`/lost-pets/${created.id}`);
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    }
  };

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Đăng tin báo thất lạc" className="px-0" />
      <LostPetForm
        myPets={myPets}
        onSubmit={handleSubmit}
        onCancel={() => router.back()}
        apiErrors={apiErrors}
      />
    </Screen>
  );
}
