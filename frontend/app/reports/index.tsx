import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect } from 'expo-router';
import React, { useCallback, useEffect, useRef } from 'react';
import {
  ActivityIndicator,
  FlatList,
  Pressable,
  RefreshControl,
  Text,
  View,
} from 'react-native';
import { EmptyState } from '@/components/feedback/EmptyState';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { StatusBadge } from '@/components/lostPets/StatusBadge';
import { useAuth } from '@/hooks/useAuth';
import { usePagination } from '@/hooks/usePagination';
import { userService } from '@/services/user.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { ViolationReport } from '@/types/models';
import { formatDateTime, getTargetTypeLabel } from '@/utils/format';

export default function MyReportsScreen() {
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const hasFocusedRef = useRef(false);

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth('/reports');
    }
  }, [isAuthenticated, isLoading, requireAuth]);

  const fetcher = useCallback(
    (page: number, perPage: number) => userService.getMyReports({ page, per_page: perPage }),
    []
  );

  const { items, loading, refreshing, loadingMore, error, refresh, reload, loadMore } =
    usePagination<ViolationReport>(fetcher, [], { enabled: isAuthenticated });

  useFocusEffect(
    useCallback(() => {
      if (!hasFocusedRef.current) {
        hasFocusedRef.current = true;
        return;
      }
      if (isAuthenticated) void refresh();
    }, [isAuthenticated, refresh])
  );

  return (
    <Screen edges={['top', 'bottom']}>
      <Header
        title="Báo cáo vi phạm"
        right={
          <Pressable
            onPress={() => router.push('/reports/create')}
            className="h-10 w-10 items-center justify-center rounded-full bg-brand"
          >
            <Ionicons name="add" size={22} color={colors.white} />
          </Pressable>
        }
      />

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
              className="mb-3 rounded-3xl bg-white p-4 border border-slate-100"
            >
              <View className="flex-row items-center justify-between gap-2 mb-1.5">
                <View className="rounded-full bg-pastel-blue px-2.5 py-1">
                  <Text className="text-[11px] font-bold text-brand">
                    {getTargetTypeLabel(item.target_type)} #{item.target_id}
                  </Text>
                </View>
                <StatusBadge status={item.status} />
              </View>

              <Text className="text-[15px] font-bold text-navy">{item.reason}</Text>
              {item.description ? (
                <Text className="mt-1 text-xs leading-5 text-slate-sub">{item.description}</Text>
              ) : null}
              <Text className="mt-2 text-[11px] text-muted">
                Gửi lúc: {formatDateTime(item.created_at)}
              </Text>
            </View>
          )}
          ListEmptyComponent={
            <EmptyState
              icon="flag-outline"
              title="Chưa có báo cáo nào"
              subtitle="Nếu phát hiện nội dung vi phạm hoặc lừa đảo, bạn có thể gửi báo cáo tại đây."
              actionLabel="Gửi báo cáo"
              onAction={() => router.push('/reports/create')}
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
