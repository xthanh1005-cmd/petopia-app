import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect } from 'expo-router';
import React, { useCallback, useEffect, useRef, useState } from 'react';
import {
  ActivityIndicator,
  Image,
  ImageSourcePropType,
  Platform,
  Pressable,
  ScrollView,
  Text,
  TextInput as RNTextInput,
  View,
} from 'react-native';
import { Screen } from '@/components/layout/Screen';
import { SectionHeader } from '@/components/layout/SectionHeader';
import { useAuth } from '@/hooks/useAuth';
import { useDebouncedValue } from '@/hooks/useDebouncedValue';
import { petService } from '@/services/pet.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { Pet } from '@/types/models';
import { resolveImageUrl } from '@/utils/format';

interface SpeciesGroup {
  id: string;
  title: string;
  subtitle: string;
  species: string;
  image: ImageSourcePropType;
  bgClass: string;
  wide?: boolean;
}

const SPECIES_GROUPS: SpeciesGroup[] = [
  {
    id: 'dog',
    title: 'Chó',
    subtitle: 'Trung thành, năng động & thân thiện',
    species: 'Chó',
    image: require('../../../assets/images/pet/Chó Corgi.jpg'),
    bgClass: 'bg-pastel-yellow',
  },
  {
    id: 'cat',
    title: 'Mèo',
    subtitle: 'Dịu dàng, tinh tế & độc lập',
    species: 'Mèo',
    image: require('../../../assets/images/pet/Mèo Anh Lông Ngắn.jpg'),
    bgClass: 'bg-pastel-blue',
  },
  {
    id: 'bird',
    title: 'Chim cảnh',
    subtitle: 'Rực rỡ, thông minh & vui tai',
    species: 'Chim',
    image: require('../../../assets/images/pet/Vẹt Sun Conure.jpg'),
    bgClass: 'bg-pastel-green',
  },
  {
    id: 'rabbit',
    title: 'Thỏ',
    subtitle: 'Hiền lành, mềm mượt & dễ thương',
    species: 'Thỏ',
    image: require('../../../assets/images/pet/Thỏ Tai Cụp.jpg'),
    bgClass: 'bg-pastel-pink',
  },
  {
    id: 'small-fish',
    title: 'Thú nhỏ & cá',
    subtitle: 'Hamster, sóc cảnh & cá thủy sinh',
    species: 'Hamster,Sóc,Cá',
    image: require('../../../assets/images/pet/Hamter Teddy Bear.jpg'),
    bgClass: 'bg-pastel-yellow',
    wide: true,
  },
];

interface TopicItem {
  id: string;
  title: string;
  subtitle: string;
  icon: keyof typeof Ionicons.glyphMap;
  iconBgClass: string;
  iconColor: string;
  onPress: () => void;
}

