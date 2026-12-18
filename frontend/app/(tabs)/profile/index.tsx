import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect } from 'expo-router';
import React, { useCallback, useState } from 'react';
import { Image, Pressable, Text, View } from 'react-native';
import { Loading } from '@/components/feedback/Loading';
import { Screen } from '@/components/layout/Screen';
import { SectionHeader } from '@/components/layout/SectionHeader';
import { StoreCard } from '@/components/stores/StoreCard';
import { Avatar } from '@/components/ui/Avatar';
import { Button } from '@/components/ui/Button';
import { useAuth } from '@/hooks/useAuth';
import { storeService } from '@/services/store.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { PetStore } from '@/types/models';

export default function ProfileTabScreen() {
  const { user, isLoading, isAuthenticated, unreadNotifications, refreshUser, refreshUnreadCount } =
    useAuth();
  const [myStores, setMyStores] = useState<PetStore[]>([]);
  const [refreshing, setRefreshing] = useState(false);

  const loadData = useCallback(async () => {
    if (!isAuthenticated) {
      setMyStores([]);
      return;
    }
    try {
      const [, storesRes] = await Promise.all([
        refreshUser(),
        storeService.getMyStores({ per_page: 5 }).catch(() => null),
        refreshUnreadCount(),
      ]);
      if (storesRes) {
        setMyStores(storesRes.data);
      }
    } catch {
      // Ignore profile background refresh error
    }
  }, [isAuthenticated, refreshUser, refreshUnreadCount]);

  useFocusEffect(
    useCallback(() => {
      void loadData();
    }, [loadData])
  );

  const handleRefresh = async () => {
    setRefreshing(true);
    await loadData();
    setRefreshing(false);
  };

  if (isLoading) {
    return (
      <Screen edges={['top']}>
        <Loading />
      </Screen>
    );
  }

  if (!isAuthenticated || !user) {
    return (
      <Screen padded edges={['top']} className="justify-center">
        <View className="items-center rounded-[32px] bg-pastel-blue/60 p-7">
          <View style={{ width: 72, height: 72, borderRadius: 36, overflow: 'hidden', marginBottom: 16 }}>
            <Image
              source={require('../../../assets/logo.png')}
              style={{ width: 72, height: 72, borderRadius: 36, transform: [{ scale: 1.12 }] }}
              resizeMode="cover"
            />
          </View>
          <Text className="text-xl font-extrabold text-navy text-center">
            Đăng nhập vào Petopia
          </Text>
          <Text className="mt-2 text-sm text-slate-sub text-center leading-5 mb-6">
            Quản lý hồ sơ thú cưng, lịch nhắc sức khỏe, đơn nhận nuôi và cửa hàng của bạn.
          </Text>
          <Button title="Đăng nhập" onPress={() => router.push('/(auth)/login')} />
          <View className="mt-3 w-full">
            <Button
              title="Tạo tài khoản mới"
              variant="outline"
              onPress={() => router.push('/(auth)/register')}
            />
          </View>
        </View>
      </Screen>
    );
  }

  const shortcuts: {
    title: string;
    subtitle: string;
    icon: keyof typeof Ionicons.glyphMap;
    bg: string;
    iconColor: string;
    route: string;
    badge?: number;
  }[] = [
    {
      title: 'Thú cưng của tôi',
      subtitle: 'Hồ sơ, thư viện ảnh & sổ sức khỏe',
      icon: 'paw',
      bg: 'bg-pastel-yellow',
      iconColor: colors.warmYellow,
      route: '/pets',
    },
    {
      title: 'Nhắc lịch chăm sóc',
      subtitle: 'Tiêm phòng, tẩy giun, tắm spa',
      icon: 'alarm-outline',
      bg: 'bg-pastel-green',
      iconColor: colors.success,
      route: '/health/reminders',
    },
    {
      title: 'Yêu cầu nhận nuôi của tôi',
      subtitle: 'Theo dõi trạng thái đơn đã gửi',
      icon: 'heart-outline',
      bg: 'bg-pastel-pink',
      iconColor: colors.heart,
      route: '/my-adoptions',
    },
    {
      title: 'Đăng tin cho nhận nuôi',
      subtitle: 'Tìm chủ mới yêu thương cho bé',
      icon: 'add-circle-outline',
      bg: 'bg-pastel-blue',
      iconColor: colors.primary,
      route: '/adoptions/create',
    },
    {
      title: 'Tin nhắn',
      subtitle: 'Hội thoại với cộng đồng & cửa hàng',
      icon: 'chatbubbles-outline',
      bg: 'bg-pastel-blue',
      iconColor: colors.primary,
      route: '/chat',
    },
    {
      title: 'Thông báo',
      subtitle: 'Cập nhật bình luận, lượt thích & đơn',
      icon: 'notifications-outline',
      bg: 'bg-pastel-yellow',
      iconColor: colors.warmYellow,
      route: '/notifications',
      badge: unreadNotifications,
    },
    {
      title: 'Báo cáo vi phạm',
      subtitle: 'Lịch sử báo cáo đã gửi',
      icon: 'flag-outline',
      bg: 'bg-surface-muted',
      iconColor: colors.textSecondary,
      route: '/reports',
    },
    {
      title: 'Cài đặt tài khoản',
      subtitle: 'Đổi mật khẩu, thông tin & đăng xuất',
      icon: 'settings-outline',
      bg: 'bg-surface-muted',
      iconColor: colors.textPrimary,
      route: '/settings',
    },
  ];

  const isStoreOwner = user.role?.slug === 'store_owner' || myStores.length > 0;

  return (
    <Screen scroll padded edges={['top']} refreshing={refreshing} onRefresh={handleRefresh}>
      {/* Profile Hero */}
      <View
        style={shadows.card}
        className="mt-3 mb-5 rounded-[28px] bg-white p-5 border border-slate-100"
      >
        <View className="flex-row items-center">
          <Avatar uri={user.avatar} name={user.full_name} size={64} />
          <View className="ml-3.5 flex-1">
            <Text className="text-lg font-extrabold text-navy leading-6" numberOfLines={2}>
              {user.full_name}
            </Text>
            <View className="mt-1 self-start rounded-full bg-pastel-blue px-3 py-1">
              <Text className="text-xs font-bold text-brand">
                {user.role?.name || 'Thành viên Petopia'}
              </Text>
            </View>
            <Text className="mt-1.5 text-xs text-slate-sub" numberOfLines={1}>
              {user.email}
            </Text>
          </View>
        </View>

        <View className="mt-5 flex-row justify-between rounded-2xl bg-surface p-3">
          <View className="items-center flex-1">
            <Text className="text-base font-extrabold text-navy">{user.pets_count ?? 0}</Text>
            <Text className="text-[11px] text-slate-sub">Thú cưng</Text>
          </View>
          <View className="items-center flex-1 border-l border-slate-200">
            <Text className="text-base font-extrabold text-navy">{user.posts_count ?? 0}</Text>
            <Text className="text-[11px] text-slate-sub">Bài viết</Text>
          </View>
          <View className="items-center flex-1 border-l border-slate-200">
            <Text className="text-base font-extrabold text-navy">{user.followers_count ?? 0}</Text>
            <Text className="text-[11px] text-slate-sub">Theo dõi</Text>
          </View>
          <View className="items-center flex-1 border-l border-slate-200">
            <Text className="text-base font-extrabold text-navy">{user.following_count ?? 0}</Text>
            <Text className="text-[11px] text-slate-sub">Đang theo</Text>
          </View>
        </View>

        <View className="mt-4 flex-row gap-2.5">
          <View className="flex-1">
            <Button
              title="Sửa hồ sơ"
              size="sm"
              onPress={() => router.push('/profile/edit')}
            />
          </View>
          <View className="flex-1">
            <Button
              title="Trang công khai"
              variant="outline"
              size="sm"
              onPress={() => router.push(`/profile/${user.id}`)}
            />
          </View>
        </View>
      </View>

      {/* Store Owner Management Section */}
      <View className="mb-5">
        <SectionHeader
          title="Cửa hàng của tôi"
          actionLabel="+ Tạo cửa hàng"
          onAction={() => router.push('/stores/create')}
        />
        {myStores.length > 0 ? (
          myStores.map((store) => (
            <StoreCard
              key={store.id}
              store={store}
              showStatus
              onPress={() => router.push(`/stores/${store.id}`)}
            />
          ))
        ) : isStoreOwner ? (
          <View className="rounded-3xl bg-pastel-blue/50 p-4">
            <Text className="text-sm font-semibold text-navy">
              Bạn chưa có cửa hàng nào.
            </Text>
            <Text className="mt-1 text-xs text-slate-sub mb-3">
              Đăng ký cửa hàng thú cưng, spa hoặc phòng khám của bạn ngay.
            </Text>
            <Button
              title="Đăng ký cửa hàng"
              size="sm"
              fullWidth={false}
              onPress={() => router.push('/stores/create')}
            />
          </View>
        ) : (
          <Pressable
            onPress={() => router.push('/stores/create')}
            className="flex-row items-center justify-between rounded-2xl bg-surface p-3.5 border border-slate-100"
          >
            <View className="flex-row items-center flex-1">
              <View className="h-10 w-10 items-center justify-center rounded-full bg-pastel-blue mr-3">
                <Ionicons name="storefront-outline" size={20} color={colors.primary} />
              </View>
              <Text className="text-sm font-semibold text-navy">
                Đăng ký mở cửa hàng thú cưng
              </Text>
            </View>
            <Ionicons name="chevron-forward" size={18} color={colors.textMuted} />
          </Pressable>
        )}
      </View>

      {/* Shortcuts */}
      <SectionHeader title="Tiện ích & quản lý" />
      <View className="gap-2.5 pb-4">
        {shortcuts.map((item) => (
          <Pressable
            key={item.route}
            onPress={() => router.push(item.route as never)}
            style={shadows.soft}
            className="flex-row items-center rounded-2xl bg-white p-3.5 border border-slate-100 active:opacity-85"
          >
            <View className={`h-11 w-11 items-center justify-center rounded-2xl ${item.bg} mr-3.5`}>
              <Ionicons name={item.icon} size={21} color={item.iconColor} />
            </View>
            <View className="flex-1">
              <Text className="text-[15px] font-bold text-navy">{item.title}</Text>
              <Text className="text-xs text-slate-sub mt-0.5">{item.subtitle}</Text>
            </View>
            {item.badge && item.badge > 0 ? (
              <View className="mr-2 rounded-full bg-heart px-2 py-0.5">
                <Text className="text-[11px] font-bold text-white">{item.badge}</Text>
              </View>
            ) : null}
            <Ionicons name="chevron-forward" size={18} color={colors.textMuted} />
          </Pressable>
        ))}
      </View>
    </Screen>
  );
}
