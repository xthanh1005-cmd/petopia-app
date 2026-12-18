import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect, useLocalSearchParams } from 'expo-router';
import React, { useCallback, useEffect, useRef, useState } from 'react';
import { Linking, Pressable, ScrollView, Text, View } from 'react-native';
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
import { adoptionService } from '@/services/adoption.service';
import { chatService } from '@/services/chat.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { AdoptionPost } from '@/types/models';
import { confirmAction, getGenderLabel } from '@/utils/format';
import { extractApiError } from '@/utils/validation';

export default function AdoptionDetailScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { user, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [post, setPost] = useState<AdoptionPost | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const hasFocusedRef = useRef(false);

  const loadData = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const data = await adoptionService.getAdoption(id);
      setPost(data);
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

  const isOwner = Boolean(user && post && user.id === post.user_id);

  const handleCall = () => {
    if (!post?.contact_phone) return;
    void Linking.openURL(`tel:${post.contact_phone}`);
  };

  const handleChat = async () => {
    if (!post || !requireAuth(`/adoptions/${id}`)) return;
    if (user?.id === post.user_id) return;
    try {
      const conv = await chatService.createOrGetConversation({ participant_id: post.user_id });
      router.push(`/chat/${conv.id}`);
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    }
  };

  const handleDelete = () => {
    if (!post) return;
    confirmAction('Xóa tin nhận nuôi', 'Bạn chắc chắn muốn xóa tin này?', async () => {
      try {
        await adoptionService.deleteAdoption(post.id);
        showToast('Đã xóa tin nhận nuôi.');
        if (router.canGoBack()) {
          router.back();
        } else {
          router.replace('/adoptions');
        }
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

  if (error || !post) {
    return (
      <Screen>
        <ErrorView message={error || 'Không tìm thấy tin nhận nuôi.'} onRetry={loadData} />
      </Screen>
    );
  }

  const galleryImages = [
    ...(post.images ?? []),
    ...(post.pet?.avatar && !(post.images ?? []).includes(post.pet.avatar) ? [post.pet.avatar] : []),
  ];
  const canRequest = !isOwner && (post.status === 'available' || post.status === 'pending');

  return (
    <Screen edges={['top', 'bottom']}>
      <ScrollView showsVerticalScrollIndicator={false} className="flex-1">
        {/* Top Gallery with Floating Back & Report Buttons */}
        <View className="relative">
          <PetGallery images={galleryImages} height={310} />
          <View className="absolute left-4 right-4 top-4 flex-row items-center justify-between">
            <Pressable
              onPress={() => (router.canGoBack() ? router.back() : router.replace('/adoptions'))}
              style={shadows.floating}
              className="h-10 w-10 items-center justify-center rounded-full bg-white/95"
            >
              <Ionicons name="chevron-back" size={20} color={colors.textPrimary} />
            </Pressable>

            {!isOwner && (
              <Pressable
                onPress={() => {
                  if (requireAuth(`/reports/create?target_type=adoption_post&target_id=${post.id}`)) {
                    router.push(`/reports/create?target_type=adoption_post&target_id=${post.id}`);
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

        {/* Overlapping Name & Info Card */}
        <View className="px-4 -mt-8">
          <View style={shadows.card} className="rounded-[28px] bg-white p-5 border border-slate-100">
            <View className="flex-row items-start justify-between gap-2">
              <View className="flex-1">
                <Text className="text-[21px] font-extrabold text-navy leading-7">
                  {post.pet?.name ? `${post.pet.name} • ${post.title}` : post.title}
                </Text>
                <Text className="mt-1 text-xs text-slate-sub">
                  {post.species}
                  {post.breed ? ` • ${post.breed}` : ''}
                </Text>
              </View>
              <StatusBadge status={post.status} />
            </View>

            {/* Attribute Badges */}
            <View className="mt-4 flex-row gap-2.5">
              <PetAttributeBadge
                label="Giới tính"
                value={getGenderLabel(post.gender)}
                tone="pink"
              />
              <PetAttributeBadge
                label="Độ tuổi"
                value={post.age_description || 'Chưa rõ'}
                tone="yellow"
              />
              <PetAttributeBadge
                label="Đơn đăng ký"
                value={`${post.requests_count ?? 0} đơn`}
                tone="green"
              />
            </View>
          </View>
        </View>

        {/* Owner Info + Quick Actions */}
        <View className="px-4 mt-4">
          <View className="flex-row items-center justify-between rounded-3xl bg-surface p-4">
            <Pressable
              onPress={() => router.push(`/profile/${post.user_id}`)}
              className="flex-row items-center flex-1 mr-2"
            >
              <Avatar uri={post.user?.avatar} name={post.user?.full_name} size={46} />
              <View className="ml-3 flex-1">
                <Text className="text-[11px] font-medium text-slate-sub">Người đăng tin</Text>
                <Text className="text-[15px] font-bold text-navy" numberOfLines={1}>
                  {post.user?.full_name || 'Thành viên Petopia'}
                </Text>
              </View>
            </Pressable>

            <View className="flex-row items-center gap-2">
              <Pressable
                onPress={handleCall}
                className="h-10 w-10 items-center justify-center rounded-full bg-pastel-green"
              >
                <Ionicons name="call" size={18} color={colors.success} />
              </Pressable>
              {!isOwner && (
                <Pressable
                  onPress={handleChat}
                  className="h-10 w-10 items-center justify-center rounded-full bg-pastel-blue"
                >
                  <Ionicons name="chatbubble-ellipses" size={18} color={colors.primary} />
                </Pressable>
              )}
            </View>
          </View>
        </View>

        {/* Details */}
        <View className="px-4 mt-5 gap-4 pb-8">
          <View>
            <Text className="text-base font-bold text-navy mb-1.5">Mô tả</Text>
            <Text className="text-sm leading-6 text-slate-sub">{post.description}</Text>
          </View>

          {post.health_status ? (
            <View className="rounded-2xl bg-pastel-green/60 p-4">
              <Text className="text-sm font-bold text-navy mb-1">Tình trạng sức khỏe</Text>
              <Text className="text-sm leading-5 text-navy">{post.health_status}</Text>
            </View>
          ) : null}

          {post.adoption_conditions ? (
            <View className="rounded-2xl bg-pastel-yellow/70 p-4">
              <Text className="text-sm font-bold text-navy mb-1">Điều kiện nhận nuôi</Text>
              <Text className="text-sm leading-5 text-navy">{post.adoption_conditions}</Text>
            </View>
          ) : null}

          {post.pet_id ? (
            <Pressable
              onPress={() => router.push(`/pets/${post.pet_id}?adoptionId=${post.id}`)}
              className="flex-row items-center justify-between rounded-2xl bg-pastel-blue/60 p-4"
            >
              <View className="flex-row items-center">
                <Ionicons name="paw" size={20} color={colors.primary} />
                <Text className="ml-2.5 text-sm font-bold text-navy">
                  Xem hồ sơ đầy đủ của {post.pet?.name || 'thú cưng'}
                </Text>
              </View>
              <Ionicons name="chevron-forward" size={18} color={colors.primary} />
            </Pressable>
          ) : null}

          {isOwner && (
            <View className="mt-2 gap-3 rounded-3xl bg-surface p-4 border border-slate-100">
              <Text className="text-sm font-bold text-navy">Quản lý tin của bạn</Text>
              <Button
                title={`Xem yêu cầu nhận nuôi (${post.requests_count ?? 0})`}
                onPress={() => router.push(`/adoptions/${post.id}/requests`)}
              />
              <View className="flex-row gap-3">
                <View className="flex-1">
                  <Button
                    title="Chỉnh sửa"
                    variant="outline"
                    size="sm"
                    onPress={() => router.push(`/adoptions/edit/${post.id}`)}
                  />
                </View>
                <View className="flex-1">
                  <Button
                    title="Xóa tin"
                    variant="danger"
                    size="sm"
                    onPress={handleDelete}
                  />
                </View>
              </View>
            </View>
          )}
        </View>
      </ScrollView>

      {canRequest && (
        <View className="border-t border-slate-100 bg-white px-4 py-3">
          <Button
            title="Gửi yêu cầu nhận nuôi"
            size="lg"
            onPress={() => {
              if (requireAuth(`/adoptions/${post.id}/request`)) {
                router.push(`/adoptions/${post.id}/request`);
              }
            }}
          />
        </View>
      )}
    </Screen>
  );
}
