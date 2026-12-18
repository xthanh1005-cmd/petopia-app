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
import { AdoptionCard } from '@/components/adoptions/AdoptionCard';
import { EmptyState } from '@/components/feedback/EmptyState';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { Screen } from '@/components/layout/Screen';
import { SectionHeader } from '@/components/layout/SectionHeader';
import { Chip } from '@/components/ui/Chip';
import { useAuth } from '@/hooks/useAuth';
import { useDebouncedValue } from '@/hooks/useDebouncedValue';
import { usePagination } from '@/hooks/usePagination';
import { adoptionService } from '@/services/adoption.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { AdoptionPost } from '@/types/models';
import { SPECIES_OPTIONS } from '@/utils/format';

export default function ExploreScreen() {
  const { user, unreadNotifications, requireAuth } = useAuth();
  const [selectedSpecies, setSelectedSpecies] = useState<string>('');
  const [searchOpen, setSearchOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const debouncedQuery = useDebouncedValue(searchQuery, 300);
  const hasFocusedRef = useRef(false);

  const fetcher = useCallback(
    (page: number, perPage: number) =>
      adoptionService.getAdoptions({
        page,
        per_page: perPage,
        species: selectedSpecies || undefined,
        q: debouncedQuery.trim() || undefined,
      }),
    [selectedSpecies, debouncedQuery]
  );

  const {
    items,
    loading,
    refreshing,
    loadingMore,
    error,
    refresh,
    reload,
    loadMore,
  } = usePagination<AdoptionPost>(fetcher, [selectedSpecies, debouncedQuery], { perPage: 10 });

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
    <View className="pb-2">
      {/* Top Location + Search / Chat / Notification */}
      <View className="flex-row items-center justify-between px-4 pt-2 pb-3">
        <View className="flex-1 mr-2">
          <Text className="text-[11px] font-medium text-slate-sub">Vị trí của bạn</Text>
          <View className="flex-row items-center mt-0.5">
            <Ionicons name="location" size={16} color={colors.primary} />
            <Text className="ml-1 text-[15px] font-bold text-navy" numberOfLines={1}>
              {user?.address || 'TP. Hồ Chí Minh, Việt Nam'}
            </Text>
          </View>
        </View>

        <View className="flex-row items-center gap-2">
          <Pressable
            onPress={() => {
              setSearchOpen((prev) => {
                if (prev) setSearchQuery('');
                return !prev;
              });
            }}
            style={shadows.soft}
            className="h-10 w-10 items-center justify-center rounded-full bg-white border border-slate-100"
          >
            <Ionicons
              name={searchOpen ? 'close' : 'search-outline'}
              size={19}
              color={colors.textPrimary}
            />
          </Pressable>

          <Pressable
            onPress={() => {
              if (requireAuth('/chat')) router.push('/chat');
            }}
            style={shadows.soft}
            className="h-10 w-10 items-center justify-center rounded-full bg-white border border-slate-100"
          >
            <Ionicons name="chatbubble-ellipses-outline" size={19} color={colors.textPrimary} />
          </Pressable>

          <Pressable
            onPress={() => {
              if (requireAuth('/notifications')) router.push('/notifications');
            }}
            style={shadows.soft}
            className="relative h-10 w-10 items-center justify-center rounded-full bg-white border border-slate-100"
          >
            <Ionicons name="notifications-outline" size={19} color={colors.textPrimary} />
            {unreadNotifications > 0 && (
              <View className="absolute -right-0.5 -top-0.5 min-w-[18px] h-[18px] items-center justify-center rounded-full bg-heart px-1">
                <Text className="text-[10px] font-bold text-white">
                  {unreadNotifications > 9 ? '9+' : unreadNotifications}
                </Text>
              </View>
            )}
          </Pressable>
        </View>
      </View>

      {searchOpen && (
        <View className="mx-4 mb-3 flex-row items-center rounded-2xl border border-slate-200 bg-surface px-3.5 h-11">
          <Ionicons name="search" size={17} color={colors.textMuted} />
          <RNTextInput
            value={searchQuery}
            onChangeText={setSearchQuery}
            placeholder="Tìm bé chó, mèo nhận nuôi..."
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
      )}

      {/* Community Blue Banner */}
      <View className="mx-4 mb-5 relative overflow-hidden rounded-[26px] bg-brand p-5">
        <View className="absolute -right-6 -top-8 h-32 w-32 rounded-full bg-cover-circle/40" />
        <View className="absolute right-8 -bottom-10 h-24 w-24 rounded-full bg-cover-circle/30" />

        <View className="flex-row items-center justify-between">
          <View className="flex-1 pr-3">
            <Text className="text-[17px] font-extrabold text-white leading-6">
              Tham gia cộng đồng{'\n'}yêu thú cưng Petopia
            </Text>
            <Text className="mt-1 text-xs text-blue-100">
              Chia sẻ kinh nghiệm, tìm mái ấm và chăm sóc bé yêu mỗi ngày.
            </Text>
            <Pressable
              onPress={() => router.push('/(tabs)/community')}
              className="mt-3.5 self-start rounded-full bg-warm-yellow px-4 py-2 active:opacity-85"
            >
              <Text className="text-xs font-bold text-white">Khám phá ngay</Text>
            </Pressable>
          </View>
          <View className="h-16 w-16 items-center justify-center rounded-full bg-white/20">
            <Ionicons name="paw" size={34} color={colors.white} />
          </View>
        </View>
      </View>

      {/* Categories */}
      <View className="px-4 mb-4">
        <SectionHeader
          title="Danh mục"
          actionLabel="Đăng tin"
          onAction={() => {
            if (requireAuth('/adoptions/create')) router.push('/adoptions/create');
          }}
        />
        <ScrollView horizontal showsHorizontalScrollIndicator={false}>
          <View className="flex-row items-center gap-2">
            <Chip
              label="Tất cả"
              selected={selectedSpecies === ''}
              onPress={() => setSelectedSpecies('')}
            />
            {SPECIES_OPTIONS.map((sp) => (
              <Chip
                key={sp}
                label={sp}
                selected={selectedSpecies === sp}
                onPress={() => setSelectedSpecies(sp)}
              />
            ))}
          </View>
        </ScrollView>
      </View>

      {/* Adopt Pet Header */}
      <View className="px-4">
        <SectionHeader
          title="Nhận nuôi thú cưng"
          actionLabel="Xem tất cả"
          onAction={() => router.push('/adoptions')}
        />
      </View>
    </View>
  );

  return (
    <Screen edges={['top']}>
      <FlatList
        data={items}
        keyExtractor={(item) => String(item.id)}
        numColumns={2}
        columnWrapperStyle={{ justifyContent: 'space-between', paddingHorizontal: 16 }}
        ListHeaderComponent={renderHeader()}
        keyboardShouldPersistTaps="handled"
        renderItem={({ item, index }) => (
          <AdoptionCard
            post={item}
            index={index}
            variant="grid"
            onPress={() => router.push(`/adoptions/${item.id}`)}
          />
        )}
        ListEmptyComponent={
          loading ? (
            <Loading skeleton columns={2} count={4} />
          ) : error ? (
            <ErrorView message={error} onRetry={reload} />
          ) : (
            <EmptyState
              title="Chưa có tin nhận nuôi phù hợp"
              subtitle="Thử chọn danh mục khác hoặc đăng tin tìm chủ cho bé thú cưng."
              actionLabel="Xem tất cả tin"
              onAction={() => {
                setSelectedSpecies('');
                setSearchQuery('');
              }}
            />
          )
        }
        ListFooterComponent={
          loadingMore ? (
            <View className="py-4 items-center">
              <ActivityIndicator size="small" color={colors.primary} />
            </View>
          ) : (
            <View className="h-6" />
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
    </Screen>
  );
}
