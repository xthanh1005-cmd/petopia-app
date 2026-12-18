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
import { Avatar } from '@/components/ui/Avatar';
import { useAuth } from '@/hooks/useAuth';
import { usePagination } from '@/hooks/usePagination';
import { chatService } from '@/services/chat.service';
import { colors } from '@/theme/colors';
import { Conversation } from '@/types/models';
import { formatRelativeTime } from '@/utils/format';

export default function ChatInboxScreen() {
  const { user, isAuthenticated, isLoading, requireAuth } = useAuth();
  const hasFocusedRef = useRef(false);

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth('/chat');
    }
  }, [isAuthenticated, isLoading, requireAuth]);

  const fetcher = useCallback(
    (page: number, perPage: number) =>
      chatService.getConversations({ page, per_page: perPage }),
    []
  );

  const { items, loading, refreshing, loadingMore, error, refresh, reload, loadMore } =
    usePagination<Conversation>(fetcher, [], { enabled: isAuthenticated });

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
      <Header title="Tin nhắn" />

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
            const otherMember =
              item.members?.find((m) => m.user_id !== user?.id)?.user ||
              item.members?.[0]?.user;
            const lastText =
              item.last_message?.content ||
              (item.last_message?.attachment_url ? 'Đã gửi một tệp đính kèm' : 'Bắt đầu trò chuyện');
            const unread = item.unread_count ?? 0;

            return (
              <Pressable
                onPress={() => router.push(`/chat/${item.id}`)}
                className="mb-2.5 flex-row items-center rounded-3xl bg-white p-3.5 border border-slate-100 active:opacity-85"
              >
                <Avatar
                  uri={otherMember?.avatar}
                  name={otherMember?.full_name}
                  size={52}
                />

                <View className="ml-3.5 flex-1 mr-2">
                  <View className="flex-row items-center justify-between">
                    <Text className="text-[15px] font-bold text-navy flex-1 mr-2" numberOfLines={1}>
                      {otherMember?.full_name || `Hội thoại #${item.id}`}
                    </Text>
                    <Text className="text-[11px] text-muted">
                      {formatRelativeTime(item.last_message?.created_at || item.updated_at)}
                    </Text>
                  </View>

                  <View className="mt-1 flex-row items-center justify-between">
                    <Text
                      className={`text-xs flex-1 mr-2 ${
                        unread > 0 ? 'font-bold text-navy' : 'text-slate-sub'
                      }`}
                      numberOfLines={1}
                    >
                      {lastText}
                    </Text>
                    {unread > 0 && (
                      <View className="min-w-[22px] h-[22px] items-center justify-center rounded-full bg-brand px-1.5">
                        <Text className="text-[11px] font-bold text-white">{unread}</Text>
                      </View>
                    )}
                  </View>
                </View>
              </Pressable>
            );
          }}
          ListEmptyComponent={
            <EmptyState
              icon="chatbubbles-outline"
              title="Chưa có cuộc trò chuyện"
              subtitle="Hãy nhắn tin cho chủ thú cưng hoặc cửa hàng khi bạn cần trao đổi."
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
