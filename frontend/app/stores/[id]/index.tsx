import { Ionicons } from '@expo/vector-icons';
import * as ImagePicker from 'expo-image-picker';
import { router, useFocusEffect, useLocalSearchParams } from 'expo-router';
import React, { useCallback, useEffect, useRef, useState } from 'react';
import { Image, Linking, Pressable, ScrollView, Text, View } from 'react-native';
import { EmptyState } from '@/components/feedback/EmptyState';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Screen } from '@/components/layout/Screen';
import { SectionHeader } from '@/components/layout/SectionHeader';
import { StatusBadge } from '@/components/lostPets/StatusBadge';
import { PetGallery } from '@/components/pets/PetGallery';
import { ReviewCard, ReviewForm } from '@/components/stores/ReviewCard';
import { ServiceRow } from '@/components/stores/ServiceRow';
import { Button } from '@/components/ui/Button';
import { useAuth } from '@/hooks/useAuth';
import { chatService } from '@/services/chat.service';
import { storeService } from '@/services/store.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { PetStore, PetStoreReview, PetStoreService } from '@/types/models';
import { confirmAction, resolveImageUrl } from '@/utils/format';
import { extractApiError } from '@/utils/validation';

export default function StoreDetailScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { user, isAuthenticated, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [store, setStore] = useState<PetStore | null>(null);
  const [services, setServices] = useState<PetStoreService[]>([]);
  const [reviews, setReviews] = useState<PetStoreReview[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [reviewApiErrors, setReviewApiErrors] = useState<Record<string, string[]> | undefined>();

  const loadAll = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const [storeData, servicesData, reviewsRes] = await Promise.all([
        storeService.getStore(id),
        storeService.getServices(id).catch(() => []),
        storeService.getReviews(id, { per_page: 20 }).catch(() => ({ data: [] })),
      ]);
      setStore(storeData);
      setServices(servicesData);
      setReviews(reviewsRes.data);
    } catch (err) {
      setError(extractApiError(err).message);
    } finally {
      setLoading(false);
    }
  }, [id]);

  const hasFocusedRef = useRef(false);

  useEffect(() => {
    if (id) void loadAll();
  }, [id, loadAll]);

  useFocusEffect(
    useCallback(() => {
      if (!hasFocusedRef.current) {
        hasFocusedRef.current = true;
        return;
      }
      if (id) void loadAll();
    }, [id, loadAll])
  );

  const isOwner = Boolean(user && store && user.id === store.owner_id);
  const hasReviewed = Boolean(user && reviews.some((r) => r.user_id === user.id));

  const handleChat = async () => {
    if (!store || !requireAuth(`/stores/${id}`)) return;
    if (user?.id === store.owner_id) return;
    try {
      const conv = await chatService.createOrGetConversation({ participant_id: store.owner_id });
      router.push(`/chat/${conv.id}`);
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    }
  };

  const handleOpenMap = () => {
    if (!store) return;
    const trimmedAddress = store.address?.trim();
    const lat =
      store.latitude !== null &&
      store.latitude !== undefined &&
      String(store.latitude).trim() !== ''
        ? Number(store.latitude)
        : NaN;
    const lng =
      store.longitude !== null &&
      store.longitude !== undefined &&
      String(store.longitude).trim() !== ''
        ? Number(store.longitude)
        : NaN;
    const hasValidCoords =
      Number.isFinite(lat) && Number.isFinite(lng) && (lat !== 0 || lng !== 0);

    const destination = hasValidCoords ? `${lat},${lng}` : trimmedAddress;
    if (!destination) {
      showToast('Cửa hàng chưa có thông tin địa chỉ hoặc tọa độ.', 'error');
      return;
    }

    const url = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(destination)}`;
    void Linking.openURL(url).catch(() => {
      showToast('Không thể mở bản đồ chỉ đường.', 'error');
    });
  };

  const handleAddImage = async () => {
    if (!store) return;
    const perm = await ImagePicker.requestMediaLibraryPermissionsAsync();
    if (!perm.granted) return;
    const picked = await ImagePicker.launchImageLibraryAsync({
      mediaTypes: ['images'],
      quality: 0.85,
    });
    if (picked.canceled || !picked.assets[0]) return;
    const asset = picked.assets[0];
    try {
      await storeService.addStoreImage(store.id, {
        image: {
          uri: asset.uri,
          name: asset.fileName || `store-${Date.now()}.jpg`,
          type: asset.mimeType || 'image/jpeg',
          file: (asset as unknown as { file?: File }).file,
        },
      });
      showToast('Đã thêm ảnh cửa hàng!');
      await loadAll();
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    }
  };

  const handleDeleteImage = (imageId: number) => {
    if (!store) return;
    confirmAction(
      'Xóa ảnh cửa hàng',
      'Bạn muốn xóa ảnh này?',
      async () => {
        try {
          await storeService.deleteStoreImage(store.id, imageId);
          showToast('Đã xóa ảnh.');
          await loadAll();
        } catch (err) {
          showToast(extractApiError(err).message, 'error');
        }
      },
      'Xóa',
      true
    );
  };

  const handleDeleteStore = () => {
    if (!store) return;
    confirmAction(
      'Xóa cửa hàng',
      `Bạn chắc chắn muốn xóa cửa hàng "${store.name}"?`,
      async () => {
        try {
          await storeService.deleteStore(store.id);
          showToast('Đã xóa cửa hàng.');
          if (router.canGoBack()) {
            router.back();
          } else {
            router.replace('/(tabs)/stores');
          }
        } catch (err) {
          showToast(extractApiError(err).message, 'error');
        }
      },
      'Xóa',
      true
    );
  };

  const handleSubmitReview = async (payload: { rating: number; content?: string }) => {
    if (!store) return;
    setReviewApiErrors(undefined);
    try {
      await storeService.createReview(store.id, payload);
      showToast('Cảm ơn bạn đã gửi đánh giá!');
      await loadAll();
    } catch (err) {
      const apiErr = extractApiError(err);
      setReviewApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
      throw err;
    }
  };

  const handleDeleteReview = (reviewId: number) => {
    confirmAction('Xóa đánh giá', 'Bạn muốn xóa đánh giá của mình?', async () => {
      try {
        await storeService.deleteReview(reviewId);
        showToast('Đã xóa đánh giá.');
        await loadAll();
      } catch (err) {
        showToast(extractApiError(err).message, 'error');
      }
    }, 'Xóa', true);
  };

  if (loading) {
    return (
      <Screen>
        <Loading />
      </Screen>
    );
  }

  if (error || !store) {
    return (
      <Screen>
        <ErrorView message={error || 'Không tìm thấy cửa hàng.'} onRetry={loadAll} />
      </Screen>
    );
  }

  const avgRating = store.reviews_avg_rating ? Number(store.reviews_avg_rating).toFixed(1) : '0.0';
  const galleryUrls = (store.images ?? []).map((img) => img.image_url);

  return (
    <Screen edges={['top', 'bottom']}>
      <ScrollView showsVerticalScrollIndicator={false} className="flex-1">
        <View className="relative">
          <PetGallery images={galleryUrls} height={260} />
          <View className="absolute left-4 right-4 top-4 flex-row items-center justify-between">
            <Pressable
              onPress={() => (router.canGoBack() ? router.back() : router.replace('/(tabs)/stores'))}
              style={shadows.floating}
              className="h-10 w-10 items-center justify-center rounded-full bg-white/95"
            >
              <Ionicons name="chevron-back" size={20} color={colors.textPrimary} />
            </Pressable>

            {!isOwner && (
              <Pressable
                onPress={() => {
                  if (requireAuth(`/reports/create?target_type=pet_store&target_id=${store.id}`)) {
                    router.push(`/reports/create?target_type=pet_store&target_id=${store.id}`);
                  }
                }}
                style={shadows.floating}
                className="h-10 w-10 items-center justify-center rounded-full bg-white/95"
              >
                <Ionicons name="flag-outline" size={18} color={colors.heart} />
              </Pressable>
            )}
          </View>
        </View>

        <View className="px-4 -mt-8 pb-8">
          <View style={shadows.card} className="rounded-[28px] bg-white p-5 border border-slate-100">
            <View className="flex-row items-start justify-between gap-2">
              <View className="flex-1">
                {store.category?.name && (
                  <View className="mb-1.5 self-start rounded-full bg-pastel-blue px-3 py-1">
                    <Text className="text-[11px] font-bold text-brand">{store.category.name}</Text>
                  </View>
                )}
                <Text className="text-xl font-extrabold text-navy">{store.name}</Text>
              </View>
              <View className="items-end gap-1.5">
                <View className="flex-row items-center rounded-full bg-pastel-yellow px-3 py-1">
                  <Ionicons name="star" size={14} color={colors.warmYellow} />
                  <Text className="ml-1 text-xs font-bold text-navy">
                    {avgRating} ({store.reviews_count ?? 0})
                  </Text>
                </View>
                {isOwner && <StatusBadge status={store.status} />}
              </View>
            </View>

            <View className="mt-3 gap-2">
              <Pressable onPress={handleOpenMap} className="flex-row items-start active:opacity-75">
                <Ionicons name="location-outline" size={16} color={colors.primary} />
                <Text className="ml-2 text-xs leading-5 text-brand font-medium underline flex-1">
                  {store.address}
                </Text>
              </Pressable>
              <View className="flex-row items-center">
                <Ionicons name="time-outline" size={16} color={colors.textSecondary} />
                <Text className="ml-2 text-xs text-slate-sub">
                  Giờ mở cửa: {store.opening_hours || '08:00 - 21:00'}
                </Text>
              </View>
              <View className="flex-row items-center">
                <Ionicons name="call-outline" size={16} color={colors.success} />
                <Text className="ml-2 text-xs font-semibold text-navy">{store.phone}</Text>
              </View>
              {store.email ? (
                <View className="flex-row items-center">
                  <Ionicons name="mail-outline" size={16} color={colors.primary} />
                  <Text className="ml-2 text-xs text-slate-sub">{store.email}</Text>
                </View>
              ) : null}
              {store.website ? (
                <Pressable
                  onPress={() => {
                    const target = store.website?.startsWith('http')
                      ? store.website
                      : `https://${store.website}`;
                    if (target) {
                      void Linking.openURL(target).catch(() => {
                        showToast('Không thể mở trang web này.', 'error');
                      });
                    }
                  }}
                  className="flex-row items-center"
                >
                  <Ionicons name="globe-outline" size={16} color={colors.primary} />
                  <Text className="ml-2 text-xs font-medium text-brand" numberOfLines={1}>
                    {store.website}
                  </Text>
                </Pressable>
              ) : null}
            </View>

            {/* Circular Quick Action Row */}
            <View className="mt-4 flex-row flex-wrap items-center gap-2 pt-3 border-t border-slate-100">
              <Pressable
                onPress={() => {
                  void Linking.openURL(`tel:${store.phone}`).catch(() => {
                    showToast('Không thể thực hiện cuộc gọi.', 'error');
                  });
                }}
                className="flex-row items-center rounded-full bg-pastel-green px-3.5 py-2"
              >
                <Ionicons name="call" size={15} color={colors.success} />
                <Text className="ml-1.5 text-xs font-bold text-emerald-700">Gọi điện</Text>
              </Pressable>

              <Pressable
                onPress={handleOpenMap}
                className="flex-row items-center rounded-full bg-pastel-yellow px-3.5 py-2"
              >
                <Ionicons name="map" size={15} color={colors.warmYellow} />
                <Text className="ml-1.5 text-xs font-bold text-amber-800">Chỉ đường</Text>
              </Pressable>

              {!isOwner && (
                <Pressable
                  onPress={handleChat}
                  className="flex-row items-center rounded-full bg-pastel-blue px-3.5 py-2"
                >
                  <Ionicons name="chatbubble-ellipses" size={15} color={colors.primary} />
                  <Text className="ml-1.5 text-xs font-bold text-brand">Nhắn tin</Text>
                </Pressable>
              )}
            </View>
          </View>

          {store.description ? (
            <View className="mt-5">
              <Text className="text-base font-bold text-navy mb-1.5">Giới thiệu</Text>
              <Text className="text-sm leading-6 text-slate-sub">{store.description}</Text>
            </View>
          ) : null}

          {isOwner && (
            <View className="mt-5 rounded-3xl bg-surface p-4 border border-slate-100 gap-3">
              <Text className="text-sm font-bold text-navy">Quản lý cửa hàng</Text>
              <View className="flex-row gap-2.5">
                <View className="flex-1">
                  <Button
                    title="Sửa thông tin"
                    variant="outline"
                    size="sm"
                    onPress={() => router.push(`/stores/edit/${store.id}`)}
                  />
                </View>
                <View className="flex-1">
                  <Button
                    title="Quản lý dịch vụ"
                    size="sm"
                    onPress={() => router.push(`/stores/${store.id}/services`)}
                  />
                </View>
              </View>
              <Button
                title="Xóa cửa hàng"
                variant="danger"
                size="sm"
                onPress={handleDeleteStore}
              />

              <View className="flex-row items-center justify-between pt-2">
                <Text className="text-xs font-semibold text-slate-sub">
                  Ảnh cửa hàng ({store.images?.length ?? 0})
                </Text>
                <Pressable onPress={handleAddImage}>
                  <Text className="text-xs font-bold text-brand">+ Thêm ảnh</Text>
                </Pressable>
              </View>

              {store.images && store.images.length > 0 && (
                <View className="flex-row flex-wrap gap-2">
                  {store.images.map((img) => (
                    <View key={img.id} className="relative h-16 w-16 rounded-xl overflow-hidden">
                      <Image
                        source={{ uri: resolveImageUrl(img.image_url) }}
                        className="h-full w-full"
                        resizeMode="cover"
                      />
                      <Pressable
                        onPress={() => handleDeleteImage(img.id)}
                        className="absolute right-1 top-1 h-5 w-5 items-center justify-center rounded-full bg-white/95"
                      >
                        <Ionicons name="close" size={12} color={colors.heart} />
                      </Pressable>
                    </View>
                  ))}
                </View>
              )}
            </View>
          )}

          {/* Services Section */}
          <View className="mt-6">
            <SectionHeader
              title="Dịch vụ"
              actionLabel={isOwner ? 'Quản lý' : 'Xem tất cả'}
              onAction={() => router.push(`/stores/${store.id}/services`)}
            />
            {services.length > 0 ? (
              services.map((svc) => <ServiceRow key={svc.id} service={svc} />)
            ) : (
              <Text className="text-sm text-slate-sub">Cửa hàng chưa cập nhật dịch vụ.</Text>
            )}
          </View>

          {/* Reviews Section */}
          <View className="mt-6">
            <SectionHeader title={`Đánh giá (${reviews.length})`} />

            {isAuthenticated && !isOwner && store.status === 'approved' && !hasReviewed && (
              <ReviewForm onSubmit={handleSubmitReview} apiErrors={reviewApiErrors} />
            )}

            {reviews.length > 0 ? (
              reviews.map((rev) => (
                <ReviewCard
                  key={rev.id}
                  review={rev}
                  isOwn={Boolean(user && user.id === rev.user_id)}
                  onDelete={() => handleDeleteReview(rev.id)}
                />
              ))
            ) : (
              <EmptyState
                icon="star-outline"
                title="Chưa có đánh giá nào"
                subtitle="Hãy là người đầu tiên chia sẻ trải nghiệm về cửa hàng này."
              />
            )}
          </View>
        </View>
      </ScrollView>
    </Screen>
  );
}
