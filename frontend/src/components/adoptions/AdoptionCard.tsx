import { Ionicons } from '@expo/vector-icons';
import React, { useState } from 'react';
import { Image, Pressable, Text, View } from 'react-native';
import { StatusBadge } from '@/components/lostPets/StatusBadge';
import { Button } from '@/components/ui/Button';
import { Chip } from '@/components/ui/Chip';
import { DatePickerField, ImagePickerField, TextInput } from '@/components/ui/TextInput';
import { AdoptionPostPayload } from '@/services/adoption.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { PickedFile } from '@/types/api';
import { AdoptionPost, AdoptionStatus, Pet, PetGender } from '@/types/models';
import {
  getGenderLabel,
  PET_GENDER_OPTIONS,
  resolveImageUrl,
  SPECIES_OPTIONS,
} from '@/utils/format';
import { getFieldError, validatePhone, validateRequired } from '@/utils/validation';

interface AdoptionCardProps {
  post: AdoptionPost;
  index?: number;
  variant?: 'grid' | 'list';
  onPress?: () => void;
}

export function AdoptionCard({
  post,
  index = 0,
  variant = 'grid',
  onPress,
}: AdoptionCardProps) {
  const pastelBg = index % 2 === 0 ? 'bg-pastel-yellow' : 'bg-pastel-green';
  const coverUri = resolveImageUrl(post.images?.[0] || post.pet?.avatar);

  if (variant === 'grid') {
    return (
      <Pressable
        onPress={onPress}
        style={shadows.card}
        className={`mb-3.5 w-[48%] rounded-[24px] p-3 ${pastelBg} active:opacity-90`}
      >
        <View className="relative h-32 w-full overflow-hidden rounded-[18px] bg-white/75 mb-2.5">
          {coverUri ? (
            <Image source={{ uri: coverUri }} className="h-full w-full" resizeMode="cover" />
          ) : (
            <View className="flex-1 items-center justify-center">
              <Ionicons name="paw" size={34} color={colors.warmYellow} />
            </View>
          )}
          <View className="absolute right-2 top-2 h-8 w-8 items-center justify-center rounded-full bg-white/95">
            <Ionicons
              name={post.status === 'adopted' ? 'heart' : 'heart-outline'}
              size={16}
              color={colors.heart}
            />
          </View>
        </View>

        <Text className="text-[14px] font-bold text-navy" numberOfLines={1}>
          {post.pet?.name || post.title}
        </Text>
        <Text className="text-xs text-slate-sub mt-0.5" numberOfLines={1}>
          {post.breed || post.species} • {getGenderLabel(post.gender)}
        </Text>
        <View className="mt-1.5 flex-row items-center justify-between">
          <Text className="text-[11px] font-medium text-slate-sub flex-1" numberOfLines={1}>
            {post.age_description || post.species}
          </Text>
          {post.status !== 'available' && <StatusBadge status={post.status} />}
        </View>
      </Pressable>
    );
  }

  return (
    <Pressable
      onPress={onPress}
      style={shadows.card}
      className="mb-3.5 flex-row rounded-3xl bg-white p-3.5 border border-slate-100 active:opacity-90"
    >
      <View className={`h-24 w-24 overflow-hidden rounded-2xl ${pastelBg} mr-3.5`}>
        {coverUri ? (
          <Image source={{ uri: coverUri }} className="h-full w-full" resizeMode="cover" />
        ) : (
          <View className="flex-1 items-center justify-center">
            <Ionicons name="paw" size={28} color={colors.warmYellow} />
          </View>
        )}
      </View>

      <View className="flex-1 justify-between">
        <View>
          <View className="flex-row items-center justify-between gap-2 mb-1">
            <StatusBadge status={post.status} />
            <Text className="text-[11px] text-slate-sub">
              {post.requests_count ?? 0} yêu cầu
            </Text>
          </View>
          <Text className="text-[15px] font-bold text-navy" numberOfLines={2}>
            {post.title}
          </Text>
          <Text className="text-xs text-slate-sub mt-1" numberOfLines={1}>
            {post.species}
            {post.breed ? ` • ${post.breed}` : ''} • {getGenderLabel(post.gender)}
          </Text>
        </View>

        <View className="mt-2 flex-row items-center justify-between">
          <Text className="text-xs font-medium text-navy" numberOfLines={1}>
            Đăng bởi {post.user?.full_name || 'Thành viên'}
          </Text>
          {post.age_description ? (
            <Text className="text-[11px] font-semibold text-brand">{post.age_description}</Text>
          ) : null}
        </View>
      </View>
    </Pressable>
  );
}

interface AdoptionPostFormProps {
  initialValues?: AdoptionPost | null;
  myPets?: Pet[];
  onSubmit: (payload: AdoptionPostPayload) => Promise<void>;
  onCancel?: () => void;
  submitLabel?: string;
  apiErrors?: Record<string, string[]>;
  isEdit?: boolean;
}

const ADOPTION_STATUS_OPTIONS: { value: AdoptionStatus; label: string }[] = [
  { value: 'available', label: 'Sẵn sàng' },
  { value: 'pending', label: 'Đang chờ duyệt' },
  { value: 'adopted', label: 'Đã nhận nuôi' },
  { value: 'closed', label: 'Đã đóng' },
];

