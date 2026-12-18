import { router, useFocusEffect } from 'expo-router';
import React, { useCallback, useEffect, useState } from 'react';
import { Text, View } from 'react-native';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { Button } from '@/components/ui/Button';
import { Chip } from '@/components/ui/Chip';
import { DatePickerField, TextInput } from '@/components/ui/TextInput';
import { useAuth } from '@/hooks/useAuth';
import { healthService } from '@/services/health.service';
import { petService } from '@/services/pet.service';
import { Pet, ReminderRepeatType } from '@/types/models';
import { REMINDER_TYPES, REPEAT_TYPES } from '@/utils/format';
import { extractApiError, getFieldError, validateRequired } from '@/utils/validation';

export default function CreateHealthReminderScreen() {
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [pets, setPets] = useState<Pet[]>([]);
  const [loadingPets, setLoadingPets] = useState(true);
  const [petId, setPetId] = useState<number | null>(null);
  const [title, setTitle] = useState('');
  const [reminderType, setReminderType] = useState('vaccine');
  const [reminderDate, setReminderDate] = useState('');
  const [repeatType, setRepeatType] = useState<ReminderRepeatType>('none');
  const [note, setNote] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();
  const [localErrors, setLocalErrors] = useState<Record<string, string | undefined>>({});

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth('/health/reminders/create');
    }
  }, [isAuthenticated, isLoading, requireAuth]);

  useFocusEffect(
    useCallback(() => {
      if (!isAuthenticated) return;
      petService
        .getMyPets({ per_page: 50 })
        .then((res) => {
          setPets(res.data);
          setPetId((prev) => prev ?? res.data[0]?.id ?? null);
        })
        .catch(() => {})
        .finally(() => setLoadingPets(false));
    }, [isAuthenticated])
  );

  const handleSubmit = async () => {
    const errors: Record<string, string | undefined> = {
      pet_id: !petId ? 'Vui lòng chọn thú cưng.' : undefined,
      title: validateRequired(title, 'tiêu đề lịch nhắc'),
      reminder_date: validateRequired(reminderDate, 'ngày giờ nhắc'),
    };
    setLocalErrors(errors);
    setApiErrors(undefined);
    if (Object.values(errors).some(Boolean) || !petId) return;

    setSubmitting(true);
    try {
      await healthService.createReminder({
        pet_id: petId,
        title: title.trim(),
        reminder_type: reminderType,
        reminder_date: reminderDate.trim(),
        repeat_type: repeatType,
        note: note.trim() || undefined,
      });
      showToast('Đã tạo lịch nhắc chăm sóc!');
      router.replace('/health/reminders');
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    } finally {
      setSubmitting(false);
    }
  };

  if (loadingPets) {
    return (
      <Screen>
        <Header title="Tạo lịch nhắc" />
        <Loading />
      </Screen>
    );
  }

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Tạo lịch nhắc chăm sóc" className="px-0" />

      <View className="mb-4">
        <Text className="mb-2 text-[13px] font-semibold text-navy">
          Chọn thú cưng <Text className="text-rose-500">*</Text>
        </Text>
        {pets.length > 0 ? (
          <View className="flex-row flex-wrap gap-2">
            {pets.map((p) => (
              <Chip
                key={p.id}
                label={p.name}
                selected={petId === p.id}
                onPress={() => setPetId(p.id)}
              />
            ))}
          </View>
        ) : (
          <View className="rounded-2xl bg-pastel-yellow p-3.5">
            <Text className="text-xs text-navy mb-2">Bạn chưa có hồ sơ thú cưng nào.</Text>
            <Button
              title="Thêm thú cưng"
              size="sm"
              fullWidth={false}
              onPress={() => router.push('/pets/create')}
            />
          </View>
        )}
        {getFieldError(apiErrors, 'pet_id', localErrors.pet_id) ? (
          <Text className="mt-1 text-xs font-medium text-rose-600">
            {getFieldError(apiErrors, 'pet_id', localErrors.pet_id)}
          </Text>
        ) : null}
      </View>

      <TextInput
        label="Tiêu đề lịch nhắc"
        required
        value={title}
        onChangeText={setTitle}
        placeholder="VD: Tiêm nhắc lại vaccine 7 bệnh"
        error={getFieldError(apiErrors, 'title', localErrors.title)}
      />

      <View className="mb-4">
        <Text className="mb-2 text-[13px] font-semibold text-navy">
          Loại nhắc nhở <Text className="text-rose-500">*</Text>
        </Text>
        <View className="flex-row flex-wrap gap-2">
          {REMINDER_TYPES.map((t) => (
            <Chip
              key={t.value}
              label={t.label}
              selected={reminderType === t.value}
              onPress={() => setReminderType(t.value)}
            />
          ))}
        </View>
      </View>

      <DatePickerField
        label="Ngày và giờ nhắc"
        required
        value={reminderDate}
        onChange={setReminderDate}
        mode="datetime"
        error={getFieldError(apiErrors, 'reminder_date', localErrors.reminder_date)}
      />

      <View className="mb-4">
        <Text className="mb-2 text-[13px] font-semibold text-navy">Chu kỳ lặp lại</Text>
        <View className="flex-row flex-wrap gap-2">
          {REPEAT_TYPES.map((r) => (
            <Chip
              key={r.value}
              label={r.label}
              selected={repeatType === r.value}
              onPress={() => setRepeatType(r.value)}
            />
          ))}
        </View>
      </View>

      <TextInput
        label="Ghi chú (tùy chọn)"
        value={note}
        onChangeText={setNote}
        multiline
        placeholder="Chuẩn bị sổ tiêm, nhịn ăn trước khi khám..."
        error={getFieldError(apiErrors, 'note')}
      />

      <View className="mt-2 gap-3 pb-6">
        <Button title="Lưu lịch nhắc" onPress={handleSubmit} loading={submitting} />
        <Button title="Hủy" variant="outline" onPress={() => router.back()} />
      </View>
    </Screen>
  );
}
