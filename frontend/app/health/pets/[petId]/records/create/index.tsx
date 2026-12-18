import { router, useLocalSearchParams } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { Text, View } from 'react-native';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { Button } from '@/components/ui/Button';
import { Chip } from '@/components/ui/Chip';
import { DatePickerField, ImagePickerField, TextInput } from '@/components/ui/TextInput';
import { useAuth } from '@/hooks/useAuth';
import { healthService } from '@/services/health.service';
import { PickedFile } from '@/types/api';
import { RECORD_TYPES } from '@/utils/format';
import { extractApiError, getFieldError, validateRequired } from '@/utils/validation';

export default function CreateHealthRecordScreen() {
  const { petId } = useLocalSearchParams<{ petId: string }>();
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [recordType, setRecordType] = useState('vaccination');
  const [title, setTitle] = useState('');
  const [recordDate, setRecordDate] = useState('');
  const [nextDueDate, setNextDueDate] = useState('');
  const [clinicName, setClinicName] = useState('');
  const [description, setDescription] = useState('');
  const [attachmentFiles, setAttachmentFiles] = useState<PickedFile[]>([]);
  const [submitting, setSubmitting] = useState(false);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();
  const [localErrors, setLocalErrors] = useState<Record<string, string | undefined>>({});

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth(`/health/pets/${petId}/records/create`);
    }
  }, [petId, isAuthenticated, isLoading, requireAuth]);

  const handleSubmit = async () => {
    const errors: Record<string, string | undefined> = {
      title: validateRequired(title, 'tiêu đề hồ sơ'),
      record_date: validateRequired(recordDate, 'ngày khám/tiêm'),
    };
    setLocalErrors(errors);
    setApiErrors(undefined);
    if (Object.values(errors).some(Boolean)) return;

    setSubmitting(true);
    try {
      const created = await healthService.createRecord(petId, {
        record_type: recordType,
        title: title.trim(),
        record_date: recordDate.trim(),
        next_due_date: nextDueDate.trim() || undefined,
        clinic_name: clinicName.trim() || undefined,
        description: description.trim() || undefined,
        attachment: attachmentFiles[0] ?? undefined,
      });
      showToast('Đã thêm hồ sơ sức khỏe!');
      router.replace(`/health/pets/${petId}/records/${created.id}`);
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
      <Header title="Thêm hồ sơ sức khỏe" className="px-0" />

      <View className="mb-4">
        <Text className="mb-2 text-[13px] font-semibold text-navy">
          Loại hồ sơ <Text className="text-rose-500">*</Text>
        </Text>
        <View className="flex-row flex-wrap gap-2">
          {RECORD_TYPES.map((t) => (
            <Chip
              key={t.value}
              label={t.label}
              selected={recordType === t.value}
              onPress={() => setRecordType(t.value)}
            />
          ))}
        </View>
      </View>

      <TextInput
        label="Tiêu đề"
        required
        value={title}
        onChangeText={setTitle}
        placeholder="VD: Tiêm phòng dại Rabisin"
        error={getFieldError(apiErrors, 'title', localErrors.title)}
      />

      <DatePickerField
        label="Ngày khám / tiêm"
        required
        value={recordDate}
        onChange={setRecordDate}
        mode="date"
        error={getFieldError(apiErrors, 'record_date', localErrors.record_date)}
      />

      <DatePickerField
        label="Ngày hẹn tiếp theo (tùy chọn)"
        value={nextDueDate}
        onChange={setNextDueDate}
        mode="date"
        error={getFieldError(apiErrors, 'next_due_date')}
      />

      <TextInput
        label="Phòng khám / Bệnh viện thú y (tùy chọn)"
        value={clinicName}
        onChangeText={setClinicName}
        placeholder="VD: Phòng khám Thú y Quận 1"
        error={getFieldError(apiErrors, 'clinic_name')}
      />

      <TextInput
        label="Mô tả & ghi chú bác sĩ"
        value={description}
        onChangeText={setDescription}
        multiline
        placeholder="Triệu chứng, thuốc điều trị, phản ứng sau tiêm..."
        error={getFieldError(apiErrors, 'description')}
      />

      <ImagePickerField
        label="Tệp / ảnh đính kèm (tùy chọn)"
        multiple={false}
        files={attachmentFiles}
        onChangeFiles={setAttachmentFiles}
        hint="Chọn ảnh đơn thuốc hoặc phiếu khám"
      />

      <View className="mt-2 gap-3 pb-6">
        <Button title="Lưu hồ sơ" onPress={handleSubmit} loading={submitting} />
        <Button title="Hủy" variant="outline" onPress={() => router.back()} />
      </View>
    </Screen>
  );
}
