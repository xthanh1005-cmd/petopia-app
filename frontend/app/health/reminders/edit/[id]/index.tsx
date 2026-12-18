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
import { DatePickerField, TextInput } from '@/components/ui/TextInput';
import { useAuth } from '@/hooks/useAuth';
import { healthService } from '@/services/health.service';
import { petService } from '@/services/pet.service';
import { Pet, ReminderRepeatType } from '@/types/models';
import { REMINDER_TYPES, REPEAT_TYPES } from '@/utils/format';
import { extractApiError, getFieldError, validateRequired } from '@/utils/validation';

export default function EditHealthReminderScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [pets, setPets] = useState<Pet[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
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
      requireAuth(`/health/reminders/edit/${id}`);
    }
  }, [id, isAuthenticated, isLoading, requireAuth]);

  const loadData = async () => {
    setLoading(true);
    setError(null);
    try {
      const [reminder, petsRes] = await Promise.all([
        healthService.getReminder(id),
        petService.getMyPets({ per_page: 50 }).catch(() => ({ data: [] })),
      ]);
      setPets(petsRes.data);
      setPetId(reminder.pet_id);
      setTitle(reminder.title);
      setReminderType(reminder.reminder_type);
      setReminderDate(reminder.reminder_date.slice(0, 19).replace('T', ' '));
      setRepeatType(reminder.repeat_type);
      setNote(reminder.note ?? '');
    } catch (err) {
      setError(extractApiError(err).message);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    if (id && isAuthenticated) void loadData();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [id, isAuthenticated]);

  const handleSubmit = async () => {
    const errors: Record<string, string | undefined> = {
      title: validateRequired(title, 'tiêu đề lịch nhắc'),
      reminder_date: validateRequired(reminderDate, 'ngày giờ nhắc'),
    };
    setLocalErrors(errors);
    setApiErrors(undefined);
    if (Object.values(errors).some(Boolean) || !petId) return;

    setSubmitting(true);
    try {
      await healthService.updateReminder(id, {
        pet_id: petId,
        title: title.trim(),
        reminder_type: reminderType,
        reminder_date: reminderDate.trim(),
        repeat_type: repeatType,
        note: note.trim() || undefined,
      });
      showToast('Cập nhật lịch nhắc thành công!');
      router.replace('/health/reminders');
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
      <Header title="Chỉnh sửa lịch nhắc" className="px-0" />
      {loading ? (
        <Loading />
      ) : error ? (
        <ErrorView message={error} onRetry={loadData} />
      ) : (
        <>
          {pets.length > 0 && (
            <View className="mb-4">
              <Text className="mb-2 text-[13px] font-semibold text-navy">Thú cưng</Text>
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
            </View>
          )}

          <TextInput
            label="Tiêu đề lịch nhắc"
            required
            value={title}
            onChangeText={setTitle}
            error={getFieldError(apiErrors, 'title', localErrors.title)}
          />

          <View className="mb-4">
            <Text className="mb-2 text-[13px] font-semibold text-navy">Loại nhắc nhở</Text>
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
            label="Ghi chú"
            value={note}
            onChangeText={setNote}
            multiline
            error={getFieldError(apiErrors, 'note')}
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
