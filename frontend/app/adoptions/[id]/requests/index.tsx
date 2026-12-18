import { Ionicons } from '@expo/vector-icons';
import { router, useLocalSearchParams } from 'expo-router';
import React, { useCallback, useEffect, useState } from 'react';
import {
  ActivityIndicator,
  Alert,
  FlatList,
  Image,
  Linking,
  Pressable,
  RefreshControl,
  Text,
  View,
} from 'react-native';
import { EmptyState } from '@/components/feedback/EmptyState';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { StatusBadge } from '@/components/lostPets/StatusBadge';
import { Avatar } from '@/components/ui/Avatar';
import { Button } from '@/components/ui/Button';
import { useAuth } from '@/hooks/useAuth';
import { usePagination } from '@/hooks/usePagination';
import { adoptionService } from '@/services/adoption.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { AdoptionRequest } from '@/types/models';
import { formatDateTime, resolveImageUrl } from '@/utils/format';
import { extractApiError } from '@/utils/validation';

export default function AdoptionPostRequestsScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();
  const [processingId, setProcessingId] = useState<number | null>(null);

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth(`/adoptions/${id}/requests`);
    }
  }, [id, isAuthenticated, isLoading, requireAuth]);

  const fetcher = useCallback(
    (page: number, perPage: number) =>
      adoptionService.getAdoptionRequests(id, { page, per_page: perPage }),
    [id]
  );

  const { items, loading, refreshing, loadingMore, error, refresh, reload, loadMore } =
    usePagination<AdoptionRequest>(fetcher, [id], { enabled: isAuthenticated && Boolean(id) });

  const handleDecision = (req: AdoptionRequest, decision: 'approved' | 'rejected') => {
    const title = decision === 'approved' ? 'Duyệt yêu cầu nhận nuôi' : 'Từ chối yêu cầu';
    const desc =
      decision === 'approved'
        ? 'Khi duyệt đơn này, các đơn chờ khác sẽ tự động chuyển sang từ chối và tin chuyển sang Đã nhận nuôi.'
        : 'Bạn chắc chắn muốn từ chối đơn đăng ký này?';

    Alert.alert(title, desc, [
      { text: 'Hủy', style: 'cancel' },
      {
        text: decision === 'approved' ? 'Duyệt đơn' : 'Từ chối',
        style: decision === 'approved' ? 'default' : 'destructive',
        onPress: async () => {
          setProcessingId(req.id);
          try {
            await adoptionService.updateAdoptionRequestStatus(req.id, decision);
            showToast(
              decision === 'approved' ? 'Đã chấp thuận yêu cầu nhận nuôi!' : 'Đã từ chối yêu cầu.'
            );
            await reload();
          } catch (err) {
            showToast(extractApiError(err).message, 'error');
          } finally {
            setProcessingId(null);
          }
        },
      },
    ]);
  };

  return (
    <Screen edges={['top']}>
      <Header title="Danh sách người ứng tuyển" />

      {loading && items.length === 0 ? (
        <Loading skeleton count={3} />
      ) : error && items.length === 0 ? (
        <ErrorView message={error} onRetry={reload} />
      ) : (
        <FlatList
          data={items}
          keyExtractor={(item) => String(item.id)}
          contentContainerStyle={{ padding: 16, paddingBottom: 32 }}
          renderItem={({ item }) => (
            <View
              style={shadows.card}
              className="mb-4 rounded-3xl bg-white p-4 border border-slate-100"
            >
              <View className="flex-row items-center justify-between mb-3">
                <Pressable
                  onPress={() => router.push(`/profile/${item.requester_id}`)}
                  className="flex-row items-center flex-1 mr-2"
                >
                  <Avatar
                    uri={item.requester?.avatar}
                    name={item.requester?.full_name}
                    size={44}
                  />
                  <View className="ml-3 flex-1">
                    <Text className="text-[15px] font-bold text-navy" numberOfLines={1}>
                      {item.requester?.full_name || 'Người dùng'}
                    </Text>
                    <Text className="text-xs text-slate-sub">
                      {formatDateTime(item.created_at)}
                    </Text>
                  </View>
                </Pressable>
                <StatusBadge status={item.status} />
              </View>

              <Text className="text-sm leading-5 text-navy mb-2">{item.message}</Text>

              {item.living_conditions ? (
                <Text className="text-xs text-slate-sub mb-1">
                  <Text className="font-bold text-navy">Nơi ở: </Text>
                  {item.living_conditions}
                </Text>
              ) : null}

              {item.experience ? (
                <Text className="text-xs text-slate-sub mb-2">
                  <Text className="font-bold text-navy">Kinh nghiệm: </Text>
                  {item.experience}
                </Text>
              ) : null}

              {item.living_images && item.living_images.length > 0 && (
                <View className="flex-row flex-wrap gap-2 my-2">
                  {item.living_images.map((img, idx) => (
                    <Image
                      key={idx}
                      source={{ uri: resolveImageUrl(img) }}
                      className="h-20 w-20 rounded-2xl bg-surface-muted"
                      resizeMode="cover"
                    />
                  ))}
                </View>
              )}

              <Pressable
                onPress={() => Linking.openURL(`tel:${item.contact_phone}`)}
                className="mt-1 flex-row items-center self-start rounded-full bg-pastel-green px-3 py-1.5"
              >
                <Ionicons name="call" size={13} color={colors.success} />
                <Text className="ml-1.5 text-xs font-bold text-emerald-700">
                  {item.contact_phone}
                </Text>
              </Pressable>

              {item.status === 'pending' && (
                <View className="mt-4 flex-row gap-3">
                  <View className="flex-1">
                    <Button
                      title="Từ chối"
                      variant="danger"
                      size="sm"
                      disabled={processingId === item.id}
                      onPress={() => handleDecision(item, 'rejected')}
                    />
                  </View>
                  <View className="flex-1">
                    <Button
                      title="Duyệt đơn"
                      size="sm"
                      loading={processingId === item.id}
                      onPress={() => handleDecision(item, 'approved')}
                    />
                  </View>
                </View>
              )}
            </View>
          )}
          ListEmptyComponent={
            <EmptyState
              icon="mail-open-outline"
              title="Chưa có đơn xin nhận nuôi"
              subtitle="Khi có người gửi yêu cầu, thông tin ứng viên sẽ xuất hiện tại đây."
            />
          }
          ListFooterComponent={
            loadingMore ? (
              <View className="py-4 items-center">
                <ActivityIndicator size="small" color={colors.primary} />
              </View>
            ) : undefined
          }
          refreshControl={
            <RefreshControl
              refreshing={refreshing}
              onRefresh={refresh}
              tintColor={colors.primary}
              colors={[colors.primary]}
            />
          }
          onEndReached={loadMore}
          onEndReachedThreshold={0.4}
        />
      )}
    </Screen>
  );
}
