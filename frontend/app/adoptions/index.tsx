import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect } from 'expo-router';
import React, { useCallback, useRef, useState } from 'react';
import {
  ActivityIndicator,
  FlatList,
  Platform,
  Pressable,
  RefreshControl,
  ScrollView,
  TextInput as RNTextInput,
  View,
} from 'react-native';
import { AdoptionCard } from '@/components/adoptions/AdoptionCard';
import { EmptyState } from '@/components/feedback/EmptyState';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { Chip } from '@/components/ui/Chip';
import { useAuth } from '@/hooks/useAuth';
import { useDebouncedValue } from '@/hooks/useDebouncedValue';
import { usePagination } from '@/hooks/usePagination';
import { adoptionService } from '@/services/adoption.service';
import { colors } from '@/theme/colors';
import { AdoptionPost } from '@/types/models';
import { SPECIES_OPTIONS } from '@/utils/format';

const STATUS_FILTERS = [
  { value: '', label: 'Tất cả' },
  { value: 'available', label: 'Sẵn sàng' },
  { value: 'pending', label: 'Đang chờ' },
  { value: 'adopted', label: 'Đã nhận nuôi' },
];

export default function AdoptionsListScreen() {
  const { requireAuth } = useAuth();
  const [species, setSpecies] = useState('');
  const [status, setStatus] = useState('');
  const [searchQuery, setSearchQuery] = useState('');
  const debouncedQuery = useDebouncedValue(searchQuery, 300);
  const hasFocusedRef = useRef(false);

  const fetcher = useCallback(
    (page: number, perPage: number) =>
      adoptionService.getAdoptions({
        page,
        per_page: perPage,
        species: species || undefined,
        status: status || undefined,
        q: debouncedQuery.trim() || undefined,
      }),
    [species, status, debouncedQuery]
  );

  const { items, loading, refreshing, loadingMore, error, refresh, reload, loadMore } =
    usePagination<AdoptionPost>(fetcher, [species, status, debouncedQuery]);

  useFocusEffect(
    useCallback(() => {
      if (!hasFocusedRef.current) {
        hasFocusedRef.current = true;
        return;
      }
      void refresh();
    }, [refresh])
  );

  const renderFilters = () => (
    <View className="px-4 pb-3">
      <View className="mb-3 flex-row items-center rounded-2xl border border-slate-200 bg-surface px-3.5 h-11">
        <Ionicons name="search" size={17} color={colors.textMuted} />
        <RNTextInput
          value={searchQuery}
          onChangeText={setSearchQuery}
          placeholder="Tìm theo giống, tiêu đề..."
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

      <ScrollView horizontal showsHorizontalScrollIndicator={false} className="mb-2.5">
        <View className="flex-row items-center gap-2">
          <Chip label="Mọi loài" selected={species === ''} onPress={() => setSpecies('')} />
          {SPECIES_OPTIONS.map((sp) => (
            <Chip
              key={sp}
              label={sp}
              selected={species === sp}
              onPress={() => setSpecies(sp)}
            />
          ))}
        </View>
      </ScrollView>

      <ScrollView horizontal showsHorizontalScrollIndicator={false}>
        <View className="flex-row items-center gap-2">
          {STATUS_FILTERS.map((f) => (
            <Chip
              key={f.value || 'all'}
              label={f.label}
              selected={status === f.value}
              onPress={() => setStatus(f.value)}
            />
          ))}
        </View>
      </ScrollView>
    </View>
  );

  return (
    <Screen edges={['top', 'bottom']}>
      <Header
        title="Nhận nuôi thú cưng"
        right={
          <Pressable
            onPress={() => {
              if (requireAuth('/adoptions/create')) router.push('/adoptions/create');
            }}
            className="h-10 w-10 items-center justify-center rounded-full bg-brand"
          >
            <Ionicons name="add" size={22} color={colors.white} />
          </Pressable>
        }
      />

      <FlatList
        data={items}
        keyExtractor={(item) => String(item.id)}
        ListHeaderComponent={renderFilters()}
        keyboardShouldPersistTaps="handled"
        contentContainerStyle={{ paddingBottom: 24 }}
        renderItem={({ item, index }) => (
          <View className="px-4">
            <AdoptionCard
              post={item}
              index={index}
              variant="list"
              onPress={() => router.push(`/adoptions/${item.id}`)}
            />
          </View>
        )}
        ListEmptyComponent={
          loading ? (
            <Loading skeleton count={4} />
          ) : error ? (
            <ErrorView message={error} onRetry={reload} />
          ) : (
            <EmptyState
              title="Chưa có tin nhận nuôi"
              subtitle="Thử bỏ bộ lọc hoặc đăng tin mới."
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