export function AdoptionPostForm({
  initialValues,
  myPets = [],
  onSubmit,
  onCancel,
  submitLabel = 'Đăng tin nhận nuôi',
  apiErrors,
  isEdit = false,
}: AdoptionPostFormProps) {
  const [petId, setPetId] = useState<number | null>(initialValues?.pet_id ?? null);
  const [title, setTitle] = useState(initialValues?.title ?? '');
  const [species, setSpecies] = useState(initialValues?.species ?? 'Mèo');
  const [breed, setBreed] = useState(initialValues?.breed ?? '');
  const [ageDescription, setAgeDescription] = useState(initialValues?.age_description ?? '');
  const [gender, setGender] = useState<PetGender>(initialValues?.gender ?? 'unknown');
  const [healthStatus, setHealthStatus] = useState(initialValues?.health_status ?? '');
  const [adoptionConditions, setAdoptionConditions] = useState(
    initialValues?.adoption_conditions ?? ''
  );
  const [description, setDescription] = useState(initialValues?.description ?? '');
  const [contactPhone, setContactPhone] = useState(initialValues?.contact_phone ?? '');
  const [status, setStatus] = useState<AdoptionStatus>(initialValues?.status ?? 'available');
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
    if (!breed && pet.breed) setBreed(pet.breed);
    setGender(pet.gender);
  };

  const handleSubmit = async () => {
    const errors: Record<string, string | undefined> = {
      title: validateRequired(title, 'tiêu đề tin'),
      species: validateRequired(species, 'loài'),
      description: validateRequired(description, 'mô tả chi tiết'),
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
        age_description: ageDescription.trim() || (isEdit ? null : undefined),
        gender,
        health_status: healthStatus.trim() || (isEdit ? null : undefined),
        adoption_conditions: adoptionConditions.trim() || (isEdit ? null : undefined),
        contact_phone: contactPhone.trim(),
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
      <ImagePickerField
        label="Hình ảnh thú cưng"
        multiple
        files={imageFiles}
        onChangeFiles={setImageFiles}
        existingUrls={existingImages}
        onRemoveExistingUrl={(_, idx) =>
          setExistingImages((prev) => prev.filter((_, i) => i !== idx))
        }
        hint="Chọn ảnh rõ nét để bé dễ tìm chủ mới"
      />

      {myPets.length > 0 && (
        <View className="mb-4">
          <Text className="mb-2 text-[13px] font-semibold text-navy">
            Liên kết thú cưng có sẵn (tùy chọn)
          </Text>
          <View className="flex-row flex-wrap gap-2">
            {myPets.map((pet) => (
              <Chip
                key={pet.id}
                label={`${pet.name} (${pet.species})`}
                selected={petId === pet.id}
                onPress={() => handleSelectPet(pet)}
              />
            ))}
          </View>
        </View>
      )}

      <TextInput
        label="Tiêu đề tin nhận nuôi"
        required
        value={title}
        onChangeText={setTitle}
        placeholder="VD: Tìm chủ yêu thương cho bé mèo mướp..."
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
        label="Mô tả chi tiết"
        required
        value={description}
        onChangeText={setDescription}
        multiline
        placeholder="Hoàn cảnh, tính cách, thói quen sinh hoạt của bé..."
        error={getFieldError(apiErrors, 'description', localErrors.description)}
      />

      <TextInput
        label="Số điện thoại liên hệ"
        required
        value={contactPhone}
        onChangeText={setContactPhone}
        keyboardType="phone-pad"
        placeholder="0912345678"
        leftIcon="call-outline"
        error={getFieldError(apiErrors, 'contact_phone', localErrors.contact_phone)}
      />

      <View className="flex-row gap-3">
        <View className="flex-1">
          <TextInput
            label="Giống"
            value={breed}
            onChangeText={setBreed}
            placeholder="Mèo mướp, Poodle..."
            error={getFieldError(apiErrors, 'breed')}
          />
        </View>
        <View className="flex-1">
          <TextInput
            label="Độ tuổi"
            value={ageDescription}
            onChangeText={setAgeDescription}
            placeholder="Khoảng 3 tháng"
            error={getFieldError(apiErrors, 'age_description')}
          />
        </View>
      </View>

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

      <TextInput
        label="Tình trạng sức khỏe"
        value={healthStatus}
        onChangeText={setHealthStatus}
        placeholder="Đã tiêm phòng, tẩy giun..."
        error={getFieldError(apiErrors, 'health_status')}
      />

      <TextInput
        label="Điều kiện nhận nuôi"
        value={adoptionConditions}
        onChangeText={setAdoptionConditions}
        multiline
        placeholder="Cam kết nuôi trong nhà, không thả rông..."
        error={getFieldError(apiErrors, 'adoption_conditions')}
      />

      {isEdit && (
        <View className="mb-5">
          <Text className="mb-2 text-[13px] font-semibold text-navy">Trạng thái tin</Text>
          <View className="flex-row flex-wrap gap-2">
            {ADOPTION_STATUS_OPTIONS.map((opt) => (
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
