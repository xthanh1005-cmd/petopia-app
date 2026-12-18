import { router, useLocalSearchParams } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { Text, View } from 'react-native';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { Button } from '@/components/ui/Button';
import { Chip } from '@/components/ui/Chip';
import { TextInput } from '@/components/ui/TextInput';
import { useAuth } from '@/hooks/useAuth';
import { userService } from '@/services/user.service';
import { ReportTargetType } from '@/types/models';
import { REPORT_REASONS, REPORT_TARGET_TYPES } from '@/utils/format';
import { extractApiError, getFieldError, validateRequired } from '@/utils/validation';

export default function CreateReportScreen() {
  const params = useLocalSearchParams<{ target_type?: string; target_id?: string }>();
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();

  const validTargetType = REPORT_TARGET_TYPES.some((t) => t.value === params.target_type)
    ? (params.target_type as ReportTargetType)
    : 'post';
  const [targetType, setTargetType] = useState<ReportTargetType>(validTargetType);
  const [targetId, setTargetId] = useState(params.target_id ? String(params.target_id) : '');
  const [reason, setReason] = useState<string>(REPORT_REASONS[0]);
  const [description, setDescription] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();
  const [localErrors, setLocalErrors] = useState<Record<string, string | undefined>>({});

  useEffect(() => {
    if (params.target_type && REPORT_TARGET_TYPES.some((t) => t.value === params.target_type)) {
      setTargetType(params.target_type as ReportTargetType);
    }
    if (params.target_id) {
      setTargetId(String(params.target_id));
    }
  }, [params.target_type, params.target_id]);

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      const qs = new URLSearchParams();
      if (params.target_type) qs.set('target_type', params.target_type);
      if (params.target_id) qs.set('target_id', String(params.target_id));
      const suffix = qs.toString() ? `?${qs.toString()}` : '';
      requireAuth(`/reports/create${suffix}`);
    }
  }, [isAuthenticated, isLoading, params.target_id, params.target_type, requireAuth]);

  const handleSubmit = async () => {
    const parsedId = Number(targetId);
    const errors: Record<string, string | undefined> = {
      target_id: !targetId.trim() || Number.isNaN(parsedId) || parsedId < 1
        ? 'Vui lòng nhập mã đối tượng hợp lệ.'
        : undefined,
      reason: validateRequired(reason, 'lý do báo cáo'),
    };
    setLocalErrors(errors);
    setApiErrors(undefined);
    if (Object.values(errors).some(Boolean)) return;

    setSubmitting(true);
    try {
      await userService.createReport({
        target_type: targetType,
        target_id: parsedId,
        reason: reason.trim(),
        description: description.trim() || undefined,
      });
      showToast('Đã gửi báo cáo vi phạm thành công!');
      router.replace('/reports');
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Báo cáo vi phạm" className="px-0" />

      <View className="mb-4">
        <Text className="mb-2 text-[13px] font-semibold text-navy">
          Loại đối tượng <Text className="text-rose-500">*</Text>
        </Text>
        <View className="flex-row flex-wrap gap-2">
          {REPORT_TARGET_TYPES.map((t) => (
            <Chip
              key={t.value}
              label={t.label}
              selected={targetType === t.value}
              onPress={() => setTargetType(t.value)}
            />
          ))}
        </View>
      </View>

      <TextInput
        label="Mã đối tượng (ID)"
        required
        value={targetId}
        onChangeText={setTargetId}
        keyboardType="number-pad"
        placeholder="VD: 1"
        error={getFieldError(apiErrors, 'target_id', localErrors.target_id)}
      />

      <View className="mb-4">
        <Text className="mb-2 text-[13px] font-semibold text-navy">
          Chọn nhanh lý do <Text className="text-rose-500">*</Text>
        </Text>
        <View className="flex-row flex-wrap gap-2">
          {REPORT_REASONS.map((r) => (
            <Chip key={r} label={r} selected={reason === r} onPress={() => setReason(r)} />
          ))}
        </View>
      </View>

      <TextInput
        label="Lý do cụ thể"
        required
        value={reason}
        onChangeText={setReason}
        placeholder="Nhập lý do báo cáo..."
        error={getFieldError(apiErrors, 'reason', localErrors.reason)}
      />

      <TextInput
        label="Mô tả bổ sung (tùy chọn)"
        value={description}
        onChangeText={setDescription}
        multiline
        placeholder="Cung cấp thêm chi tiết giúp quản trị viên xử lý nhanh hơn..."
        error={getFieldError(apiErrors, 'description')}
      />

      <View className="mt-2 gap-3 pb-6">
        <Button title="Gửi báo cáo" onPress={handleSubmit} loading={submitting} />
        <Button title="Hủy" variant="outline" onPress={() => router.back()} />
      </View>
    </Screen>
  );
}
