import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect } from 'expo-router';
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
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { StatusBadge } from '@/components/lostPets/StatusBadge';
import { Chip } from '@/components/ui/Chip';
import { useAuth } from '@/hooks/useAuth';
import { usePagination } from '@/hooks/usePagination';
import { healthService } from '@/services/health.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { HealthReminder } from '@/types/models';
import { confirmAction, formatDateTime, getReminderTypeLabel, getRepeatTypeLabel } from '@/utils/format';
import { extractApiError } from '@/utils/validation';

const REMINDER_STATUS_FILTERS = [
  { value: '', label: 'Tất cả' },
  { value: 'pending', label: 'Sắp tới' },
  { value: 'completed', label: 'Hoàn tất' },
];

export default function HealthRemindersScreen() {
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();
  const [statusFilter, setStatusFilter] = useState('');
  const hasFocusedRef = useRef(false);

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth('/health/reminders');
    }
  }, [isAuthenticated, isLoading, requireAuth]);

  const fetcher = useCallback(
    (page: number, perPage: number) =>
      healthService.getReminders({
        page,
        per_page: perPage,
        status: statusFilter || undefined,
      }),
    [statusFilter]
  );

  const { items, setItems, loading, refreshing, loadingMore, error, refresh, reload, loadMore } =
    usePagination<HealthReminder>(fetcher, [statusFilter], { enabled: isAuthenticated });

  useFocusEffect(
    useCallback(() => {
      if (!hasFocusedRef.current) {
        hasFocusedRef.current = true;
        return;
      }
      if (isAuthenticated) void refresh();
    }, [isAuthenticated, refresh])
  );

  const handleToggleComplete = async (reminder: HealthReminder) => {
    const nextStatus = reminder.status === 'completed' ? 'pending' : 'completed';
    try {
      const updated = await healthService.updateReminderStatus(reminder.id, nextStatus);
      setItems((prev) =>
        statusFilter && updated.status !== statusFilter
          ? prev.filter((r) => r.id !== reminder.id)
          : prev.map((r) => (r.id === reminder.id ? { ...r, status: updated.status } : r))
      );
      showToast(nextStatus === 'completed' ? 'Đã hoàn tất lịch nhắc!' : 'Đã mở lại lịch nhắc.');
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    }
  };

  const handleDelete = (id: number) => {
    confirmAction('Xóa lịch nhắc', 'Bạn chắc chắn muốn xóa lịch nhắc này?', async () => {
      try {
        await healthService.deleteReminder(id);
        setItems((prev) => prev.filter((r) => r.id !== id));
        showToast('Đã xóa lịch nhắc.');
      } catch (err) {
        showToast(extractApiError(err).message, 'error');
      }
    }, 'Xóa', true);
  };

  const renderFilters = () => (
    <View className="pt-2 pb-3">
      <ScrollView
        horizontal
        showsHorizontalScrollIndicator={false}
        style={{ flexGrow: 0 }}
        contentContainerStyle={{ paddingHorizontal: 16 }}
      >
        <View className="flex-row items-center gap-2">
          {REMINDER_STATUS_FILTERS.map((f) => (
            <Chip
              key={f.value || 'all'}
              label={f.label}
              selected={statusFilter === f.value}
              onPress={() => setStatusFilter(f.value)}
            />
          ))}
        </View>
      </ScrollView>
    </View>
  );

  return (
    <Screen edges={['top', 'bottom']}>
      <Header
        title="Nhắc lịch chăm sóc"
        right={
          <Pressable
            onPress={() => router.push('/health/reminders/create')}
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
              <View
                style={shadows.card}
                className="mb-3.5 rounded-3xl bg-white p-4 border border-slate-100"
              >
                <View className="flex-row items-start justify-between gap-2 mb-2">
                  <View className="flex-row items-center gap-2 flex-1">
                    <View className="rounded-full bg-pastel-blue px-2.5 py-1">
                      <Text className="text-[11px] font-bold text-brand">
                        {getReminderTypeLabel(item.reminder_type)}
                      </Text>
                    </View>
                    <StatusBadge status={item.status} />
                  </View>

                  <Pressable
                    onPress={() => handleToggleComplete(item)}
                    className={`h-8 w-8 items-center justify-center rounded-full ${
                      item.status === 'completed' ? 'bg-pastel-green' : 'bg-surface-muted'
                    }`}
                  >
                    <Ionicons
                      name={item.status === 'completed' ? 'checkmark-circle' : 'ellipse-outline'}
                      size={18}
                      color={item.status === 'completed' ? colors.success : colors.textMuted}
                    />
                  </Pressable>
                </View>

                <Text className="text-[16px] font-bold text-navy">{item.title}</Text>
                <Text className="mt-1 text-xs font-medium text-brand">
                  Bé: {item.pet?.name || `#${item.pet_id}`} • {getRepeatTypeLabel(item.repeat_type)}
                </Text>

                <View className="mt-2 flex-row items-center">
                  <Ionicons name="calendar-outline" size={14} color={colors.warmYellow} />
                  <Text className="ml-1.5 text-xs font-semibold text-navy">
                    {formatDateTime(item.reminder_date)}
                  </Text>
                </View>

                {item.note ? (
                  <Text className="mt-2 text-xs leading-5 text-slate-sub">{item.note}</Text>
                ) : null}

                <View className="mt-3 flex-row justify-end gap-2 pt-2.5 border-t border-slate-100">
                  <Pressable
                    onPress={() => router.push(`/health/reminders/edit/${item.id}`)}
                    className="rounded-full bg-surface-muted px-3.5 py-1.5"
                  >
                    <Text className="text-xs font-semibold text-navy">Chỉnh sửa</Text>
                  </Pressable>
                  <Pressable
                    onPress={() => handleDelete(item.id)}
                    className="rounded-full bg-pastel-pink px-3.5 py-1.5"
                  >
                    <Text className="text-xs font-semibold text-rose-600">Xóa</Text>
                  </Pressable>
                </View>
              </View>
            </View>
          )}
          ListEmptyComponent={
            <EmptyState
              icon="alarm-outline"
              title="Chưa có lịch nhắc nào"
              subtitle="Tạo lịch nhắc tiêm phòng, tẩy giun hoặc spa cho thú cưng của bạn."
              actionLabel="Tạo lịch nhắc"
              onAction={() => router.push('/health/reminders/create')}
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
