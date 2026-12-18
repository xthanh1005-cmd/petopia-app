import { Ionicons } from '@expo/vector-icons';
import React, { useEffect, useState } from 'react';
import { Text, View } from 'react-native';
import { Button } from '@/components/ui/Button';
import { ImagePickerField, TextInput } from '@/components/ui/TextInput';
import { AdoptionRequestPayload } from '@/services/adoption.service';
import { colors } from '@/theme/colors';
import { PickedFile } from '@/types/api';
import { getFieldError, validatePhone, validateRequired } from '@/utils/validation';

interface AdoptionRequestFormProps {
  defaultPhone?: string | null;
  onSubmit: (payload: AdoptionRequestPayload) => Promise<void>;
  onCancel?: () => void;
  apiErrors?: Record<string, string[]>;
}

export function AdoptionRequestForm({
  defaultPhone,
  onSubmit,
  onCancel,
  apiErrors,
}: AdoptionRequestFormProps) {
  const [message, setMessage] = useState('');
  const [contactPhone, setContactPhone] = useState(defaultPhone ?? '');
  const [livingConditions, setLivingConditions] = useState('');
  const [experience, setExperience] = useState('');
  const [livingImageFiles, setLivingImageFiles] = useState<PickedFile[]>([]);
  const [submitting, setSubmitting] = useState(false);
  const [localErrors, setLocalErrors] = useState<Record<string, string | undefined>>({});

  useEffect(() => {
    if (defaultPhone) {
      setContactPhone((prev) => prev || defaultPhone);
    }
  }, [defaultPhone]);

  const handleSubmit = async () => {
    const errors: Record<string, string | undefined> = {
      message: validateRequired(message, 'lời nhắn gửi chủ nuôi'),
      contact_phone: validatePhone(contactPhone, true),
    };
    setLocalErrors(errors);
    if (Object.values(errors).some(Boolean)) return;

    setSubmitting(true);
    try {
      await onSubmit({
        message: message.trim(),
        contact_phone: contactPhone.trim(),
        living_conditions: livingConditions.trim() || undefined,
        experience: experience.trim() || undefined,
        living_image_files: livingImageFiles.length > 0 ? livingImageFiles : undefined,
      });
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <View className="pb-6">
      <View className="mb-4 flex-row items-start rounded-2xl bg-pastel-blue p-3.5">
        <Ionicons name="shield-checkmark-outline" size={20} color={colors.primary} />
        <Text className="ml-2.5 flex-1 text-xs leading-5 text-navy">
          Thông tin nơi ở và kinh nghiệm giúp chủ hiện tại yên tâm bé sẽ có mái ấm an toàn và phù hợp.
        </Text>
      </View>

      <TextInput
        label="Lời nhắn gửi chủ nuôi"
        required
        value={message}
        onChangeText={setMessage}
        multiline
        placeholder="Chia sẻ lý do bạn muốn đón bé về nhà..."
        error={getFieldError(apiErrors, 'message', localErrors.message)}
      />

      <TextInput
        label="Số điện thoại liên hệ"
        required
        value={contactPhone}
        onChangeText={setContactPhone}
        keyboardType="phone-pad"
        leftIcon="call-outline"
        placeholder="0912345678"
        error={getFieldError(apiErrors, 'contact_phone', localErrors.contact_phone)}
      />

      <TextInput
        label="Điều kiện nơi ở (tùy chọn)"
        value={livingConditions}
        onChangeText={setLivingConditions}
        multiline
        placeholder="VD: Căn hộ có lưới an toàn ban công, không gian riêng cho bé..."
        error={getFieldError(apiErrors, 'living_conditions')}
      />

      <TextInput
        label="Kinh nghiệm chăm sóc thú cưng (tùy chọn)"
        value={experience}
        onChangeText={setExperience}
        multiline
        placeholder="VD: Từng nuôi mèo 3 năm, hiểu cách chăm sóc dinh dưỡng..."
        error={getFieldError(apiErrors, 'experience')}
      />

      <ImagePickerField
        label="Ảnh không gian sống (tùy chọn)"
        multiple
        files={livingImageFiles}
        onChangeFiles={setLivingImageFiles}
        hint="Thêm ảnh khu vực sinh hoạt của bé"
      />

      <View className="mt-2 gap-3">
        <Button title="Gửi yêu cầu nhận nuôi" onPress={handleSubmit} loading={submitting} />
        {onCancel && <Button title="Hủy" variant="outline" onPress={onCancel} />}
      </View>
    </View>
  );
}
