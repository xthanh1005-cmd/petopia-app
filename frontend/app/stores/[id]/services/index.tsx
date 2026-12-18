import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect, useLocalSearchParams } from 'expo-router';
import React, { useCallback, useState } from 'react';
import { Alert, Pressable, ScrollView } from 'react-native';
import { EmptyState } from '@/components/feedback/EmptyState';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { ServiceRow } from '@/components/stores/ServiceRow';
import { useAuth } from '@/hooks/useAuth';
import { storeService } from '@/services/store.service';
import { colors } from '@/theme/colors';
import { PetStore, PetStoreService } from '@/types/models';
import { extractApiError } from '@/utils/validation';

export default function StoreServicesScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { user } = useAuth();
  const { showToast } = useToast();

  const [store, setStore] = useState<PetStore | null>(null);
  const [services, setServices] = useState<PetStoreService[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  const loadData = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const [storeData, list] = await Promise.all([
        storeService.getStore(id),
        storeService.getServices(id),
      ]);
      setStore(storeData);
      setServices(list);
    } catch (err) {
      setError(extractApiError(err).message);
    } finally {
      setLoading(false);
    }
  }, [id]);

  useFocusEffect(
    useCallback(() => {
      if (id) void loadData();
    }, [id, loadData])
  );

  const isOwner = Boolean(user && store && user.id === store.owner_id);

  const handleDelete = (serviceId: number) => {
    Alert.alert('Xóa dịch vụ', 'Bạn chắc chắn muốn xóa dịch vụ này?', [
      { text: 'Hủy', style: 'cancel' },
      {
        text: 'Xóa',
        style: 'destructive',
        onPress: async () => {
          try {
            await storeService.deleteService(serviceId);
            showToast('Đã xóa dịch vụ.');
            await loadData();
          } catch (err) {
            showToast(extractApiError(err).message, 'error');
          }
        },
      },
    ]);
  };

  return (
    <Screen edges={['top', 'bottom']}>
      <Header
        title="Dịch vụ cửa hàng"
        subtitle={store?.name}
        right={
          isOwner ? (
            <Pressable
              onPress={() => router.push(`/stores/${id}/services/create`)}
              className="h-10 w-10 items-center justify-center rounded-full bg-brand"
            >
              <Ionicons name="add" size={22} color={colors.white} />
            </Pressable>
          ) : undefined
        }
      />

      {loading ? (
        <Loading />
      ) : error ? (
        <ErrorView message={error} onRetry={loadData} />
      ) : services.length === 0 ? (
        <EmptyState
          icon="pricetag-outline"
          title="Chưa có dịch vụ nào"
          subtitle={
            isOwner
              ? 'Thêm các dịch vụ spa, khám bệnh hoặc trông giữ của cửa hàng.'
              : 'Cửa hàng hiện chưa niêm yết dịch vụ.'
          }
          actionLabel={isOwner ? 'Thêm dịch vụ' : undefined}
          onAction={isOwner ? () => router.push(`/stores/${id}/services/create`) : undefined}
        />
      ) : (
        <ScrollView className="flex-1 px-4 pt-2" showsVerticalScrollIndicator={false}>
          {services.map((svc) => (
            <ServiceRow
              key={svc.id}
              service={svc}
              isOwner={isOwner}
              onEdit={() => router.push(`/stores/${id}/services/edit/${svc.id}`)}
              onDelete={() => handleDelete(svc.id)}
            />
          ))}
        </ScrollView>
      )}
    </Screen>
  );
}
