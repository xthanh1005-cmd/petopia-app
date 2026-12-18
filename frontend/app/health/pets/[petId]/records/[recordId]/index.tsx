import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect, useLocalSearchParams } from 'expo-router';
import React, { useCallback, useEffect, useRef, useState } from 'react';
import { Image, Linking, Pressable, Text, View } from 'react-native';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { Button } from '@/components/ui/Button';
import { useAuth } from '@/hooks/useAuth';
import { healthService } from '@/services/health.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { PetHealthRecord } from '@/types/models';
import { confirmAction, formatDate, getRecordTypeLabel, resolveImageUrl } from '@/utils/format';
import { extractApiError } from '@/utils/validation';

export default function HealthRecordDetailScreen() {
  const { petId, recordId } = useLocalSearchParams<{ petId: string; recordId: string }>();
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [record, setRecord] = useState<PetHealthRecord | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const hasFocusedRef = useRef(false);

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth(`/health/pets/${petId}/records/${recordId}`);
    }
  }, [petId, recordId, isAuthenticated, isLoading, requireAuth]);

  const loadData = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const data = await healthService.getRecord(recordId);
      setRecord(data);
    } catch (err) {
      setError(extractApiError(err).message);
    } finally {
      setLoading(false);
    }
  }, [recordId]);

  useEffect(() => {
    if (recordId && isAuthenticated) void loadData();
  }, [recordId, isAuthenticated, loadData]);

  useFocusEffect(
    useCallback(() => {
      if (!hasFocusedRef.current) {
        hasFocusedRef.current = true;
        return;
      }
      if (recordId && isAuthenticated) void loadData();
    }, [recordId, isAuthenticated, loadData])
  );

  const handleDelete = () => {
    confirmAction('Xóa hồ sơ sức khỏe', 'Bạn chắc chắn muốn xóa hồ sơ này?', async () => {
      try {
        await healthService.deleteRecord(recordId);
        showToast('Đã xóa hồ sơ sức khỏe.');
        router.replace(`/health/pets/${petId}/records`);
      } catch (err) {
        showToast(extractApiError(err).message, 'error');
      }
    }, 'Xóa', true);
  };

  return (
    <Screen scroll padded>
      <Header title="Chi tiết hồ sơ y tế" className="px-0" />

      {loading ? (
        <Loading />
      ) : error || !record ? (
        <ErrorView message={error || 'Không tìm thấy hồ sơ.'} onRetry={loadData} />
      ) : (
        <View className="pb-6">
          <View style={shadows.card} className="rounded-3xl bg-white p-5 border border-slate-100">
            <View className="self-start rounded-full bg-pastel-green px-3 py-1 mb-2.5">
              <Text className="text-xs font-bold text-emerald-700">
                {getRecordTypeLabel(record.record_type)}
              </Text>
            </View>

            <Text className="text-xl font-extrabold text-navy mb-3">{record.title}</Text>

            <View className="gap-2">
              <View className="flex-row items-center">
                <Ionicons name="calendar-outline" size={16} color={colors.primary} />
                <Text className="ml-2 text-sm text-navy">
                  Ngày thực hiện: <Text className="font-bold">{formatDate(record.record_date)}</Text>
                </Text>
              </View>

              {record.next_due_date ? (
                <View className="flex-row items-center">
                  <Ionicons name="alarm-outline" size={16} color={colors.warmYellow} />
                  <Text className="ml-2 text-sm text-navy">
                    Hẹn tiếp theo: <Text className="font-bold">{formatDate(record.next_due_date)}</Text>
                  </Text>
                </View>
              ) : null}

              {record.clinic_name ? (
                <View className="flex-row items-center">
                  <Ionicons name="medkit-outline" size={16} color={colors.success} />
                  <Text className="ml-2 text-sm text-navy">
                    Cơ sở: <Text className="font-semibold">{record.clinic_name}</Text>
                  </Text>
                </View>
              ) : null}
            </View>

            {record.description ? (
              <View className="mt-4 rounded-2xl bg-surface p-3.5">
                <Text className="text-xs font-bold text-navy mb-1">Ghi chú chuyên môn</Text>
                <Text className="text-sm leading-5 text-slate-sub">{record.description}</Text>
              </View>
            ) : null}

            {record.attachment_url ? (
              <View className="mt-4">
                <Text className="text-xs font-bold text-navy mb-2">Tài liệu đính kèm</Text>
                <Pressable
                  onPress={() => {
                    const url = resolveImageUrl(record.attachment_url);
                    if (url) void Linking.openURL(url);
                  }}
                >
                  <Image
                    source={{ uri: resolveImageUrl(record.attachment_url) }}
                    className="h-52 w-full rounded-2xl bg-surface-muted"
                    resizeMode="cover"
                  />
                </Pressable>
              </View>
            ) : null}
          </View>

          <View className="mt-5 gap-3">
            <Button
              title="Chỉnh sửa hồ sơ"
              onPress={() => router.push(`/health/pets/${petId}/records/edit/${record.id}`)}
            />
            <Button title="Xóa hồ sơ" variant="danger" onPress={handleDelete} />
          </View>
        </View>
      )}
    </Screen>
  );
}
