import { router } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { PetForm } from '@/components/pets/PetCard';
import { useAuth } from '@/hooks/useAuth';
import { PetPayload, petService } from '@/services/pet.service';
import { extractApiError } from '@/utils/validation';

export default function CreatePetScreen() {
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth('/pets/create');
    }
  }, [isAuthenticated, isLoading, requireAuth]);

  const handleSubmit = async (payload: PetPayload) => {
    setApiErrors(undefined);
    try {
      const created = await petService.createPet(payload);
      showToast('Đã tạo hồ sơ thú cưng!');
      router.replace(`/pets/${created.id}`);
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    }
  };

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Thêm thú cưng mới" className="px-0" />
      <PetForm
        onSubmit={handleSubmit}
        onCancel={() => router.back()}
        submitLabel="Tạo hồ sơ thú cưng"
        apiErrors={apiErrors}
      />
    </Screen>
  );
}
