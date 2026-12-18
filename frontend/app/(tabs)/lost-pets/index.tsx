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
  Text,
  TextInput as RNTextInput,
  View,
} from 'react-native';
import { EmptyState } from '@/components/feedback/EmptyState';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { Screen } from '@/components/layout/Screen';
import { LostPetCard } from '@/components/lostPets/LostPetCard';
import { Chip } from '@/components/ui/Chip';
import { useAuth } from '@/hooks/useAuth';
import { useDebouncedValue } from '@/hooks/useDebouncedValue';
import { usePagination } from '@/hooks/usePagination';
import { lostPetService } from '@/services/lostPet.service';
import { colors } from '@/theme/colors';
import { LostPetReport } from '@/types/models';
import { SPECIES_OPTIONS } from '@/utils/format';

const STATUS_FILTERS = [
  { value: '', label: 'Tất cả' },
  { value: 'lost', label: 'Thất lạc' },
  { value: 'found', label: 'Đã tìm thấy' },
  { value: 'closed', label: 'Đã đóng' },
];

export default function LostPetsTabScreen() {
  const { requireAuth } = useAuth();
  const [status, setStatus] = useState('');
  const [species, setSpecies] = useState('');
  const [searchQuery, setSearchQuery] = useState('');
  const debouncedQuery = useDebouncedValue(searchQuery, 300);
  const hasFocusedRef = useRef(false);

  const fetcher = useCallback(
    (page: number, perPage: number) =>
      lostPetService.getLostPets({
        page,
        per_page: perPage,
        status: status || undefined,
        species: species || undefined,
        q: debouncedQuery.trim() || undefined,
      }),
    [status, species, debouncedQuery]
  );

  const { items, loading, refreshing, loadingMore, error, refresh, reload, loadMore } =
    usePagination<LostPetReport>(fetcher, [status, species, debouncedQuery]);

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
      <View className="flex-row items-center justify-between mb-3">
        <View className="flex-1 mr-2">
          <Text className="text-2xl font-extrabold text-navy">Thú cưng thất lạc</Text>
          <Text className="text-xs text-slate-sub">
            Hỗ trợ cộng đồng tìm lại bé đi lạc
          </Text>
        </View>
        <Pressable
          onPress={() => {
            if (requireAuth('/lost-pets/create')) router.push('/lost-pets/create');
          }}
          className="flex-row items-center rounded-full bg-brand px-4 py-2.5 active:opacity-85"
        >
          <Ionicons name="add" size={18} color={colors.white} />
          <Text className="ml-1 text-xs font-bold text-white">Báo mất</Text>
        </Pressable>
      </View>

      <View className="mb-3 flex-row items-center rounded-2xl border border-slate-200 bg-surface px-3.5 h-11">
        <Ionicons name="search" size={17} color={colors.textMuted} />
        <RNTextInput
          value={searchQuery}
          onChangeText={setSearchQuery}
          placeholder="Tìm theo tên giống, khu vực..."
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

      <ScrollView horizontal showsHorizontalScrollIndicator={false}>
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
            <LostPetCard
              report={item}
              onPress={() => router.push(`/lost-pets/${item.id}`)}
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
              icon="search-outline"
              title="Không có tin báo thất lạc"
              subtitle="Thử bỏ bộ lọc hoặc đăng tin mới nếu bạn đang tìm thú cưng."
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
