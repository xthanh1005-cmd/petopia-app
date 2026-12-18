import { router, useFocusEffect } from 'expo-router';
import React, { useCallback, useEffect, useRef, useState } from 'react';
import {
  ActivityIndicator,
  FlatList,
  Image,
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
import { Button } from '@/components/ui/Button';
import { useAuth } from '@/hooks/useAuth';
import { usePagination } from '@/hooks/usePagination';
import { adoptionService } from '@/services/adoption.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { AdoptionRequest } from '@/types/models';
import { confirmAction, formatDateTime, resolveImageUrl } from '@/utils/format';
import { extractApiError } from '@/utils/validation';

export default function MyAdoptionsScreen() {
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();
  const [cancellingId, setCancellingId] = useState<number | null>(null);
  const hasFocusedRef = useRef(false);

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth('/my-adoptions');
    }
  }, [isAuthenticated, isLoading, requireAuth]);

  const fetcher = useCallback(
    (page: number, perPage: number) =>
      adoptionService.getMyAdoptionRequests({ page, per_page: perPage }),
    []
  );

  const { items, loading, refreshing, loadingMore, error, refresh, reload, loadMore } =
    usePagination<AdoptionRequest>(fetcher, [], { enabled: isAuthenticated });

  useFocusEffect(
    useCallback(() => {
      if (!hasFocusedRef.current) {
        hasFocusedRef.current = true;
        return;
      }
      if (isAuthenticated) void refresh();
    }, [isAuthenticated, refresh])
  );

  const handleCancel = (req: AdoptionRequest) => {
    confirmAction(
      'Hủy yêu cầu',
      'Bạn muốn hủy yêu cầu nhận nuôi này?',
      async () => {
        setCancellingId(req.id);
        try {
          await adoptionService.updateAdoptionRequestStatus(req.id, 'cancelled');
          showToast('Đã hủy yêu cầu nhận nuôi.');
          await reload();
        } catch (err) {
          showToast(extractApiError(err).message, 'error');
        } finally {
          setCancellingId(null);
        }
      },
      'Hủy yêu cầu',
      true
    );
  };

  return (
    <Screen edges={['top', 'bottom']}>
      <Header title="Yêu cầu nhận nuôi của tôi" />

      {loading && items.length === 0 ? (
        <Loading skeleton count={3} />
      ) : error && items.length === 0 ? (
        <ErrorView message={error} onRetry={reload} />
      ) : (
        <FlatList
          data={items}
          keyExtractor={(item) => String(item.id)}
          contentContainerStyle={{ padding: 16, paddingBottom: 32 }}
          renderItem={({ item }) => {
            const post = item.adoption_post;
            const thumb = resolveImageUrl(post?.images?.[0]);
            return (
              <View
                style={shadows.card}
                className="mb-3.5 rounded-3xl bg-white p-4 border border-slate-100"
              >
                <Pressable onPress={() => post && router.push(`/adoptions/${post.id}`)}>
                  <View className="flex-row items-center">
                    <View className="h-16 w-16 overflow-hidden rounded-2xl bg-pastel-yellow mr-3">
                      {thumb ? (
                        <Image source={{ uri: thumb }} className="h-full w-full" resizeMode="cover" />
                      ) : null}
                    </View>
                    <View className="flex-1">
                      <View className="flex-row items-center justify-between gap-2 mb-1">
                        <StatusBadge status={item.status} />
                        <Text className="text-[11px] text-muted">
                          {formatDateTime(item.created_at)}
                        </Text>
                      </View>
                      <Text className="text-[15px] font-bold text-navy" numberOfLines={2}>
                        {post?.title || `Tin nhận nuôi #${item.adoption_post_id}`}
                      </Text>
                    </View>
                  </View>

                  <Text className="mt-3 text-xs text-slate-sub" numberOfLines={2}>
                    Lời nhắn: {item.message}
                  </Text>

                  {item.admin_note ? (
                    <View className="mt-2 rounded-2xl bg-surface p-2.5">
                      <Text className="text-xs text-navy">Ghi chú: {item.admin_note}</Text>
                    </View>
                  ) : null}
                </Pressable>

                {item.status === 'pending' && (
                  <View className="mt-3">
                    <Button
                      title="Hủy yêu cầu"
                      variant="danger"
                      size="sm"
                      loading={cancellingId === item.id}
                      onPress={() => handleCancel(item)}
                    />
                  </View>
                )}
              </View>
            );
          }}
          ListEmptyComponent={
            <EmptyState
              icon="heart-outline"
              title="Chưa có yêu cầu nhận nuôi nào"
              subtitle="Khám phá danh sách thú cưng đang tìm mái ấm mới ngay."
              actionLabel="Tìm thú cưng"
              onAction={() => router.push('/adoptions')}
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
