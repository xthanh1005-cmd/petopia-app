import { Ionicons } from '@expo/vector-icons';
import React, { useState } from 'react';
import { Image, Pressable, Text, View } from 'react-native';
import { StatusBadge } from '@/components/lostPets/StatusBadge';
import { Button } from '@/components/ui/Button';
import { Chip } from '@/components/ui/Chip';
import { DatePickerField, ImagePickerField, TextInput } from '@/components/ui/TextInput';
import { PetPayload } from '@/services/pet.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { PickedFile } from '@/types/api';
import { Pet, PetGender, PetStatus } from '@/types/models';
import {
  formatPetAge,
  getGenderLabel,
  PET_GENDER_OPTIONS,
  resolveImageUrl,
  SPECIES_OPTIONS,
} from '@/utils/format';
import { getFieldError, validateRequired } from '@/utils/validation';

interface PetCardProps {
  pet: Pet;
  index?: number;
  onPress?: () => void;
  showStatus?: boolean;
}

export function PetCard({ pet, index = 0, onPress, showStatus = false }: PetCardProps) {
  const pastelClass = index % 2 === 0 ? 'bg-pastel-yellow' : 'bg-pastel-green';
  const imageUri = resolveImageUrl(pet.avatar || pet.images?.[0]?.image_url);

  return (
    <Pressable
      onPress={onPress}
      style={shadows.card}
      className={`mb-3.5 w-[48%] rounded-[24px] p-3 ${pastelClass} active:opacity-90`}
    >
      <View className="relative h-32 w-full overflow-hidden rounded-[18px] bg-white/70 mb-2.5">
        {imageUri ? (
          <Image source={{ uri: imageUri }} className="h-full w-full" resizeMode="cover" />
        ) : (
          <View className="flex-1 items-center justify-center">
            <Ionicons name="paw" size={34} color={colors.warmYellow} />
          </View>
        )}

        <View className="absolute right-2 top-2 h-8 w-8 items-center justify-center rounded-full bg-white/95">
          <Ionicons
            name={pet.gender === 'female' ? 'female' : pet.gender === 'male' ? 'male' : 'paw'}
            size={15}
            color={pet.gender === 'female' ? colors.heart : colors.primary}
          />
        </View>
      </View>

      <Text className="text-[15px] font-bold text-navy" numberOfLines={1}>
        {pet.name}
      </Text>
      <Text className="text-xs text-slate-sub mt-0.5" numberOfLines={1}>
        {pet.breed || pet.species} • {getGenderLabel(pet.gender)}
      </Text>
      <Text className="text-[11px] font-medium text-slate-sub mt-0.5" numberOfLines={1}>
        {formatPetAge(pet.date_of_birth)}
      </Text>

      {showStatus && (
        <View className="mt-2 self-start">
          <StatusBadge status={pet.status} />
        </View>
      )}
    </Pressable>
  );
}

interface PetFormProps {
  initialValues?: Pet | null;
  onSubmit: (payload: PetPayload) => Promise<void>;
  onCancel?: () => void;
  submitLabel?: string;
  apiErrors?: Record<string, string[]>;
  isEdit?: boolean;
}

const PET_STATUS_OPTIONS: { value: PetStatus; label: string }[] = [
  { value: 'active', label: 'Đang nuôi' },
  { value: 'lost', label: 'Thất lạc' },
  { value: 'adopted', label: 'Đã nhận nuôi' },
  { value: 'deceased', label: 'Đã mất' },
];

