import { Ionicons } from '@expo/vector-icons';
import React, { useState } from 'react';
import { Image, Pressable, Text, View } from 'react-native';
import { StatusBadge } from '@/components/lostPets/StatusBadge';
import { Button } from '@/components/ui/Button';
import { Chip } from '@/components/ui/Chip';
import { ImagePickerField, TextInput } from '@/components/ui/TextInput';
import { StorePayload } from '@/services/store.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { PickedFile } from '@/types/api';
import { PetStore, PetStoreCategory } from '@/types/models';
import { resolveImageUrl } from '@/utils/format';
import { getFieldError, validatePhone, validateRequired } from '@/utils/validation';

interface StoreCardProps {
  store: PetStore;
  onPress?: () => void;
  showStatus?: boolean;
}

export function StoreCard({ store, onPress, showStatus = false }: StoreCardProps) {
  const coverUri = resolveImageUrl(store.images?.[0]?.image_url);
  const avgRating = store.reviews_avg_rating ? Number(store.reviews_avg_rating).toFixed(1) : '0.0';

  return (
    <Pressable
      onPress={onPress}
      style={shadows.card}
      className="mb-3.5 overflow-hidden rounded-3xl bg-white border border-slate-100 active:opacity-90"
    >
      <View className="relative h-40 w-full bg-pastel-blue">
        {coverUri ? (
          <Image source={{ uri: coverUri }} className="h-full w-full" resizeMode="cover" />
        ) : (
          <View className="flex-1 items-center justify-center">
            <Ionicons name="storefront-outline" size={40} color={colors.primary} />
          </View>
        )}

        {store.category?.name && (
          <View className="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1">
            <Text className="text-[11px] font-bold text-navy">{store.category.name}</Text>
          </View>
        )}

        <View className="absolute right-3 top-3 flex-row items-center rounded-full bg-white/95 px-2.5 py-1">
          <Ionicons name="star" size={13} color={colors.warmYellow} />
          <Text className="ml-1 text-xs font-bold text-navy">{avgRating}</Text>
          <Text className="ml-0.5 text-[11px] text-slate-sub">
            ({store.reviews_count ?? 0})
          </Text>
        </View>
      </View>

      <View className="p-4">
        <View className="flex-row items-center justify-between gap-2 mb-1">
          <Text className="text-[16px] font-bold text-navy flex-1" numberOfLines={1}>
            {store.name}
          </Text>
          {showStatus && <StatusBadge status={store.status} />}
        </View>

        <View className="flex-row items-center mt-1">
          <Ionicons name="location-outline" size={14} color={colors.primary} />
          <Text className="ml-1.5 text-xs text-slate-sub flex-1" numberOfLines={1}>
            {store.address}
          </Text>
        </View>

        <View className="mt-2.5 flex-row items-center justify-between">
          <View className="flex-row items-center">
            <Ionicons name="time-outline" size={14} color={colors.textSecondary} />
            <Text className="ml-1 text-xs text-slate-sub" numberOfLines={1}>
              {store.opening_hours || '08:00 - 21:00'}
            </Text>
          </View>
          <Text className="text-xs font-semibold text-brand">
            {store.services_count ?? 0} dịch vụ
          </Text>
        </View>
      </View>
    </Pressable>
  );
}

interface StoreFormProps {
  initialValues?: PetStore | null;
  categories: PetStoreCategory[];
  onSubmit: (payload: StorePayload) => Promise<void>;
  onCancel?: () => void;
  submitLabel?: string;
  apiErrors?: Record<string, string[]>;
  isEdit?: boolean;
}

