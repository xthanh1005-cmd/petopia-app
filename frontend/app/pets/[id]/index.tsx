import { Ionicons } from '@expo/vector-icons';
import * as ImagePicker from 'expo-image-picker';
import { router, useFocusEffect, useLocalSearchParams } from 'expo-router';
import React, { useCallback, useEffect, useRef, useState } from 'react';
import { Image, Linking, Pressable, ScrollView, Text, View } from 'react-native';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Screen } from '@/components/layout/Screen';
import { StatusBadge } from '@/components/lostPets/StatusBadge';
import { PetAttributeBadge } from '@/components/pets/PetAttributeBadge';
import { PetGallery } from '@/components/pets/PetGallery';
import { Avatar } from '@/components/ui/Avatar';
import { Button } from '@/components/ui/Button';
import { useAuth } from '@/hooks/useAuth';
import { petService } from '@/services/pet.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { Pet, PetImage } from '@/types/models';
import { confirmAction, formatPetAge, getGenderLabel, resolveImageUrl } from '@/utils/format';
import { extractApiError } from '@/utils/validation';

export default function PetDetailScreen() {
  const { id, adoptionId } = useLocalSearchParams<{ id: string; adoptionId?: string }>();
  const { user, requireAuth } = useAuth();
  const { showToast } = useToast();
  const hasFocusedRef = useRef(false);

  const [pet, setPet] = useState<Pet | null>(null);
  const [images, setImages] = useState<PetImage[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  const loadData = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const [petData, imageList] = await Promise.all([
        petService.getPet(id),
        petService.getPetImages(id).catch(() => []),
      ]);
      setPet(petData);
      setImages(imageList.length > 0 ? imageList : petData.images ?? []);
    } catch (err) {
      setError(extractApiError(err).message);
    } finally {
      setLoading(false);
    }
  }, [id]);

  useEffect(() => {
    if (id) void loadData();
  }, [id, loadData]);

  useFocusEffect(
    useCallback(() => {
      if (!hasFocusedRef.current) {
        hasFocusedRef.current = true;
        return;
      }
      if (id) void loadData();
    }, [id, loadData])
  );

  const isOwner = Boolean(user && pet && user.id === pet.user_id);

  const handleAddGalleryPhoto = async () => {
    if (!pet) return;
    const perm = await ImagePicker.requestMediaLibraryPermissionsAsync();
    if (!perm.granted) return;
    const picked = await ImagePicker.launchImageLibraryAsync({
      mediaTypes: ['images'],
      quality: 0.85,
    });
    if (picked.canceled || !picked.assets[0]) return;
    const asset = picked.assets[0];
    try {
      await petService.addPetImage(pet.id, {
        image: {
          uri: asset.uri,
          name: asset.fileName || `pet-${Date.now()}.jpg`,
          type: asset.mimeType || 'image/jpeg',
          file: (asset as unknown as { file?: File }).file,
        },
      });
      showToast('Đã thêm ảnh mới!');
      await loadData();
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    }
  };

  const handleDeleteImage = (imageId: number) => {
    if (!pet) return;
    confirmAction(
      'Xóa ảnh thú cưng',
      'Bạn muốn xóa ảnh này?',
      async () => {
        try {
          await petService.deletePetImage(pet.id, imageId);
          showToast('Đã xóa ảnh.');
          await loadData();
        } catch (err) {
          showToast(extractApiError(err).message, 'error');
        }
      },
      'Xóa',
      true
    );
  };

  const handleDeletePet = () => {
    if (!pet) return;
    confirmAction(
      'Xóa hồ sơ thú cưng',
      `Bạn chắc chắn muốn xóa hồ sơ của ${pet.name}?`,
      async () => {
        try {
          await petService.deletePet(pet.id);
          showToast('Đã xóa hồ sơ thú cưng.');
          if (router.canGoBack()) {
            router.back();
          } else {
            router.replace('/pets');
          }
        } catch (err) {
          showToast(extractApiError(err).message, 'error');
        }
      },
      'Xóa',
      true
    );
  };

  if (loading) {
    return (
      <Screen>
        <Loading />
      </Screen>
    );
  }

  if (error || !pet) {
    return (
      <Screen>
        <ErrorView message={error || 'Không tìm thấy thú cưng.'} onRetry={loadData} />
      </Screen>
    );
  }

  const galleryUrls = [
    ...(pet.avatar ? [pet.avatar] : []),
    ...images.map((i) => i.image_url).filter((u) => u !== pet.avatar),
  ];

  return (
    <Screen edges={['top', 'bottom']}>
      <ScrollView showsVerticalScrollIndicator={false} className="flex-1">
        <View className="relative">
          <PetGallery images={galleryUrls} height={300} />
          <View className="absolute left-4 right-4 top-4 flex-row items-center justify-between">
            <Pressable
              onPress={() => (router.canGoBack() ? router.back() : router.replace('/pets'))}
              style={shadows.floating}
              className="h-10 w-10 items-center justify-center rounded-full bg-white/95"
            >
              <Ionicons name="chevron-back" size={20} color={colors.textPrimary} />
            </Pressable>
          </View>
        </View>

        <View className="px-4 -mt-8 pb-8">
          <View style={shadows.card} className="rounded-[28px] bg-white p-5 border border-slate-100">
            <View className="flex-row items-start justify-between gap-2">
              <View className="flex-1">
                <Text className="text-2xl font-extrabold text-navy">{pet.name}</Text>
                <Text className="mt-0.5 text-sm text-slate-sub">
                  {pet.species}
                  {pet.breed ? ` • ${pet.breed}` : ''}
                </Text>
              </View>
              <StatusBadge status={pet.status} />
            </View>

            <View className="mt-4 flex-row flex-wrap gap-2.5">
              <PetAttributeBadge label="Giới tính" value={getGenderLabel(pet.gender)} tone="pink" />
              <PetAttributeBadge label="Tuổi" value={formatPetAge(pet.date_of_birth)} tone="yellow" />
              <PetAttributeBadge
                label="Cân nặng"
                value={pet.weight ? `${pet.weight} kg` : 'Chưa rõ'}
                tone="green"
              />
              <PetAttributeBadge
                label="Màu lông"
                value={pet.color || 'Chưa rõ'}
                tone="blue"
              />
            </View>
          </View>

          {pet.description ? (
            <View className="mt-5">
              <Text className="text-base font-bold text-navy mb-1.5">Tính cách & mô tả</Text>
              <Text className="text-sm leading-6 text-slate-sub">{pet.description}</Text>
            </View>
          ) : null}

          {pet.user && (
            <View className="mt-5 flex-row items-center justify-between rounded-3xl bg-surface p-4">
              <Pressable
                onPress={() => router.push(`/profile/${pet.user_id}`)}
                className="flex-row items-center flex-1 mr-2"
              >
                <Avatar uri={pet.user.avatar} name={pet.user.full_name} size={44} />
                <View className="ml-3 flex-1">
                  <Text className="text-xs text-slate-sub">Chủ nuôi</Text>
                  <Text className="text-[15px] font-bold text-navy" numberOfLines={1}>
                    {pet.user.full_name}
                  </Text>
                </View>
              </Pressable>
              {pet.user.phone ? (
                <Pressable
                  onPress={() => Linking.openURL(`tel:${pet.user?.phone}`)}
                  className="h-10 w-10 items-center justify-center rounded-full bg-pastel-green"
                >
                  <Ionicons name="call" size={18} color={colors.success} />
                </Pressable>
              ) : null}
            </View>
          )}

          {isOwner && (
            <View className="mt-5 gap-3 rounded-3xl bg-surface p-4 border border-slate-100">
              <Text className="text-sm font-bold text-navy">Quản lý thú cưng</Text>

              <Button
                title="Sổ theo dõi sức khỏe"
                onPress={() => router.push(`/health/pets/${pet.id}/records`)}
                leftIcon={<Ionicons name="medkit-outline" size={18} color={colors.white} />}
              />

              <View className="flex-row gap-3">
                <View className="flex-1">
                  <Button
                    title="Chỉnh sửa"
                    variant="outline"
                    size="sm"
                    onPress={() => router.push(`/pets/edit/${pet.id}`)}
                  />
                </View>
                <View className="flex-1">
                  <Button
                    title="Xóa hồ sơ"
                    variant="danger"
                    size="sm"
                    onPress={handleDeletePet}
                  />
                </View>
              </View>

              <View className="flex-row items-center justify-between pt-2">
                <Text className="text-xs font-semibold text-slate-sub">
                  Thư viện ảnh ({images.length})
                </Text>
                <Pressable onPress={handleAddGalleryPhoto}>
                  <Text className="text-xs font-bold text-brand">+ Thêm ảnh</Text>
                </Pressable>
              </View>

              {images.length > 0 && (
                <View className="flex-row flex-wrap gap-2">
                  {images.map((img) => (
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
        </View>
      </ScrollView>

      {adoptionId && !isOwner && (
        <View className="border-t border-slate-100 bg-white px-4 py-3">
          <Button
            title="Gửi yêu cầu nhận nuôi"
            size="lg"
            onPress={() => {
              const targetUrl = `/adoptions/${adoptionId}/request`;
              if (requireAuth(targetUrl)) {
                router.push(targetUrl);
              }
            }}
          />
        </View>
      )}
    </Screen>
  );
}
