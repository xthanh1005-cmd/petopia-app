import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect } from 'expo-router';
import React, { useCallback, useEffect, useRef, useState } from 'react';
import {
  ActivityIndicator,
  FlatList,
  Pressable,
  RefreshControl,
  ScrollView,
  View,
} from 'react-native';
import { EmptyState } from '@/components/feedback/EmptyState';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { PetCard } from '@/components/pets/PetCard';
import { Chip } from '@/components/ui/Chip';
import { useAuth } from '@/hooks/useAuth';
import { usePagination } from '@/hooks/usePagination';
import { petService } from '@/services/pet.service';
import { colors } from '@/theme/colors';
import { Pet } from '@/types/models';
import { SPECIES_OPTIONS } from '@/utils/format';

export default function MyPetsScreen() {
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const [species, setSpecies] = useState('');
  const hasFocusedRef = useRef(false);

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth('/pets');
    }
  }, [isAuthenticated, isLoading, requireAuth]);

  const fetcher = useCallback(
    (page: number, perPage: number) =>
      petService.getMyPets({
        page,
        per_page: perPage,
        species: species || undefined,
      }),
    [species]
  );

  const { items, loading, refreshing, loadingMore, error, refresh, reload, loadMore } =
    usePagination<Pet>(fetcher, [species], { enabled: isAuthenticated });

  useFocusEffect(
    useCallback(() => {
      if (!hasFocusedRef.current) {
        hasFocusedRef.current = true;
        return;
      }
      if (isAuthenticated) void refresh();
    }, [isAuthenticated, refresh])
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
          <Chip label="Tất cả" selected={species === ''} onPress={() => setSpecies('')} />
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
    <Screen edges={['top', 'bottom']}>
      <Header
        title="Thú cưng của tôi"
        right={
          <Pressable
            onPress={() => router.push('/pets/create')}
            className="h-10 w-10 items-center justify-center rounded-full bg-brand"
          >
            <Ionicons name="add" size={22} color={colors.white} />
          </Pressable>
        }
      />

      {loading && items.length === 0 ? (
        <>
          {renderFilters()}
          <Loading skeleton columns={2} count={4} />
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
          numColumns={2}
          columnWrapperStyle={{ justifyContent: 'space-between', paddingHorizontal: 16 }}
          ListHeaderComponent={renderFilters}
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
              title="Bạn chưa có hồ sơ thú cưng"
              subtitle="Thêm hồ sơ cho bé để theo dõi tiêm phòng và nhật ký sức khỏe."
              actionLabel="Thêm thú cưng"
              onAction={() => router.push('/pets/create')}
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
