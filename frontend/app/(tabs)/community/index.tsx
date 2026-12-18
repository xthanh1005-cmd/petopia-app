import { Ionicons } from '@expo/vector-icons';
import { router } from 'expo-router';
import React, { useCallback, useEffect, useState } from 'react';
import {
  ActivityIndicator,
  Alert,
  FlatList,
  Pressable,
  RefreshControl,
  ScrollView,
  Text,
  TextInput as RNTextInput,
  View,
} from 'react-native';
import { PostCard } from '@/components/community/PostCard';
import { PostComposerBar } from '@/components/community/PostComposer';
import { EmptyState } from '@/components/feedback/EmptyState';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Screen } from '@/components/layout/Screen';
import { Chip } from '@/components/ui/Chip';
import { useAuth } from '@/hooks/useAuth';
import { usePagination } from '@/hooks/usePagination';
import { postService } from '@/services/post.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { Post, PostCategory } from '@/types/models';
import { extractApiError } from '@/utils/validation';

export default function CommunityScreen() {
  const { user, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [categories, setCategories] = useState<PostCategory[]>([]);
  const [selectedCategoryId, setSelectedCategoryId] = useState<number | null>(null);
  const [feed, setFeed] = useState<'all' | 'following'>('all');
  const [searchOpen, setSearchOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');

  useEffect(() => {
    postService.getCategories().then(setCategories).catch(() => {});
  }, []);

  const fetcher = useCallback(
    (page: number, perPage: number) =>
      postService.getPosts({
        page,
        per_page: perPage,
        feed,
        category_id: selectedCategoryId ?? undefined,
        q: searchQuery.trim() || undefined,
      }),
    [feed, selectedCategoryId, searchQuery]
  );

  const {
    items,
    setItems,
    loading,
    refreshing,
    loadingMore,
    error,
    refresh,
    reload,
    loadMore,
  } = usePagination<Post>(fetcher, [feed, selectedCategoryId, searchQuery]);

  const handleToggleLike = async (post: Post) => {
    if (!requireAuth('/(tabs)/community')) return;
    try {
      const res = await postService.toggleLike(post.id);
      setItems((prev) =>
        prev.map((item) =>
          item.id === post.id
            ? { ...item, is_liked: res.liked, likes_count: res.likes_count }
            : item
        )
      );
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    }
  };

  const handleDeletePost = (post: Post) => {
    Alert.alert('Xóa bài viết', 'Bạn chắc chắn muốn xóa bài viết này?', [
      { text: 'Hủy', style: 'cancel' },
      {
        text: 'Xóa',
        style: 'destructive',
        onPress: async () => {
          try {
            await postService.deletePost(post.id);
            setItems((prev) => prev.filter((item) => item.id !== post.id));
            showToast('Đã xóa bài viết.');
          } catch (err) {
            showToast(extractApiError(err).message, 'error');
          }
        },
      },
    ]);
  };

  const handleSelectFeed = (target: 'all' | 'following') => {
    if (target === 'following' && !requireAuth('/(tabs)/community')) return;
    setFeed(target);
  };

  const renderHeader = () => (
    <View className="px-4 pt-2 pb-3">
      <View className="flex-row items-center justify-between mb-3">
        <View>
          <Text className="text-2xl font-extrabold text-navy">Cộng đồng</Text>
          <Text className="text-xs text-slate-sub">Chia sẻ khoảnh khắc & kinh nghiệm nuôi thú cưng</Text>
        </View>
        <View className="flex-row items-center gap-2">
          <Pressable
            onPress={() => setSearchOpen((p) => !p)}
            style={shadows.soft}
            className="h-10 w-10 items-center justify-center rounded-full bg-white border border-slate-100"
          >
            <Ionicons name="search-outline" size={19} color={colors.textPrimary} />
          </Pressable>
          <Pressable
            onPress={() => {
              if (requireAuth('/community/create')) router.push('/community/create');
            }}
            className="h-10 w-10 items-center justify-center rounded-full bg-brand"
          >
            <Ionicons name="add" size={22} color={colors.white} />
          </Pressable>
        </View>
      </View>

      {searchOpen && (
        <View className="mb-3 flex-row items-center rounded-2xl border border-slate-200 bg-surface px-3.5 h-11">
          <Ionicons name="search" size={17} color={colors.textMuted} />
          <RNTextInput
            value={searchQuery}
            onChangeText={setSearchQuery}
            placeholder="Tìm kiếm bài viết..."
            placeholderTextColor={colors.textMuted}
            className="ml-2 flex-1 text-sm text-navy"
          />
        </View>
      )}

      <PostComposerBar
        user={user}
        onPress={() => {
          if (requireAuth('/community/create')) router.push('/community/create');
        }}
      />

      <View className="flex-row items-center gap-2 mb-3">
        <Chip label="Tất cả" selected={feed === 'all'} onPress={() => handleSelectFeed('all')} />
        <Chip
          label="Đang theo dõi"
          selected={feed === 'following'}
          onPress={() => handleSelectFeed('following')}
        />
      </View>

      {categories.length > 0 && (
        <ScrollView horizontal showsHorizontalScrollIndicator={false}>
          <View className="flex-row items-center gap-2">
            <Chip
              label="Tất cả chủ đề"
              selected={selectedCategoryId === null}
              onPress={() => setSelectedCategoryId(null)}
            />
            {categories.map((cat) => (
              <Chip
                key={cat.id}
                label={cat.name}
                selected={selectedCategoryId === cat.id}
                onPress={() => setSelectedCategoryId(cat.id)}
              />
            ))}
          </View>
        </ScrollView>
      )}
    </View>
  );

  return (
    <Screen edges={['top']}>
      {loading && items.length === 0 ? (
        <ScrollView showsVerticalScrollIndicator={false}>
          {renderHeader()}
          <Loading skeleton count={3} />
        </ScrollView>
      ) : error && items.length === 0 ? (
        <ScrollView showsVerticalScrollIndicator={false}>
          {renderHeader()}
          <ErrorView message={error} onRetry={reload} />
        </ScrollView>
      ) : (
        <FlatList
          data={items}
          keyExtractor={(item) => String(item.id)}
          ListHeaderComponent={renderHeader}
          contentContainerStyle={{ paddingBottom: 24 }}
          renderItem={({ item }) => (
            <View className="px-4">
              <PostCard
                post={item}
                isOwner={Boolean(user && user.id === item.user_id)}
                onPress={() => router.push(`/community/${item.id}`)}
                onPressAuthor={() => router.push(`/profile/${item.user_id}`)}
                onToggleLike={() => handleToggleLike(item)}
                onEdit={() => router.push(`/community/edit/${item.id}`)}
                onDelete={() => handleDeletePost(item)}
                onReport={() => {
                  if (requireAuth('/reports/create')) {
                    router.push(`/reports/create?target_type=post&target_id=${item.id}`);
                  }
                }}
              />
            </View>
          )}
          ListEmptyComponent={
            <EmptyState
              icon="chatbubbles-outline"
              title="Chưa có bài viết nào"
              subtitle="Hãy là người đầu tiên chia sẻ câu chuyện thú cưng của bạn."
              actionLabel="Tạo bài viết"
              onAction={() => {
                if (requireAuth('/community/create')) router.push('/community/create');
              }}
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
          showsVerticalScrollIndicator={false}
        />
      )}
    </Screen>
  );
}