export function StoreForm({
  initialValues,
  categories,
  onSubmit,
  onCancel,
  submitLabel = 'Lưu cửa hàng',
  apiErrors,
  isEdit = false,
}: StoreFormProps) {
  const [categoryId, setCategoryId] = useState<number | null>(
    initialValues?.category_id ?? categories[0]?.id ?? null
  );
  const [name, setName] = useState(initialValues?.name ?? '');
  const [phone, setPhone] = useState(initialValues?.phone ?? '');
  const [address, setAddress] = useState(initialValues?.address ?? '');
  const [provinceCode, setProvinceCode] = useState(initialValues?.province_code ?? '');
  const [districtCode, setDistrictCode] = useState(initialValues?.district_code ?? '');
  const [wardCode, setWardCode] = useState(initialValues?.ward_code ?? '');
  const [email, setEmail] = useState(initialValues?.email ?? '');
  const [website, setWebsite] = useState(initialValues?.website ?? '');
  const [openingHours, setOpeningHours] = useState(initialValues?.opening_hours ?? '');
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
  const [description, setDescription] = useState(initialValues?.description ?? '');
  const [imageFiles, setImageFiles] = useState<PickedFile[]>([]);
  const [submitting, setSubmitting] = useState(false);
  const [localErrors, setLocalErrors] = useState<Record<string, string | undefined>>({});

  const handleSubmit = async () => {
    const errors: Record<string, string | undefined> = {
      name: validateRequired(name, 'tên cửa hàng'),
      phone: validatePhone(phone, true),
      address: validateRequired(address, 'địa chỉ'),
      province_code: validateRequired(provinceCode, 'mã tỉnh/thành'),
      district_code: validateRequired(districtCode, 'mã quận/huyện'),
      ward_code: validateRequired(wardCode, 'mã phường/xã'),
    };
    setLocalErrors(errors);
    if (Object.values(errors).some(Boolean)) return;

    setSubmitting(true);
    try {
      await onSubmit({
        category_id: categoryId,
        name: name.trim(),
        phone: phone.trim(),
        address: address.trim(),
        province_code: provinceCode.trim(),
        district_code: districtCode.trim(),
        ward_code: wardCode.trim(),
        email: email.trim() || (isEdit ? null : undefined),
        website: website.trim() || (isEdit ? null : undefined),
        opening_hours: openingHours.trim() || (isEdit ? null : undefined),
        latitude: latitude.trim() || (isEdit ? null : undefined),
        longitude: longitude.trim() || (isEdit ? null : undefined),
        description: description.trim() || (isEdit ? null : undefined),
        image_files: !isEdit && imageFiles.length > 0 ? imageFiles : undefined,
      });
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <View className="pb-6">
      {!isEdit && (
        <ImagePickerField
          label="Ảnh bìa cửa hàng"
          multiple
          files={imageFiles}
          onChangeFiles={setImageFiles}
          hint="Chọn ảnh không gian hoặc bảng hiệu"
        />
      )}

      <TextInput
        label="Tên cửa hàng"
        required
        value={name}
        onChangeText={setName}
        placeholder="VD: Cửa hàng Thú cưng Hạnh Phúc"
        error={getFieldError(apiErrors, 'name', localErrors.name)}
      />

      {categories.length > 0 && (
        <View className="mb-4">
          <Text className="mb-2 text-[13px] font-semibold text-navy">Danh mục cửa hàng</Text>
          <View className="flex-row flex-wrap gap-2">
            {categories.map((cat) => (
              <Chip
                key={cat.id}
                label={cat.name}
                selected={categoryId === cat.id}
                onPress={() => setCategoryId(cat.id)}
              />
            ))}
          </View>
        </View>
      )}

      <TextInput
        label="Số điện thoại"
        required
        value={phone}
        onChangeText={setPhone}
        keyboardType="phone-pad"
        leftIcon="call-outline"
        placeholder="0945678901"
        error={getFieldError(apiErrors, 'phone', localErrors.phone)}
      />

      <TextInput
        label="Địa chỉ chi tiết"
        required
        value={address}
        onChangeText={setAddress}
        leftIcon="location-outline"
        placeholder="250 Nguyễn Trãi, Phường 3, Quận 5..."
        error={getFieldError(apiErrors, 'address', localErrors.address)}
      />

      <View className="flex-row gap-2.5">
        <View className="flex-1">
          <TextInput
            label="Tỉnh/TP"
            required
            value={provinceCode}
            onChangeText={setProvinceCode}
            placeholder="79"
            error={getFieldError(apiErrors, 'province_code', localErrors.province_code)}
          />
        </View>
        <View className="flex-1">
          <TextInput
            label="Quận/Huyện"
            required
            value={districtCode}
            onChangeText={setDistrictCode}
            placeholder="774"
            error={getFieldError(apiErrors, 'district_code', localErrors.district_code)}
          />
        </View>
        <View className="flex-1">
          <TextInput
            label="Phường/Xã"
            required
            value={wardCode}
            onChangeText={setWardCode}
            placeholder="27268"
            error={getFieldError(apiErrors, 'ward_code', localErrors.ward_code)}
          />
        </View>
      </View>

      <TextInput
        label="Giờ mở cửa (tùy chọn)"
        value={openingHours}
        onChangeText={setOpeningHours}
        leftIcon="time-outline"
        placeholder="08:00 - 21:00"
        error={getFieldError(apiErrors, 'opening_hours')}
      />

      <TextInput
        label="Email (tùy chọn)"
        value={email}
        onChangeText={setEmail}
        keyboardType="email-address"
        autoCapitalize="none"
        placeholder="lienhe@petopia.vn"
        error={getFieldError(apiErrors, 'email')}
      />

      <TextInput
        label="Trang web (tùy chọn)"
        value={website}
        onChangeText={setWebsite}
        autoCapitalize="none"
        placeholder="https://petopia.vn"
        error={getFieldError(apiErrors, 'website')}
      />

      <View className="flex-row gap-3">
        <View className="flex-1">
          <TextInput
            label="Vĩ độ (tùy chọn)"
            value={latitude}
            onChangeText={setLatitude}
            keyboardType="numeric"
            placeholder="10.758"
            error={getFieldError(apiErrors, 'latitude')}
          />
        </View>
        <View className="flex-1">
          <TextInput
            label="Kinh độ (tùy chọn)"
            value={longitude}
            onChangeText={setLongitude}
            keyboardType="numeric"
            placeholder="106.678"
            error={getFieldError(apiErrors, 'longitude')}
          />
        </View>
      </View>

      <TextInput
        label="Giới thiệu cửa hàng"
        value={description}
        onChangeText={setDescription}
        multiline
        placeholder="Mô tả dịch vụ, cơ sở vật chất, đội ngũ bác sĩ / groomer..."
        error={getFieldError(apiErrors, 'description')}
      />

      <View className="mt-2 gap-3">
        <Button title={submitLabel} onPress={handleSubmit} loading={submitting} />
        {onCancel && <Button title="Hủy" variant="outline" onPress={onCancel} />}
      </View>
    </View>
  );
}
