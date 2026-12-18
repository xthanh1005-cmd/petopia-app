import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect } from 'expo-router';
import React, { useCallback, useEffect, useRef, useState } from 'react';
import {
  ActivityIndicator,
  FlatList,
  Platform,
  Pressable,
  RefreshControl,
  ScrollView,
  Text,
  TextInput as RNTextInput,
  View,
} from 'react-native';
import { EmptyState } from '@/components/feedback/EmptyState';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { Screen } from '@/components/layout/Screen';
import { StoreCard } from '@/components/stores/StoreCard';
import { Chip } from '@/components/ui/Chip';
import { useDebouncedValue } from '@/hooks/useDebouncedValue';
import { usePagination } from '@/hooks/usePagination';
import { storeService } from '@/services/store.service';
import { colors } from '@/theme/colors';
import { PetStore, PetStoreCategory } from '@/types/models';

export default function StoresTabScreen() {
  const [categories, setCategories] = useState<PetStoreCategory[]>([]);
  const [categoryId, setCategoryId] = useState<number | null>(null);
  const [sort, setSort] = useState<'latest' | 'rating'>('latest');
  const [searchQuery, setSearchQuery] = useState('');
  const debouncedQuery = useDebouncedValue(searchQuery, 300);
  const hasFocusedRef = useRef(false);

  useEffect(() => {
    storeService.getCategories().then(setCategories).catch(() => {});
  }, []);

  const fetcher = useCallback(
    (page: number, perPage: number) =>
      storeService.getStores({
        page,
        per_page: perPage,
        category_id: categoryId ?? undefined,
        sort,
        q: debouncedQuery.trim() || undefined,
      }),
    [categoryId, sort, debouncedQuery]
  );

  const { items, loading, refreshing, loadingMore, error, refresh, reload, loadMore } =
    usePagination<PetStore>(fetcher, [categoryId, sort, debouncedQuery], { perPage: 20 });

  useFocusEffect(
    useCallback(() => {
      if (!hasFocusedRef.current) {
        hasFocusedRef.current = true;
        return;
      }
      void refresh();
    }, [refresh])
  );

  const renderHeader = () => (
    <View className="px-4 pt-2 pb-3">
      <Text className="text-2xl font-extrabold text-navy">Cửa hàng & Dịch vụ</Text>
      <Text className="text-xs text-slate-sub mb-3">
        Spa, phòng khám thú y và cửa hàng thú cưng uy tín gần bạn
      </Text>

      <View className="mb-3 flex-row items-center rounded-2xl border border-slate-200 bg-surface px-3.5 h-11">
        <Ionicons name="search" size={17} color={colors.textMuted} />
        <RNTextInput
          value={searchQuery}
          onChangeText={setSearchQuery}
          placeholder="Tìm cửa hàng, spa, phòng khám..."
          placeholderTextColor={colors.textMuted}
          style={
            Platform.OS === 'web'
              ? ({ outlineStyle: 'none', outlineWidth: 0, boxShadow: 'none' } as never)
              : undefined
          }
          className="ml-2 flex-1 text-sm text-navy"
        />
        {searchQuery ? (
          <Pressable onPress={() => setSearchQuery('')}>
            <Ionicons name="close-circle" size={17} color={colors.textMuted} />
          </Pressable>
        ) : null}
      </View>

      {categories.length > 0 && (
        <ScrollView horizontal showsHorizontalScrollIndicator={false} className="mb-2.5">
          <View className="flex-row items-center gap-2">
            <Chip
              label="Tất cả"
              selected={categoryId === null}
              onPress={() => setCategoryId(null)}
            />
            {categories.map((cat) => (
              <Chip
                key={cat.id}
                label={cat.name}
                selected={categoryId === cat.id}
                onPress={() => setCategoryId(cat.id)}
              />
            ))}
          </View>
        </ScrollView>
      )}

      <View className="flex-row items-center gap-2">
        <Chip
          label="Mới nhất"
          selected={sort === 'latest'}
          onPress={() => setSort('latest')}
        />
        <Chip
          label="Đánh giá cao"
          selected={sort === 'rating'}
          onPress={() => setSort('rating')}
          leftIcon={
            <Ionicons
              name="star"
              size={13}
              color={sort === 'rating' ? colors.white : colors.warmYellow}
            />
          }
        />
      </View>
    </View>
  );

  return (
    <Screen edges={['top']}>
      <FlatList
        data={items}
        keyExtractor={(item) => String(item.id)}
        ListHeaderComponent={renderHeader()}
        keyboardShouldPersistTaps="handled"
        contentContainerStyle={{ paddingBottom: 24 }}
        renderItem={({ item }) => (
          <View className="px-4">
            <StoreCard store={item} onPress={() => router.push(`/stores/${item.id}`)} />
          </View>
        )}
        ListEmptyComponent={
          loading ? (
            <Loading skeleton count={3} />
          ) : error ? (
            <ErrorView message={error} onRetry={reload} />
          ) : (
            <EmptyState
              icon="storefront-outline"
              title="Chưa tìm thấy cửa hàng"
              subtitle="Thử thay đổi từ khóa hoặc chọn danh mục khác."
            />
          )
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
    </Screen>
  );
}
