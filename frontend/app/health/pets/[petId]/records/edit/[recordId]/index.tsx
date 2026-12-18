import { router, useLocalSearchParams } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { Text, View } from 'react-native';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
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

export default function EditHealthRecordScreen() {
  const { petId, recordId } = useLocalSearchParams<{ petId: string; recordId: string }>();
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [recordType, setRecordType] = useState('vaccination');
  const [title, setTitle] = useState('');
  const [recordDate, setRecordDate] = useState('');
  const [nextDueDate, setNextDueDate] = useState('');
  const [clinicName, setClinicName] = useState('');
  const [description, setDescription] = useState('');
  const [existingUrl, setExistingUrl] = useState<string | null>(null);
  const [attachmentFiles, setAttachmentFiles] = useState<PickedFile[]>([]);
  const [submitting, setSubmitting] = useState(false);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();
  const [localErrors, setLocalErrors] = useState<Record<string, string | undefined>>({});

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth(`/health/pets/${petId}/records/edit/${recordId}`);
    }
  }, [petId, recordId, isAuthenticated, isLoading, requireAuth]);

  const loadData = async () => {
    setLoading(true);
    setError(null);
    try {
      const rec = await healthService.getRecord(recordId);
      setRecordType(rec.record_type);
      setTitle(rec.title);
      setRecordDate(rec.record_date.slice(0, 10));
      setNextDueDate(rec.next_due_date ? rec.next_due_date.slice(0, 10) : '');
      setClinicName(rec.clinic_name ?? '');
      setDescription(rec.description ?? '');
      setExistingUrl(rec.attachment_url ?? null);
    } catch (err) {
      setError(extractApiError(err).message);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    if (recordId && isAuthenticated) void loadData();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [recordId, isAuthenticated]);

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
      await healthService.updateRecord(recordId, {
        record_type: recordType,
        title: title.trim(),
        record_date: recordDate.trim(),
        next_due_date: nextDueDate.trim() || undefined,
        clinic_name: clinicName.trim() || undefined,
        description: description.trim() || undefined,
        attachment: attachmentFiles[0] ?? undefined,
      });
      showToast('Cập nhật hồ sơ sức khỏe thành công!');
      router.replace(`/health/pets/${petId}/records/${recordId}`);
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
      <Header title="Chỉnh sửa hồ sơ sức khỏe" className="px-0" />
      {loading ? (
        <Loading />
      ) : error ? (
        <ErrorView message={error} onRetry={loadData} />
      ) : (
        <>
          <View className="mb-4">
            <Text className="mb-2 text-[13px] font-semibold text-navy">Loại hồ sơ</Text>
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
            label="Ngày hẹn tiếp theo"
            value={nextDueDate}
            onChange={setNextDueDate}
            mode="date"
            error={getFieldError(apiErrors, 'next_due_date')}
          />

          <TextInput
            label="Phòng khám"
            value={clinicName}
            onChangeText={setClinicName}
            error={getFieldError(apiErrors, 'clinic_name')}
          />

          <TextInput
            label="Mô tả & ghi chú"
            value={description}
            onChangeText={setDescription}
            multiline
            error={getFieldError(apiErrors, 'description')}
          />

          <ImagePickerField
            label="Tệp / ảnh đính kèm"
            multiple={false}
            files={attachmentFiles}
            onChangeFiles={setAttachmentFiles}
            existingUrls={existingUrl && attachmentFiles.length === 0 ? [existingUrl] : []}
            hint="Chọn ảnh mới để thay thế"
          />

          <View className="mt-2 gap-3 pb-6">
            <Button title="Lưu thay đổi" onPress={handleSubmit} loading={submitting} />
            <Button title="Hủy" variant="outline" onPress={() => router.back()} />
          </View>
        </>
      )}
    </Screen>
  );
}