export function PetForm({
  initialValues,
  onSubmit,
  onCancel,
  submitLabel = 'Lưu hồ sơ',
  apiErrors,
  isEdit = false,
}: PetFormProps) {
  const [name, setName] = useState(initialValues?.name ?? '');
  const [species, setSpecies] = useState(initialValues?.species ?? 'Chó');
  const [breed, setBreed] = useState(initialValues?.breed ?? '');
  const [gender, setGender] = useState<PetGender>(initialValues?.gender ?? 'unknown');
  const [dateOfBirth, setDateOfBirth] = useState(
    initialValues?.date_of_birth ? initialValues.date_of_birth.slice(0, 10) : ''
  );
  const [weight, setWeight] = useState(
    initialValues?.weight !== null && initialValues?.weight !== undefined
      ? String(initialValues.weight)
      : ''
  );
  const [height, setHeight] = useState(
    initialValues?.height !== null && initialValues?.height !== undefined
      ? String(initialValues.height)
      : ''
  );
  const [color, setColor] = useState(initialValues?.color ?? '');
  const [description, setDescription] = useState(initialValues?.description ?? '');
  const [status, setStatus] = useState<PetStatus>(initialValues?.status ?? 'active');
  const [avatarFiles, setAvatarFiles] = useState<PickedFile[]>([]);
  const [galleryFiles, setGalleryFiles] = useState<PickedFile[]>([]);
  const [submitting, setSubmitting] = useState(false);
  const [localErrors, setLocalErrors] = useState<Record<string, string | undefined>>({});

  const handlePressSubmit = async () => {
    const errors: Record<string, string | undefined> = {
      name: validateRequired(name, 'tên thú cưng'),
      species: validateRequired(species, 'loài thú cưng'),
    };
    setLocalErrors(errors);
    if (Object.values(errors).some(Boolean)) return;

    setSubmitting(true);
    try {
      await onSubmit({
        name: name.trim(),
        species: species.trim(),
        breed: breed.trim() || (isEdit ? null : undefined),
        gender,
        date_of_birth: dateOfBirth.trim() || (isEdit ? null : undefined),
        weight: weight.trim() || (isEdit ? null : undefined),
        height: height.trim() || (isEdit ? null : undefined),
        color: color.trim() || (isEdit ? null : undefined),
        description: description.trim() || (isEdit ? null : undefined),
        status,
        avatar: avatarFiles[0] ?? undefined,
        image_files: !isEdit && galleryFiles.length > 0 ? galleryFiles : undefined,
      });
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <View className="pb-6">
      <ImagePickerField
        label="Ảnh đại diện thú cưng"
        multiple={false}
        files={avatarFiles}
        onChangeFiles={setAvatarFiles}
        existingUrls={initialValues?.avatar && avatarFiles.length === 0 ? [initialValues.avatar] : []}
        hint="Chọn ảnh đại diện cho bé"
      />

      {!isEdit && (
        <ImagePickerField
          label="Thư viện ảnh (tùy chọn)"
          multiple
          files={galleryFiles}
          onChangeFiles={setGalleryFiles}
          hint="Thêm nhiều ảnh kỷ niệm"
        />
      )}

      <TextInput
        label="Tên thú cưng"
        required
        value={name}
        onChangeText={setName}
        placeholder="VD: Bơ, Miu Miu..."
        error={getFieldError(apiErrors, 'name', localErrors.name)}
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
        placeholder="VD: Poodle Tiny, Anh lông ngắn..."
        error={getFieldError(apiErrors, 'breed')}
      />

      <View className="mb-4">
        <Text className="mb-2 text-[13px] font-semibold text-navy">Giới tính</Text>
        <View className="flex-row flex-wrap gap-2">
          {PET_GENDER_OPTIONS.map((opt) => (
            <Chip
              key={opt.value}
              label={opt.label}
              selected={gender === opt.value}
              onPress={() => setGender(opt.value)}
            />
          ))}
        </View>
      </View>

      <DatePickerField
        label="Ngày sinh"
        value={dateOfBirth}
        onChange={setDateOfBirth}
        mode="date"
        error={getFieldError(apiErrors, 'date_of_birth')}
      />

      <View className="flex-row gap-3">
        <View className="flex-1">
          <TextInput
            label="Cân nặng (kg)"
            value={weight}
            onChangeText={setWeight}
            keyboardType="decimal-pad"
            placeholder="4.2"
            error={getFieldError(apiErrors, 'weight')}
          />
        </View>
        <View className="flex-1">
          <TextInput
            label="Chiều cao (cm)"
            value={height}
            onChangeText={setHeight}
            keyboardType="decimal-pad"
            placeholder="26.5"
            error={getFieldError(apiErrors, 'height')}
          />
        </View>
      </View>

      <TextInput
        label="Màu lông"
        value={color}
        onChangeText={setColor}
        placeholder="VD: Nâu đỏ, Vàng trắng..."
        error={getFieldError(apiErrors, 'color')}
      />

      <TextInput
        label="Mô tả tính cách & thói quen"
        value={description}
        onChangeText={setDescription}
        multiline
        placeholder="Chia sẻ sở thích ăn uống, tính cách của bé..."
        error={getFieldError(apiErrors, 'description')}
      />

      {isEdit && (
        <View className="mb-5">
          <Text className="mb-2 text-[13px] font-semibold text-navy">Trạng thái</Text>
          <View className="flex-row flex-wrap gap-2">
            {PET_STATUS_OPTIONS.map((opt) => (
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
        <Button title={submitLabel} onPress={handlePressSubmit} loading={submitting} />
        {onCancel && <Button title="Hủy" variant="outline" onPress={onCancel} />}
      </View>
    </View>
  );
}
