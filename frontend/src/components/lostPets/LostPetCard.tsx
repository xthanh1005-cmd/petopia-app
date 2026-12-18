import { Ionicons } from '@expo/vector-icons';
import React, { useState } from 'react';
import { Image, Pressable, Text, View } from 'react-native';
import { StatusBadge } from '@/components/lostPets/StatusBadge';
import { Button } from '@/components/ui/Button';
import { Chip } from '@/components/ui/Chip';
import { DatePickerField, ImagePickerField, TextInput } from '@/components/ui/TextInput';
import { LostPetPayload } from '@/services/lostPet.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { PickedFile } from '@/types/api';
import { LostPetReport, LostPetStatus, Pet } from '@/types/models';
import {
  formatCurrency,
  formatDateTime,
  resolveImageUrl,
  SPECIES_OPTIONS,
} from '@/utils/format';
import { getFieldError, validatePhone, validateRequired } from '@/utils/validation';

interface LostPetCardProps {
  report: LostPetReport;
  onPress?: () => void;
}

export function LostPetCard({ report, onPress }: LostPetCardProps) {
  const coverUri = resolveImageUrl(report.images?.[0] || report.pet?.avatar);

  return (
    <Pressable
      onPress={onPress}
      style={shadows.card}
      className="mb-3.5 rounded-3xl bg-white p-3.5 border border-slate-100 active:opacity-90"
    >
      <View className="flex-row">
        <View className="h-24 w-24 overflow-hidden rounded-2xl bg-pastel-pink mr-3.5">
          {coverUri ? (
            <Image source={{ uri: coverUri }} className="h-full w-full" resizeMode="cover" />
          ) : (
            <View className="flex-1 items-center justify-center">
              <Ionicons name="alert-circle-outline" size={30} color={colors.heart} />
            </View>
          )}
        </View>

        <View className="flex-1 justify-between">
          <View>
            <View className="flex-row items-center justify-between gap-2 mb-1">
              <StatusBadge status={report.status} />
              {Number(report.reward) > 0 && (
                <View className="rounded-full bg-pastel-yellow px-2.5 py-0.5">
                  <Text className="text-[11px] font-bold text-amber-700">
                    Hậu tạ {formatCurrency(report.reward)}
                  </Text>
                </View>
              )}
            </View>
            <Text className="text-[15px] font-bold text-navy" numberOfLines={2}>
              {report.title}
            </Text>
            <Text className="text-xs text-slate-sub mt-1" numberOfLines={1}>
              {report.species}
              {report.breed ? ` • ${report.breed}` : ''}
            </Text>
          </View>
        </View>
      </View>

      <View className="mt-3 pt-2.5 border-t border-slate-100 gap-1">
        <View className="flex-row items-center">
          <Ionicons name="location-outline" size={14} color={colors.primary} />
          <Text className="ml-1.5 text-xs text-navy flex-1" numberOfLines={1}>
            {report.last_seen_address}
          </Text>
        </View>
        <View className="flex-row items-center justify-between">
          <View className="flex-row items-center">
            <Ionicons name="time-outline" size={14} color={colors.textSecondary} />
            <Text className="ml-1.5 text-xs text-slate-sub">
              Mất lúc: {formatDateTime(report.lost_date)}
            </Text>
          </View>
          {report.distance_km !== undefined && (
            <Text className="text-xs font-semibold text-brand">{report.distance_km} km</Text>
          )}
        </View>
      </View>
    </Pressable>
  );
}

interface LostPetFormProps {
  initialValues?: LostPetReport | null;
  myPets?: Pet[];
  onSubmit: (payload: LostPetPayload) => Promise<void>;
  onCancel?: () => void;
  submitLabel?: string;
  apiErrors?: Record<string, string[]>;
  isEdit?: boolean;
}

const LOST_STATUS_OPTIONS: { value: LostPetStatus; label: string }[] = [
  { value: 'lost', label: 'Đang thất lạc' },
  { value: 'found', label: 'Đã tìm thấy' },
  { value: 'closed', label: 'Đã đóng tin' },
];