export default function ExploreScreen() {
  const { unreadNotifications, requireAuth } = useAuth();
  const [selectedGroupId, setSelectedGroupId] = useState<string | null>(null);
  const [searchQuery, setSearchQuery] = useState('');
  const [searchFocused, setSearchFocused] = useState(false);
  const debouncedQuery = useDebouncedValue(searchQuery, 300);

  const [pets, setPets] = useState<Pet[]>([]);
  const [petsLoading, setPetsLoading] = useState(true);
  const [petsError, setPetsError] = useState<string | null>(null);
  const [refreshing, setRefreshing] = useState(false);

  const reqIdRef = useRef(0);
  const hasFocusedRef = useRef(false);

  const activeGroup = SPECIES_GROUPS.find((g) => g.id === selectedGroupId) ?? null;

  const loadPets = useCallback(
    async (isRefresh = false) => {
      const reqId = ++reqIdRef.current;
      if (isRefresh) {
        setRefreshing(true);
      } else {
        setPetsLoading(true);
      }
      setPetsError(null);

      try {
        const res = await petService.getPublicPets({
          per_page: 12,
          sort: 'latest',
          species: activeGroup?.species,
          q: debouncedQuery.trim() || undefined,
        });
        if (reqId !== reqIdRef.current) return;
        setPets(res.data);
      } catch {
        if (reqId !== reqIdRef.current) return;
        setPetsError('Không thể tải hồ sơ thú cưng. Vui lòng thử lại.');
      } finally {
        if (reqId === reqIdRef.current) {
          setPetsLoading(false);
          setRefreshing(false);
        }
      }
    },
    [activeGroup?.species, debouncedQuery]
  );

  useEffect(() => {
    void loadPets(false);
  }, [loadPets]);

  useFocusEffect(
    useCallback(() => {
      if (!hasFocusedRef.current) {
        hasFocusedRef.current = true;
        return;
      }
      void loadPets(false);
    }, [loadPets])
  );

  const handleToggleGroup = (groupId: string) => {
    setSelectedGroupId((prev) => (prev === groupId ? null : groupId));
  };

  const handleClearFilters = () => {
    setSelectedGroupId(null);
    setSearchQuery('');
  };

  const handleViewAllPets = () => {
    const params: Record<string, string> = {};
    if (activeGroup?.species) params.species = activeGroup.species;
    if (debouncedQuery.trim()) params.q = debouncedQuery.trim();

    if (Object.keys(params).length > 0) {
      router.push({ pathname: '/pets/explore', params });
    } else {
      router.push('/pets/explore');
    }
  };

  const gridGroups = SPECIES_GROUPS.filter((g) => !g.wide);
  const wideGroup = SPECIES_GROUPS.find((g) => g.wide);

  const topics: TopicItem[] = [
    {
      id: 'adoptions',
      title: 'Nhận nuôi',
      subtitle: 'Tìm mái ấm mới cho các bé đang chờ chủ thương',
      icon: 'heart-outline',
      iconBgClass: 'bg-pastel-pink',
      iconColor: colors.heart,
      onPress: () => router.push('/adoptions'),
    },
    {
      id: 'lost-pets',
      title: 'Thú cưng thất lạc',
      subtitle: 'Theo dõi và hỗ trợ cộng đồng tìm bé đi lạc',
      icon: 'search-outline',
      iconBgClass: 'bg-pastel-yellow',
      iconColor: colors.warning,
      onPress: () => router.push('/(tabs)/lost-pets'),
    },
    {
      id: 'health',
      title: 'Chăm sóc sức khỏe',
      subtitle: 'Lịch nhắc tiêm phòng, tẩy giun & chăm sóc định kỳ',
      icon: 'medkit-outline',
      iconBgClass: 'bg-pastel-green',
      iconColor: colors.success,
      onPress: () => {
        if (requireAuth('/health/reminders')) {
          router.push('/health/reminders');
        }
      },
    },
  ];

  const hasActiveFilter = Boolean(activeGroup || debouncedQuery.trim());

  return (
    <Screen
      scroll
      edges={['top']}
      refreshing={refreshing}
      onRefresh={() => void loadPets(true)}
    >
      <View className="px-4 pt-3">
        {/* 1. Tiêu đề trang */}
        <View className="mb-6 flex-row items-start justify-between gap-3">
          <View className="flex-1">
            <Text className="text-[28px] font-extrabold tracking-tight text-navy">
              Khám phá
            </Text>
            <Text className="mt-1 text-[13px] leading-5 text-slate-sub">
              Tìm hiểu thêm về thế giới của những người bạn nhỏ.
            </Text>
          </View>

          <View className="flex-row items-center gap-2 pt-0.5">
            <Pressable
              onPress={() => {
                if (requireAuth('/chat')) router.push('/chat');
              }}
              accessibilityRole="button"
              accessibilityLabel="Tin nhắn"
              style={shadows.soft}
              className="h-11 w-11 items-center justify-center rounded-full border border-slate-100 bg-white active:opacity-80"
            >
              <Ionicons name="chatbubble-ellipses-outline" size={20} color={colors.textPrimary} />
            </Pressable>

            <Pressable
              onPress={() => {
                if (requireAuth('/notifications')) router.push('/notifications');
              }}
              accessibilityRole="button"
              accessibilityLabel="Thông báo"
              style={shadows.soft}
              className="relative h-11 w-11 items-center justify-center rounded-full border border-slate-100 bg-white active:opacity-80"
            >
              <Ionicons name="notifications-outline" size={20} color={colors.textPrimary} />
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

        {/* 2. Tìm kiếm */}
        <View
          className={`mb-6 min-h-[48px] flex-row items-center rounded-2xl border bg-surface pl-3.5 pr-1 ${
            searchFocused ? 'border-brand bg-white' : 'border-slate-200'
          }`}
        >
          <Ionicons
            name="search"
            size={18}
            color={searchFocused ? colors.primary : colors.textSecondary}
          />
          <RNTextInput
            value={searchQuery}
            onChangeText={setSearchQuery}
            onFocus={() => setSearchFocused(true)}
            onBlur={() => setSearchFocused(false)}
            placeholder="Tìm tên thú cưng hoặc giống..."
            placeholderTextColor={colors.textMuted}
            returnKeyType="search"
            style={
              Platform.OS === 'web'
                ? ({ outlineStyle: 'none', outlineWidth: 0, boxShadow: 'none' } as never)
                : undefined
            }
            className="ml-2.5 flex-1 py-2.5 text-sm text-navy"
          />
          {searchQuery.length > 0 ? (
            <Pressable
              onPress={() => setSearchQuery('')}
              accessibilityRole="button"
              accessibilityLabel="Xóa từ khóa tìm kiếm"
              className="min-h-[44px] min-w-[44px] items-center justify-center active:opacity-70"
            >
              <Ionicons name="close-circle" size={19} color={colors.textMuted} />
            </Pressable>
          ) : null}
        </View>

        {/* 3. Khám phá theo loài */}
        <View className="mb-6">
          <View className="mb-3 flex-row items-center justify-between">
            <Text className="text-[18px] font-bold text-navy">Khám phá theo loài</Text>
            {activeGroup && (
              <Pressable
                onPress={() => setSelectedGroupId(null)}
                accessibilityRole="button"
                accessibilityLabel="Bỏ lọc theo loài"
                className="min-h-[44px] justify-center px-2 active:opacity-75"
              >
                <Text className="text-[13px] font-semibold text-brand">Bỏ lọc</Text>
              </Pressable>
            )}
          </View>

          <View className="flex-row flex-wrap justify-between">
            {gridGroups.map((group) => {
              const isSelected = selectedGroupId === group.id;
              return (
                <Pressable
                  key={group.id}
                  onPress={() => handleToggleGroup(group.id)}
                  accessibilityRole="button"
                  accessibilityState={{ selected: isSelected }}
                  style={shadows.soft}
                  className={`mb-3 w-[48.2%] rounded-[20px] p-3 border-2 active:opacity-90 ${
                    group.bgClass
                  } ${isSelected ? 'border-brand' : 'border-transparent'}`}
                >
                  <View className="relative mb-2.5 h-28 w-full overflow-hidden rounded-[15px] bg-white/80">
                    <Image source={group.image} className="h-full w-full" resizeMode="cover" />
                    {isSelected && (
                      <View className="absolute right-2 top-2 h-6 w-6 items-center justify-center rounded-full bg-brand">
                        <Ionicons name="checkmark" size={14} color={colors.white} />
                      </View>
                    )}
                  </View>
                  <View className="flex-row items-center justify-between gap-1">
                    <Text className="text-[15px] font-bold text-navy flex-1" numberOfLines={1}>
                      {group.title}
                    </Text>
                  </View>
                  <Text className="mt-0.5 text-[11px] leading-4 text-slate-sub" numberOfLines={2}>
                    {group.subtitle}
                  </Text>
                </Pressable>
              );
            })}
          </View>

          {wideGroup && (
            <Pressable
              onPress={() => handleToggleGroup(wideGroup.id)}
              accessibilityRole="button"
              accessibilityState={{ selected: selectedGroupId === wideGroup.id }}
              style={shadows.soft}
              className={`flex-row items-center rounded-[20px] p-3 border-2 active:opacity-90 ${
                wideGroup.bgClass
              } ${selectedGroupId === wideGroup.id ? 'border-brand' : 'border-transparent'}`}
            >
              <View className="relative h-20 w-24 overflow-hidden rounded-[15px] bg-white/80 mr-3.5">
                <Image source={wideGroup.image} className="h-full w-full" resizeMode="cover" />
              </View>
              <View className="flex-1 pr-2">
                <Text className="text-[15px] font-bold text-navy" numberOfLines={1}>
                  {wideGroup.title}
                </Text>
                <Text className="mt-0.5 text-[12px] leading-4 text-slate-sub" numberOfLines={2}>
                  {wideGroup.subtitle}
                </Text>
              </View>
              {selectedGroupId === wideGroup.id ? (
                <View className="h-7 w-7 items-center justify-center rounded-full bg-brand">
                  <Ionicons name="checkmark" size={16} color={colors.white} />
                </View>
              ) : (
                <Ionicons name="chevron-forward" size={18} color={colors.textSecondary} />
              )}
            </Pressable>
          )}
        </View>
      </View>

      {/* 4. Hồ sơ thú cưng */}
      <View className="mb-6">
        <View className="px-4">
          <SectionHeader
            title={activeGroup ? `Hồ sơ thú cưng · ${activeGroup.title}` : 'Hồ sơ thú cưng'}
            actionLabel="Xem tất cả"
            onAction={handleViewAllPets}
          />
        </View>

        {petsLoading && pets.length === 0 ? (
          <View className="px-4 py-8 items-center justify-center">
            <ActivityIndicator size="small" color={colors.primary} />
          </View>
        ) : petsError ? (
          <View className="mx-4 rounded-[20px] bg-surface border border-slate-100 p-4 items-center">
            <Text className="text-xs text-slate-sub text-center">{petsError}</Text>
            <Pressable
              onPress={() => void loadPets(false)}
              accessibilityRole="button"
              className="mt-3 min-h-[44px] justify-center rounded-full bg-brand px-5 active:opacity-85"
            >
              <Text className="text-xs font-bold text-white">Thử lại</Text>
            </Pressable>
          </View>
        ) : pets.length > 0 ? (
          <View className="relative">
            <ScrollView
              horizontal
              showsHorizontalScrollIndicator={false}
              contentContainerStyle={{ paddingHorizontal: 16, gap: 12, paddingBottom: 4 }}
            >
              {pets.map((pet) => {
                const petImage = resolveImageUrl(pet.avatar || pet.images?.[0]?.image_url);
                return (
                  <Pressable
                    key={pet.id}
                    onPress={() => router.push(`/pets/${pet.id}`)}
                    accessibilityRole="button"
                    accessibilityLabel={`${pet.name}, ${pet.breed || pet.species}`}
                    style={shadows.soft}
                    className="w-[160px] rounded-[20px] border border-slate-100 bg-white p-2.5 active:opacity-90"
                  >
                    <View className="mb-2.5 h-[136px] w-full overflow-hidden rounded-[15px] bg-surface-muted">
                      {petImage ? (
                        <Image
                          source={{ uri: petImage }}
                          className="h-full w-full"
                          resizeMode="cover"
                        />
                      ) : (
                        <View className="flex-1 items-center justify-center">
                          <Ionicons name="paw" size={32} color={colors.warmYellow} />
                        </View>
                      )}
                    </View>
                    <Text className="text-[14px] font-bold text-navy" numberOfLines={1}>
                      {pet.name}
                    </Text>
                    <Text className="mt-0.5 text-[12px] text-slate-sub" numberOfLines={1}>
                      {pet.breed || pet.species}
                    </Text>
                  </Pressable>
                );
              })}
            </ScrollView>
          </View>
        ) : (
          <View className="mx-4 rounded-[20px] bg-surface border border-slate-100 p-5 items-center">
            <Ionicons name="paw-outline" size={26} color={colors.textMuted} />
            <Text className="mt-2 text-sm font-bold text-navy text-center">
              Không có hồ sơ thú cưng phù hợp
            </Text>
            <Text className="mt-1 text-xs text-slate-sub text-center leading-4">
              {hasActiveFilter
                ? 'Hãy thử chọn một loài khác hoặc xóa bộ lọc hiện tại để xem thêm hồ sơ.'
                : 'Kéo xuống để làm mới danh sách hồ sơ thú cưng.'}
            </Text>
            {hasActiveFilter && (
              <Pressable
                onPress={handleClearFilters}
                accessibilityRole="button"
                className="mt-3 min-h-[44px] justify-center rounded-full bg-brand-light px-5 active:opacity-85"
              >
                <Text className="text-xs font-bold text-brand">Xóa bộ lọc</Text>
              </Pressable>
            )}
          </View>
        )}
      </View>

      {/* 5. Chủ đề khám phá */}
      <View className="px-4 pb-2">
        <Text className="mb-3 text-[18px] font-bold text-navy">Chủ đề khám phá</Text>
        <View className="gap-2.5">
          {topics.map((topic) => (
            <Pressable
              key={topic.id}
              onPress={topic.onPress}
              accessibilityRole="button"
              style={shadows.soft}
              className="min-h-[68px] flex-row items-center rounded-[20px] border border-slate-100 bg-surface px-3.5 py-3 active:opacity-85"
            >
              <View
                className={`mr-3.5 h-11 w-11 items-center justify-center rounded-2xl ${topic.iconBgClass}`}
              >
                <Ionicons name={topic.icon} size={21} color={topic.iconColor} />
              </View>
              <View className="flex-1 mr-2">
                <Text className="text-[15px] font-bold text-navy" numberOfLines={1}>
                  {topic.title}
                </Text>
                <Text className="mt-0.5 text-xs text-slate-sub" numberOfLines={1}>
                  {topic.subtitle}
                </Text>
              </View>
              <Ionicons name="chevron-forward" size={18} color={colors.textMuted} />
            </Pressable>
          ))}
        </View>
      </View>
    </Screen>
  );
}
