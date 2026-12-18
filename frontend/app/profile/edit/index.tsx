import * as ImagePicker from 'expo-image-picker';
import { router } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { Pressable, Text, View } from 'react-native';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { Avatar } from '@/components/ui/Avatar';
import { Button } from '@/components/ui/Button';
import { Chip } from '@/components/ui/Chip';
import { DatePickerField, TextInput } from '@/components/ui/TextInput';
import { useAuth } from '@/hooks/useAuth';
import { authService } from '@/services/auth.service';
import { Gender } from '@/types/models';
import { USER_GENDER_OPTIONS } from '@/utils/format';
import { extractApiError, getFieldError, validatePhone, validateRequired } from '@/utils/validation';

export default function EditProfileScreen() {
  const { user, isAuthenticated, isLoading, setUser, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [fullName, setFullName] = useState(user?.full_name ?? '');
  const [phone, setPhone] = useState(user?.phone ?? '');
  const [dateOfBirth, setDateOfBirth] = useState(
    user?.date_of_birth ? user.date_of_birth.slice(0, 10) : ''
  );
  const [gender, setGender] = useState<Gender>(user?.gender ?? 'other');
  const [address, setAddress] = useState(user?.address ?? '');
  const [uploadingAvatar, setUploadingAvatar] = useState(false);
  const [submitting, setSubmitting] = useState(false);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();
  const [localErrors, setLocalErrors] = useState<Record<string, string | undefined>>({});

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth('/profile/edit');
    }
  }, [isAuthenticated, isLoading, requireAuth]);

  useEffect(() => {
    if (user) {
      setFullName(user.full_name ?? '');
      setPhone(user.phone ?? '');
      setDateOfBirth(user.date_of_birth ? user.date_of_birth.slice(0, 10) : '');
      setGender(user.gender ?? 'other');
      setAddress(user.address ?? '');
    }
  }, [user]);

  const handleChangeAvatar = async () => {
    const perm = await ImagePicker.requestMediaLibraryPermissionsAsync();
    if (!perm.granted) return;
    const picked = await ImagePicker.launchImageLibraryAsync({
      mediaTypes: ['images'],
      quality: 0.85,
    });
    if (picked.canceled || !picked.assets[0]) return;
    const asset = picked.assets[0];
    setUploadingAvatar(true);
    try {
      const res = await authService.uploadAvatar({
        uri: asset.uri,
        name: asset.fileName || `avatar-${Date.now()}.jpg`,
        type: asset.mimeType || 'image/jpeg',
        file: (asset as unknown as { file?: File }).file,
      });
      setUser((prev) => (prev ? { ...prev, avatar: res.avatar } : res.user));
      showToast('Đã cập nhật ảnh đại diện!');
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    } finally {
      setUploadingAvatar(false);
    }
  };

  const handleSave = async () => {
    const errors: Record<string, string | undefined> = {
      full_name: validateRequired(fullName, 'họ và tên'),
      phone: validatePhone(phone, false),
    };
    setLocalErrors(errors);
    setApiErrors(undefined);
    if (Object.values(errors).some(Boolean)) return;

    setSubmitting(true);
    try {
      const updated = await authService.updateProfile({
        full_name: fullName.trim(),
        phone: phone.trim() || undefined,
        date_of_birth: dateOfBirth.trim() || undefined,
        gender,
        address: address.trim() || undefined,
      });
      setUser(updated);
      showToast('Cập nhật hồ sơ thành công!');
      router.back();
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
      <Header title="Chỉnh sửa hồ sơ" className="px-0" />

      <View className="items-center my-4">
        <Avatar uri={user?.avatar} name={user?.full_name} size={92} />
        <Pressable
          onPress={handleChangeAvatar}
          disabled={uploadingAvatar}
          className="mt-3 rounded-full bg-pastel-blue px-4 py-2"
        >
          <Text className="text-xs font-bold text-brand">
            {uploadingAvatar ? 'Đang tải ảnh lên...' : 'Đổi ảnh đại diện'}
          </Text>
        </Pressable>
      </View>

      <TextInput
        label="Họ và tên"
        required
        value={fullName}
        onChangeText={setFullName}
        placeholder="Họ và tên của bạn"
        error={getFieldError(apiErrors, 'full_name', localErrors.full_name)}
      />

      <TextInput
        label="Số điện thoại"
        value={phone}
        onChangeText={setPhone}
        keyboardType="phone-pad"
        placeholder="0912345678"
        error={getFieldError(apiErrors, 'phone', localErrors.phone)}
      />

      <DatePickerField
        label="Ngày sinh"
        value={dateOfBirth}
        onChange={setDateOfBirth}
        mode="date"
        error={getFieldError(apiErrors, 'date_of_birth')}
      />

      <View className="mb-4">
        <Text className="mb-2 text-[13px] font-semibold text-navy">Giới tính</Text>
        <View className="flex-row flex-wrap gap-2">
          {USER_GENDER_OPTIONS.map((opt) => (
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
        label="Địa chỉ"
        value={address}
        onChangeText={setAddress}
        placeholder="Số nhà, đường, quận/huyện, tỉnh/thành..."
        error={getFieldError(apiErrors, 'address')}
      />

      <View className="mt-2 gap-3 pb-6">
        <Button title="Lưu thay đổi" onPress={handleSave} loading={submitting} />
        <Button title="Hủy" variant="outline" onPress={() => router.back()} />
      </View>
    </Screen>
  );
}