export function LostPetForm({
  initialValues,
  myPets = [],
  onSubmit,
  onCancel,
  submitLabel = 'Đăng tin báo thất lạc',
  apiErrors,
  isEdit = false,
}: LostPetFormProps) {
  const [petId, setPetId] = useState<number | null>(initialValues?.pet_id ?? null);
  const [title, setTitle] = useState(initialValues?.title ?? '');
  const [species, setSpecies] = useState(initialValues?.species ?? 'Chó');
  const [breed, setBreed] = useState(initialValues?.breed ?? '');
  const [description, setDescription] = useState(initialValues?.description ?? '');
  const [lastSeenAddress, setLastSeenAddress] = useState(
    initialValues?.last_seen_address ?? ''
  );
  const [lostDate, setLostDate] = useState(
    initialValues?.lost_date
      ? initialValues.lost_date.slice(0, 19).replace('T', ' ')
      : ''
  );
  const [latitude, setLatitude] = useState(
    initialValues?.latitude !== null && initialValues?.latitude !== undefined
      ? String(initialValues.latitude)
      : ''
  );
  const [longitude, setLongitude] = useState(
    initialValues?.longitude !== null && initialValues?.longitude !== undefined
      ? String(initialValues.longitude)
      : ''
  );
  const [contactPhone, setContactPhone] = useState(initialValues?.contact_phone ?? '');
  const [reward, setReward] = useState(
    initialValues?.reward !== null && initialValues?.reward !== undefined
      ? String(initialValues.reward)
      : ''
  );
  const [status, setStatus] = useState<LostPetStatus>(initialValues?.status ?? 'lost');
  const [existingImages, setExistingImages] = useState<string[]>(initialValues?.images ?? []);
  const [imageFiles, setImageFiles] = useState<PickedFile[]>([]);
  const [submitting, setSubmitting] = useState(false);
  const [localErrors, setLocalErrors] = useState<Record<string, string | undefined>>({});

  const handleSelectPet = (pet: Pet) => {
    if (petId === pet.id) {
      setPetId(null);
      return;
    }
    setPetId(pet.id);
    setSpecies(pet.species);
    if (pet.breed) setBreed(pet.breed);
  };

  const handleSubmit = async () => {
    const errors: Record<string, string | undefined> = {
      title: validateRequired(title, 'tiêu đề'),
      species: validateRequired(species, 'loài'),
      description: validateRequired(description, 'mô tả nhận dạng'),
      last_seen_address: validateRequired(lastSeenAddress, 'địa chỉ nhìn thấy lần cuối'),
      lost_date: validateRequired(lostDate, 'thời điểm thất lạc'),
      contact_phone: validatePhone(contactPhone, true),
    };
    setLocalErrors(errors);
    if (Object.values(errors).some(Boolean)) return;

    setSubmitting(true);
    try {
      await onSubmit({
        pet_id: petId,
        title: title.trim(),
        description: description.trim(),
        species: species.trim(),
        breed: breed.trim() || (isEdit ? null : undefined),
        last_seen_address: lastSeenAddress.trim(),
        lost_date: lostDate.trim(),
        latitude: latitude.trim() || (isEdit ? null : undefined),
        longitude: longitude.trim() || (isEdit ? null : undefined),
        contact_phone: contactPhone.trim(),
        reward: reward.trim() || (isEdit ? null : undefined),
        status: isEdit ? status : undefined,
        images: isEdit ? existingImages : undefined,
        image_files: imageFiles.length > 0 ? imageFiles : undefined,
      });
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <View className="pb-6">
      <Text className="mb-3 text-base font-bold text-navy">1. Thông tin thú cưng</Text>

      <ImagePickerField
        label="Hình ảnh nhận dạng"
        multiple
        files={imageFiles}
        onChangeFiles={setImageFiles}
        existingUrls={existingImages}
        onRemoveExistingUrl={(_, idx) =>
          setExistingImages((prev) => prev.filter((_, i) => i !== idx))
        }
        hint="Chọn ảnh rõ mặt hoặc đặc điểm nhận dạng"
      />

      {myPets.length > 0 && (
        <View className="mb-4">
          <Text className="mb-2 text-[13px] font-semibold text-navy">
            Chọn từ thú cưng của bạn (tùy chọn)
          </Text>
          <View className="flex-row flex-wrap gap-2">
            {myPets.map((pet) => (
              <Chip
                key={pet.id}
                label={pet.name}
                selected={petId === pet.id}
                onPress={() => handleSelectPet(pet)}
              />
            ))}
          </View>
        </View>
      )}

      <TextInput
        label="Tiêu đề tin báo"
        required
        value={title}
        onChangeText={setTitle}
        placeholder="VD: Tìm chó Poodle lông nâu lạc tại Bình Thạnh"
        error={getFieldError(apiErrors, 'title', localErrors.title)}
      />

      <View className="mb-4">
        <Text className="mb-2 text-[13px] font-semibold text-navy">
          Loài <Text className="text-rose-500">*</Text>
        </Text>
        <View className="flex-row flex-wrap gap-2">
          {SPECIES_OPTIONS.map((item) => (
            <Chip
              key={item}
              label={item}
              selected={species === item}
              onPress={() => setSpecies(item)}
            />
          ))}
        </View>
      </View>

      <TextInput
        label="Giống"
        value={breed}
        onChangeText={setBreed}
        placeholder="VD: Poodle Tiny, Husky..."
        error={getFieldError(apiErrors, 'breed')}
      />

      <TextInput
        label="Mô tả đặc điểm"
        required
        value={description}
        onChangeText={setDescription}
        multiline
        placeholder="Vòng cổ, màu lông, vết bớt hoặc tính cách khi gặp người lạ..."
        error={getFieldError(apiErrors, 'description', localErrors.description)}
      />

      <Text className="mt-2 mb-3 text-base font-bold text-navy">2. Nơi và thời gian</Text>

      <View className="rounded-2xl bg-pastel-blue/45 p-3 mb-4">
        <TextInput
          label="Địa chỉ nhìn thấy lần cuối"
          required
          value={lastSeenAddress}
          onChangeText={setLastSeenAddress}
          leftIcon="location-outline"
          placeholder="Số nhà, tên đường, phường/xã, quận/huyện..."
          containerClassName="mb-0"
          error={getFieldError(apiErrors, 'last_seen_address', localErrors.last_seen_address)}
        />
      </View>

      <DatePickerField
        label="Thời điểm thất lạc"
        required
        value={lostDate}
        onChange={setLostDate}
        mode="datetime"
        error={getFieldError(apiErrors, 'lost_date', localErrors.lost_date)}
      />

      <View className="flex-row gap-3">
        <View className="flex-1">
          <TextInput
            label="Vĩ độ (tùy chọn)"
            value={latitude}
            onChangeText={setLatitude}
            keyboardType="numeric"
            placeholder="10.7725"
            error={getFieldError(apiErrors, 'latitude')}
          />
        </View>
        <View className="flex-1">
          <TextInput
            label="Kinh độ (tùy chọn)"
            value={longitude}
            onChangeText={setLongitude}
            keyboardType="numeric"
            placeholder="106.6980"
            error={getFieldError(apiErrors, 'longitude')}
          />
        </View>
      </View>

      <Text className="mt-2 mb-3 text-base font-bold text-navy">3. Liên hệ & hậu tạ</Text>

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
        label="Tiền thưởng hậu tạ (VNĐ - tùy chọn)"
        value={reward}
        onChangeText={setReward}
        keyboardType="numeric"
        leftIcon="gift-outline"
        placeholder="VD: 2000000"
        error={getFieldError(apiErrors, 'reward')}
      />

      {isEdit && (
        <View className="mb-5">
          <Text className="mb-2 text-[13px] font-semibold text-navy">Trạng thái tin báo</Text>
          <View className="flex-row flex-wrap gap-2">
            {LOST_STATUS_OPTIONS.map((opt) => (
              <Chip
                key={opt.value}
                label={opt.label}
                selected={status === opt.value}
                onPress={() => setStatus(opt.value)}
              />
            ))}
          </View>
        </View>
      )}

      <View className="mt-2 gap-3">
        <Button title={submitLabel} onPress={handleSubmit} loading={submitting} />
        {onCancel && <Button title="Hủy" variant="outline" onPress={onCancel} />}
      </View>
    </View>
  );
}
