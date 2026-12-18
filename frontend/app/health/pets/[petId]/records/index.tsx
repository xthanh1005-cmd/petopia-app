import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect, useLocalSearchParams } from 'expo-router';
import React, { useCallback, useEffect, useRef, useState } from 'react';
import {
  ActivityIndicator,
  FlatList,
  Pressable,
  RefreshControl,
  ScrollView,
  Text,
  View,
} from 'react-native';
import { EmptyState } from '@/components/feedback/EmptyState';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { Chip } from '@/components/ui/Chip';
import { useAuth } from '@/hooks/useAuth';
import { usePagination } from '@/hooks/usePagination';
import { healthService } from '@/services/health.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { PetHealthRecord } from '@/types/models';
import { formatDate, getRecordTypeLabel, RECORD_TYPES } from '@/utils/format';

export default function PetHealthRecordsScreen() {
  const { petId } = useLocalSearchParams<{ petId: string }>();
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const [recordType, setRecordType] = useState('');
  const hasFocusedRef = useRef(false);

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth(`/health/pets/${petId}/records`);
    }
  }, [petId, isAuthenticated, isLoading, requireAuth]);

  const fetcher = useCallback(
    (page: number, perPage: number) =>
      healthService.getRecords(petId, {
        page,
        per_page: perPage,
        record_type: recordType || undefined,
      }),
    [petId, recordType]
  );

  const { items, loading, refreshing, loadingMore, error, refresh, reload, loadMore } =
    usePagination<PetHealthRecord>(fetcher, [petId, recordType], {
      enabled: isAuthenticated && Boolean(petId),
    });

  useFocusEffect(
    useCallback(() => {
      if (!hasFocusedRef.current) {
        hasFocusedRef.current = true;
        return;
      }
      if (isAuthenticated && petId) void refresh();
    }, [isAuthenticated, petId, refresh])
  );

  const renderFilters = () => (
    <View className="pt-2 pb-3">
      <ScrollView
        horizontal
        showsHorizontalScrollIndicator={false}
        style={{ flexGrow: 0 }}
        contentContainerStyle={{ paddingHorizontal: 16 }}
      >
        <View className="flex-row items-center gap-2">
          <Chip label="Tất cả" selected={recordType === ''} onPress={() => setRecordType('')} />
          {RECORD_TYPES.map((t) => (
            <Chip
              key={t.value}
              label={t.label}
              selected={recordType === t.value}
              onPress={() => setRecordType(t.value)}
            />
          ))}
        </View>
      </ScrollView>
    </View>
  );

  return (
    <Screen edges={['top', 'bottom']}>
      <Header
        title="Hồ sơ sức khỏe"
        right={
          <Pressable
            onPress={() => router.push(`/health/pets/${petId}/records/create`)}
            className="h-10 w-10 items-center justify-center rounded-full bg-brand"
          >
            <Ionicons name="add" size={22} color={colors.white} />
          </Pressable>
        }
      />

      {loading && items.length === 0 ? (
        <>
          {renderFilters()}
          <Loading skeleton count={4} />
        </>
      ) : error && items.length === 0 ? (
        <>
          {renderFilters()}
          <ErrorView message={error} onRetry={reload} />
        </>
      ) : (
        <FlatList
          data={items}
          keyExtractor={(item) => String(item.id)}
          ListHeaderComponent={renderFilters}
          contentContainerStyle={{ paddingBottom: 24 }}
          renderItem={({ item }) => (
            <View className="px-4">
              <Pressable
                onPress={() => router.push(`/health/pets/${petId}/records/${item.id}`)}
                className="flex-row items-stretch mb-4"
              >
                <View className="items-center mr-3 pt-1">
                  <View className="h-3.5 w-3.5 rounded-full bg-brand" />
                  <View className="flex-1 w-0.5 bg-slate-200 mt-1" />
                </View>

                <View
                  style={shadows.card}
                  className="flex-1 rounded-3xl bg-white p-4 border border-slate-100"
                >
                  <View className="flex-row items-center justify-between mb-1.5">
                    <View className="rounded-full bg-pastel-green px-2.5 py-1">
                      <Text className="text-[11px] font-bold text-emerald-700">
                        {getRecordTypeLabel(item.record_type)}
                      </Text>
                    </View>
                    <Text className="text-xs font-semibold text-slate-sub">
                      {formatDate(item.record_date)}
                    </Text>
                  </View>

                  <Text className="text-[15px] font-bold text-navy">{item.title}</Text>
                  {item.clinic_name ? (
                    <Text className="mt-1 text-xs text-slate-sub">
                      Phòng khám: {item.clinic_name}
                    </Text>
                  ) : null}
                  {item.next_due_date ? (
                    <View className="mt-2 self-start rounded-full bg-pastel-yellow px-2.5 py-1">
                      <Text className="text-[11px] font-bold text-amber-800">
                        Hẹn tái khám: {formatDate(item.next_due_date)}
                      </Text>
                    </View>
                  ) : null}
                </View>
              </Pressable>
            </View>
          )}
          ListEmptyComponent={
            <EmptyState
              icon="medkit-outline"
              title="Chưa có hồ sơ y tế"
              subtitle="Ghi lại lịch sử tiêm phòng, tẩy giun và khám bệnh của bé."
              actionLabel="Thêm hồ sơ"
              onAction={() => router.push(`/health/pets/${petId}/records/create`)}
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
