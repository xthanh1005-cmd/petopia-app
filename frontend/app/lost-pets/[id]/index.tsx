import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect, useLocalSearchParams } from 'expo-router';
import React, { useCallback, useEffect, useRef, useState } from 'react';
import { Linking, Pressable, ScrollView, Text, View } from 'react-native';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Screen } from '@/components/layout/Screen';
import { StatusBadge } from '@/components/lostPets/StatusBadge';
import { PetGallery } from '@/components/pets/PetGallery';
import { Avatar } from '@/components/ui/Avatar';
import { Button } from '@/components/ui/Button';
import { useAuth } from '@/hooks/useAuth';
import { chatService } from '@/services/chat.service';
import { lostPetService } from '@/services/lostPet.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { LostPetReport } from '@/types/models';
import { confirmAction, formatCurrency, formatDateTime } from '@/utils/format';
import { extractApiError } from '@/utils/validation';

export default function LostPetDetailScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { user, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [report, setReport] = useState<LostPetReport | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const hasFocusedRef = useRef(false);

  const loadData = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const data = await lostPetService.getLostPet(id);
      setReport(data);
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

  const isOwner = Boolean(user && report && user.id === report.user_id);

  const handleChat = async () => {
    if (!report || !requireAuth(`/lost-pets/${id}`)) return;
    if (user?.id === report.user_id) return;
    try {
      const conv = await chatService.createOrGetConversation({ participant_id: report.user_id });
      router.push(`/chat/${conv.id}`);
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    }
  };

  const handleMarkFound = async () => {
    if (!report) return;
    try {
      const updated = await lostPetService.updateLostPetStatus(report.id, 'found');
      setReport((prev) => (prev ? { ...prev, status: updated.status } : prev));
      showToast('Đã đánh dấu đã tìm thấy bé!');
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    }
  };

  const handleDelete = () => {
    if (!report) return;
    confirmAction('Xóa tin báo', 'Bạn chắc chắn muốn xóa tin báo thất lạc này?', async () => {
      try {
        await lostPetService.deleteLostPet(report.id);
        showToast('Đã xóa tin báo.');
        if (router.canGoBack()) {
          router.back();
        } else {
          router.replace('/(tabs)/lost-pets');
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

  if (error || !report) {
    return (
      <Screen>
        <ErrorView message={error || 'Không tìm thấy tin báo.'} onRetry={loadData} />
      </Screen>
    );
  }

  const gallery = [
    ...(report.images ?? []),
    ...(report.pet?.avatar && !(report.images ?? []).includes(report.pet.avatar)
      ? [report.pet.avatar]
      : []),
  ];

  return (
    <Screen edges={['top', 'bottom']}>
      <ScrollView showsVerticalScrollIndicator={false} className="flex-1">
        <View className="relative">
          <PetGallery images={gallery} height={290} />
          <View className="absolute left-4 right-4 top-4 flex-row items-center justify-between">
            <Pressable
              onPress={() => (router.canGoBack() ? router.back() : router.replace('/(tabs)/lost-pets'))}
              style={shadows.floating}
              className="h-10 w-10 items-center justify-center rounded-full bg-white/95"
            >
              <Ionicons name="chevron-back" size={20} color={colors.textPrimary} />
            </Pressable>

            {!isOwner && (
              <Pressable
                onPress={() => {
                  if (requireAuth(`/reports/create?target_type=lost_pet_report&target_id=${report.id}`)) {
                    router.push(`/reports/create?target_type=lost_pet_report&target_id=${report.id}`);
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
            <View className="flex-row items-center justify-between gap-2 mb-2">
              <StatusBadge status={report.status} />
              {Number(report.reward) > 0 && (
                <View className="rounded-full bg-pastel-yellow px-3 py-1">
                  <Text className="text-xs font-bold text-amber-700">
                    Hậu tạ {formatCurrency(report.reward)}
                  </Text>
                </View>
              )}
            </View>

            <Text className="text-[20px] font-extrabold text-navy leading-7">{report.title}</Text>
            <Text className="mt-1 text-xs text-slate-sub">
              {report.species}
              {report.breed ? ` • ${report.breed}` : ''}
            </Text>
          </View>

          <View className="mt-4 rounded-3xl bg-pastel-blue/50 p-4 gap-2.5">
            <View className="flex-row items-start">
              <Ionicons name="location" size={18} color={colors.primary} />
              <View className="ml-2.5 flex-1">
                <Text className="text-xs font-semibold text-slate-sub">Vị trí nhìn thấy lần cuối</Text>
                <Text className="text-sm font-bold text-navy mt-0.5">{report.last_seen_address}</Text>
              </View>
            </View>

            <View className="flex-row items-start">
              <Ionicons name="time" size={18} color={colors.warmYellow} />
              <View className="ml-2.5 flex-1">
                <Text className="text-xs font-semibold text-slate-sub">Thời điểm thất lạc</Text>
                <Text className="text-sm font-bold text-navy mt-0.5">
                  {formatDateTime(report.lost_date)}
                </Text>
              </View>
            </View>
          </View>

          <View className="mt-4">
            <Text className="text-base font-bold text-navy mb-1.5">Mô tả nhận dạng</Text>
            <Text className="text-sm leading-6 text-slate-sub">{report.description}</Text>
          </View>

          <View className="mt-5 flex-row items-center justify-between rounded-3xl bg-surface p-4">
            <Pressable
              onPress={() => router.push(`/profile/${report.user_id}`)}
              className="flex-row items-center flex-1 mr-2"
            >
              <Avatar uri={report.user?.avatar} name={report.user?.full_name} size={44} />
              <View className="ml-3 flex-1">
                <Text className="text-xs text-slate-sub">Người đăng tin</Text>
                <Text className="text-[15px] font-bold text-navy" numberOfLines={1}>
                  {report.user?.full_name || 'Thành viên'}
                </Text>
                <Text className="text-xs text-brand font-semibold">{report.contact_phone}</Text>
              </View>
            </Pressable>

            <View className="flex-row items-center gap-2">
              <Pressable
                onPress={() => Linking.openURL(`tel:${report.contact_phone}`)}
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

          {isOwner && (
            <View className="mt-5 gap-3 rounded-3xl bg-surface p-4 border border-slate-100">
              <Text className="text-sm font-bold text-navy">Quản lý tin của bạn</Text>
              {report.status === 'lost' && (
                <Button title="Đánh dấu đã tìm thấy" onPress={handleMarkFound} />
              )}
              <View className="flex-row gap-3">
                <View className="flex-1">
                  <Button
                    title="Chỉnh sửa"
                    variant="outline"
                    size="sm"
                    onPress={() => router.push(`/lost-pets/edit/${report.id}`)}
                  />
                </View>
                <View className="flex-1">
                  <Button title="Xóa tin" variant="danger" size="sm" onPress={handleDelete} />
                </View>
              </View>
            </View>
          )}
        </View>
      </ScrollView>
    </Screen>
  );
}
