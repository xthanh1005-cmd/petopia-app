import { router, useLocalSearchParams } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { AdoptionRequestForm } from '@/components/adoptions/AdoptionRequestForm';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { useAuth } from '@/hooks/useAuth';
import { AdoptionRequestPayload, adoptionService } from '@/services/adoption.service';
import { extractApiError } from '@/utils/validation';

export default function AdoptionRequestScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { user, isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth(`/adoptions/${id}/request`);
    }
  }, [id, isAuthenticated, isLoading, requireAuth]);

  const handleSubmit = async (payload: AdoptionRequestPayload) => {
    setApiErrors(undefined);
    try {
      await adoptionService.createAdoptionRequest(id, payload);
      showToast('Đã gửi yêu cầu nhận nuôi thành công!');
      router.replace('/my-adoptions');
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    }
  };

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Gửi yêu cầu nhận nuôi" className="px-0" />
      <AdoptionRequestForm
        defaultPhone={user?.phone}
        onSubmit={handleSubmit}
        onCancel={() => router.back()}
        apiErrors={apiErrors}
      />
    </Screen>
  );
}
