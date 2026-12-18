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
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { useAuth } from '@/hooks/useAuth';
import { usePagination } from '@/hooks/usePagination';
import { notificationService } from '@/services/notification.service';
import { colors } from '@/theme/colors';
import { AppNotification } from '@/types/models';
import { formatRelativeTime } from '@/utils/format';
import { extractApiError } from '@/utils/validation';

function getNotificationIcon(type: string): {
  icon: keyof typeof Ionicons.glyphMap;
  bg: string;
  color: string;
} {
  if (type.includes('like')) {
    return { icon: 'heart', bg: 'bg-pastel-pink', color: colors.heart };
  }
  if (type.includes('comment')) {
    return { icon: 'chatbubble-ellipses', bg: 'bg-pastel-blue', color: colors.primary };
  }
  if (type.includes('adoption')) {
    return { icon: 'paw', bg: 'bg-pastel-green', color: colors.success };
  }
  if (type.includes('follow')) {
    return { icon: 'person-add', bg: 'bg-pastel-yellow', color: colors.warmYellow };
  }
  if (type.includes('store') || type.includes('review')) {
    return { icon: 'star', bg: 'bg-pastel-yellow', color: colors.warmYellow };
  }
  return { icon: 'notifications', bg: 'bg-pastel-blue', color: colors.primary };
}

export default function NotificationsScreen() {
  const { isAuthenticated, isLoading, unreadNotifications, refreshUnreadCount, requireAuth } = useAuth();
  const { showToast } = useToast();
  const hasFocusedRef = useRef(false);

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth('/notifications');
    }
  }, [isAuthenticated, isLoading, requireAuth]);

  const fetcher = useCallback(
    (page: number, perPage: number) =>
      notificationService.getNotifications({ page, per_page: perPage }),
    []
  );

  const { items, setItems, loading, refreshing, loadingMore, error, refresh, reload, loadMore } =
    usePagination<AppNotification>(fetcher, [], { enabled: isAuthenticated });

  useFocusEffect(
    useCallback(() => {
      if (!hasFocusedRef.current) {
        hasFocusedRef.current = true;
        return;
      }
      if (isAuthenticated) {
        void refresh();
        void refreshUnreadCount();
      }
    }, [isAuthenticated, refresh, refreshUnreadCount])
  );

  const handleMarkAllRead = async () => {
    try {
      await notificationService.markAllAsRead();
      setItems((prev) => prev.map((n) => ({ ...n, read_at: n.read_at || new Date().toISOString() })));
      await refreshUnreadCount();
      showToast('Đã đánh dấu tất cả là đã đọc.');
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    }
  };

  const handlePressItem = async (item: AppNotification) => {
    if (!item.read_at) {
      try {
        const updated = await notificationService.markAsRead(item.id);
        setItems((prev) => prev.map((n) => (n.id === item.id ? updated : n)));
        await refreshUnreadCount();
      } catch {
        // Navigate even if read call fails
      }
    }

    const data = item.data ?? {};
    if (data.post_id) {
      router.push(`/community/${data.post_id}`);
    } else if (item.type === 'adoption_request' && data.adoption_post_id) {
      router.push(`/adoptions/${data.adoption_post_id}/requests`);
    } else if (data.adoption_post_id) {
      router.push(`/adoptions/${data.adoption_post_id}`);
    } else if (data.store_id) {
      router.push(`/stores/${data.store_id}`);
    } else if (data.user_id) {
      router.push(`/profile/${data.user_id}`);
    }
  };

  const handleDelete = async (id: number) => {
    try {
      await notificationService.deleteNotification(id);
      setItems((prev) => prev.filter((n) => n.id !== id));
      await refreshUnreadCount();
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    }
  };

  return (
    <Screen edges={['top', 'bottom']}>
      <Header
        title="Thông báo"
        right={
          unreadNotifications > 0 || items.some((i) => !i.read_at) ? (
            <Pressable onPress={handleMarkAllRead} className="px-2 py-1">
              <Text className="text-xs font-bold text-warm-yellow">Đọc tất cả</Text>
            </Pressable>
          ) : undefined
        }
      />

      {loading && items.length === 0 ? (
        <Loading skeleton count={5} />
      ) : error && items.length === 0 ? (
        <ErrorView message={error} onRetry={reload} />
      ) : (
        <FlatList
          data={items}
          keyExtractor={(item) => String(item.id)}
          contentContainerStyle={{ padding: 16, paddingBottom: 32 }}
          renderItem={({ item }) => {
            const visual = getNotificationIcon(item.type);
            const isUnread = !item.read_at;
            return (
              <Pressable
                onPress={() => handlePressItem(item)}
                className={`mb-2.5 flex-row items-start rounded-3xl p-3.5 border ${
                  isUnread
                    ? 'bg-pastel-blue/50 border-brand/20'
                    : 'bg-white border-slate-100'
                }`}
              >
                <View
                  className={`h-11 w-11 items-center justify-center rounded-2xl ${visual.bg} mr-3`}
                >
                  <Ionicons name={visual.icon} size={20} color={visual.color} />
                </View>

                <View className="flex-1 mr-2">
                  <View className="flex-row items-center gap-1.5">
                    {isUnread && <View className="h-2 w-2 rounded-full bg-brand" />}
                    <Text className="text-sm font-bold text-navy flex-1" numberOfLines={1}>
                      {item.title}
                    </Text>
                  </View>
                  <Text className="mt-1 text-xs leading-5 text-slate-sub" numberOfLines={3}>
                    {item.content}
                  </Text>
                  <Text className="mt-1 text-[11px] text-muted">
                    {formatRelativeTime(item.created_at)}
                  </Text>
                </View>

                <Pressable
                  onPress={(e) => {
                    e?.stopPropagation?.();
                    void handleDelete(item.id);
                  }}
                  className="h-8 w-8 items-center justify-center rounded-full"
                  hitSlop={8}
                >
                  <Ionicons name="close" size={16} color={colors.textMuted} />
                </Pressable>
              </Pressable>
            );
          }}
          ListEmptyComponent={
            <EmptyState
              icon="notifications-off-outline"
              title="Chưa có thông báo"
              subtitle="Các cập nhật mới về bài viết, yêu cầu nhận nuôi và lượt theo dõi sẽ hiển thị ở đây."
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
