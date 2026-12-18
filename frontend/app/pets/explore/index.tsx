import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect, useLocalSearchParams } from 'expo-router';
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
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { PetCard } from '@/components/pets/PetCard';
import { Chip } from '@/components/ui/Chip';
import { useDebouncedValue } from '@/hooks/useDebouncedValue';
import { usePagination } from '@/hooks/usePagination';
import { petService } from '@/services/pet.service';
import { colors } from '@/theme/colors';
import { Pet } from '@/types/models';
import { SPECIES_OPTIONS } from '@/utils/format';

const PUBLIC_SPECIES_FILTERS = [
  ...SPECIES_OPTIONS.map((sp) => ({ value: sp, label: sp })),
  { value: 'Hamster,Sóc,Cá', label: 'Thú nhỏ & cá' },
];

export default function PublicPetsExploreScreen() {
  const params = useLocalSearchParams<{ species?: string; q?: string }>();
  const [species, setSpecies] = useState(typeof params.species === 'string' ? params.species : '');
  const [searchQuery, setSearchQuery] = useState(typeof params.q === 'string' ? params.q : '');
  const debouncedQuery = useDebouncedValue(searchQuery, 300);
  const hasFocusedRef = useRef(false);

  const fetcher = useCallback(
    (page: number, perPage: number) =>
      petService.getPublicPets({
        page,
        per_page: perPage,
        species: species || undefined,
        q: debouncedQuery.trim() || undefined,
      }),
    [species, debouncedQuery]
  );

  const { items, meta, loading, refreshing, loadingMore, error, refresh, reload, loadMore } =
    usePagination<Pet>(fetcher, [species, debouncedQuery], { perPage: 20 });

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
    <View className="pt-2 pb-3">
      <View className="mx-4 mb-3 flex-row items-center rounded-2xl border border-slate-200 bg-surface px-3.5 h-11">
        <Ionicons name="search" size={17} color={colors.textMuted} />
        <RNTextInput
          value={searchQuery}
          onChangeText={setSearchQuery}
          placeholder="Tìm theo tên, giống, màu lông..."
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

      <ScrollView
        horizontal
        showsHorizontalScrollIndicator={false}
        style={{ flexGrow: 0 }}
        contentContainerStyle={{ paddingHorizontal: 16 }}
      >
        <View className="flex-row items-center gap-2">
          <Chip label="Tất cả" selected={species === ''} onPress={() => setSpecies('')} />
          {PUBLIC_SPECIES_FILTERS.map((sp) => (
            <Chip
              key={sp.value}
              label={sp.label}
              selected={species === sp.value}
              onPress={() => setSpecies(sp.value)}
            />
          ))}
        </View>
      </ScrollView>
    </View>
  );

  return (
    <Screen edges={['top', 'bottom']}>
      <Header
        title="Cộng đồng thú cưng"
        subtitle={meta ? `${meta.total} thú cưng từ thành viên Petopia` : 'Khám phá hồ sơ thú cưng'}
      />

      {loading && items.length === 0 ? (
        <>
          {renderHeader()}
          <Loading skeleton columns={2} count={6} />
        </>
      ) : error && items.length === 0 ? (
        <>
          {renderHeader()}
          <ErrorView message={error} onRetry={reload} />
        </>
      ) : (
        <FlatList
          data={items}
          keyExtractor={(item) => String(item.id)}
          numColumns={2}
          columnWrapperStyle={{ justifyContent: 'space-between', paddingHorizontal: 16 }}
          ListHeaderComponent={renderHeader()}
          keyboardShouldPersistTaps="handled"
          contentContainerStyle={{ paddingBottom: 24 }}
          renderItem={({ item, index }) => (
            <PetCard
              pet={item}
              index={index}
              showStatus
              onPress={() => router.push(`/pets/${item.id}`)}
            />
          )}
          ListEmptyComponent={
            <EmptyState
              icon="paw-outline"
              title="Không tìm thấy thú cưng"
              subtitle="Thử thay đổi từ khóa hoặc chọn loài khác."
              actionLabel={species || searchQuery ? 'Xóa bộ lọc' : undefined}
              onAction={
                species || searchQuery
                  ? () => {
                      setSpecies('');
                      setSearchQuery('');
                    }
                  : undefined
              }
            />
          }
          ListFooterComponent={
            loadingMore ? (
              <View className="py-4 items-center">
                <ActivityIndicator size="small" color={colors.primary} />
              </View>
            ) : (
              <View className="h-4" />
            )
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
