import { Ionicons } from '@expo/vector-icons';
import { router } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { Pressable, Text, View } from 'react-native';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { Button } from '@/components/ui/Button';
import { Chip } from '@/components/ui/Chip';
import { DatePickerField, TextInput } from '@/components/ui/TextInput';
import { useAuth } from '@/hooks/useAuth';
import { authService } from '@/services/auth.service';
import { colors } from '@/theme/colors';
import { Gender, Role } from '@/types/models';
import { USER_GENDER_OPTIONS } from '@/utils/format';
import {
  extractApiError,
  getFieldError,
  validateEmail,
  validatePhone,
  validateRequired,
} from '@/utils/validation';

export default function RegisterScreen() {
  const { register, consumePendingRedirect } = useAuth();
  const { showToast } = useToast();

  const [roles, setRoles] = useState<Role[]>([]);
  const [roleSlug, setRoleSlug] = useState<'pet_owner' | 'store_owner'>('pet_owner');
  const [fullName, setFullName] = useState('');
  const [email, setEmail] = useState('');
  const [phone, setPhone] = useState('');
  const [password, setPassword] = useState('');
  const [passwordConfirm, setPasswordConfirm] = useState('');
  const [dateOfBirth, setDateOfBirth] = useState('');
  const [gender, setGender] = useState<Gender>('other');
  const [address, setAddress] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [formError, setFormError] = useState<string | null>(null);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();
  const [localErrors, setLocalErrors] = useState<Record<string, string | undefined>>({});

  useEffect(() => {
    authService
      .getRoles()
      .then((list) => {
        const selectable = list.filter(
          (r) => r.slug === 'pet_owner' || r.slug === 'store_owner'
        );
        setRoles(selectable);
      })
      .catch(() => {
        // Fallback options rendered if roles endpoint unreachable
      });
  }, []);

  const handleRegister = async () => {
    const errors: Record<string, string | undefined> = {
      full_name: validateRequired(fullName, 'họ và tên'),
      email: validateEmail(email),
      phone: validatePhone(phone, false),
      password:
        validateRequired(password, 'mật khẩu') ||
        (password.length < 6 ? 'Mật khẩu tối thiểu 6 ký tự.' : undefined),
      password_confirmation:
        passwordConfirm !== password ? 'Xác nhận mật khẩu không khớp.' : undefined,
    };
    setLocalErrors(errors);
    setFormError(null);
    setApiErrors(undefined);

    if (Object.values(errors).some(Boolean)) return;

    setSubmitting(true);
    try {
      await register({
        full_name: fullName.trim(),
        email: email.trim(),
        phone: phone.trim() || undefined,
        password,
        password_confirmation: passwordConfirm,
        date_of_birth: dateOfBirth.trim() || undefined,
        gender,
        address: address.trim() || undefined,
        role_slug: roleSlug,
      });
      showToast('Đăng ký tài khoản thành công!');
      const next = consumePendingRedirect();
      router.replace((next || '/(tabs)/explore') as never);
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      setFormError(apiErr.message);
    } finally {
      setSubmitting(false);
    }
  };

  const roleChoices =
    roles.length > 0
      ? roles
      : [
          { id: 3, name: 'Chủ nuôi thú cưng', slug: 'pet_owner' },
          { id: 4, name: 'Chủ cửa hàng', slug: 'store_owner' },
        ];

  return (
    <Screen scroll padded keyboardAware edges={['top', 'bottom']}>
      <Header title="Đăng ký tài khoản" className="px-0" />

      <Text className="mt-1 mb-5 text-sm text-slate-sub">
        Tạo tài khoản Petopia để quản lý thú cưng, đăng tin nhận nuôi và giao lưu cộng đồng.
      </Text>

      {formError && (
        <View className="mb-4 flex-row items-center rounded-2xl bg-pastel-pink px-4 py-3">
          <Ionicons name="alert-circle" size={18} color={colors.danger} />
          <Text className="ml-2 flex-1 text-xs font-semibold text-rose-700">{formError}</Text>
        </View>
      )}

      <View className="mb-4">
        <Text className="mb-2 text-[13px] font-semibold text-navy">Bạn là</Text>
        <View className="flex-row flex-wrap gap-2">
          {roleChoices.map((role) => (
            <Chip
              key={role.slug}
              label={role.slug === 'pet_owner' ? 'Người nuôi' : 'Chủ cửa hàng'}
              selected={roleSlug === role.slug}
              onPress={() => setRoleSlug(role.slug as 'pet_owner' | 'store_owner')}
            />
          ))}
        </View>
      </View>

      <TextInput
        label="Họ và tên"
        required
        value={fullName}
        onChangeText={setFullName}
        leftIcon="person-outline"
        placeholder="Nguyễn Văn A"
        error={getFieldError(apiErrors, 'full_name', localErrors.full_name)}
      />

      <TextInput
        label="Email"
        required
        value={email}
        onChangeText={setEmail}
        keyboardType="email-address"
        autoCapitalize="none"
        leftIcon="mail-outline"
        placeholder="email@gmail.com"
        error={getFieldError(apiErrors, 'email', localErrors.email)}
      />

      <TextInput
        label="Số điện thoại (tùy chọn)"
        value={phone}
        onChangeText={setPhone}
        keyboardType="phone-pad"
        leftIcon="call-outline"
        placeholder="0912345678"
        error={getFieldError(apiErrors, 'phone', localErrors.phone)}
      />

      <TextInput
        label="Mật khẩu"
        required
        value={password}
        onChangeText={setPassword}
        isPassword
        leftIcon="lock-closed-outline"
        placeholder="Tối thiểu 6 ký tự"
        error={getFieldError(apiErrors, 'password', localErrors.password)}
      />

      <TextInput
        label="Xác nhận mật khẩu"
        required
        value={passwordConfirm}
        onChangeText={setPasswordConfirm}
        isPassword
        leftIcon="lock-closed-outline"
        placeholder="Nhập lại mật khẩu"
        error={getFieldError(
          apiErrors,
          'password_confirmation',
          localErrors.password_confirmation
        )}
      />

      <DatePickerField
        label="Ngày sinh (tùy chọn)"
        value={dateOfBirth}
        onChange={setDateOfBirth}
        mode="date"
        error={getFieldError(apiErrors, 'date_of_birth')}
      />

      <View className="mb-4">
        <Text className="mb-2 text-[13px] font-semibold text-navy">Giới tính (tùy chọn)</Text>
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
        label="Địa chỉ (tùy chọn)"
        value={address}
        onChangeText={setAddress}
        leftIcon="location-outline"
        placeholder="Quận, Thành phố..."
        error={getFieldError(apiErrors, 'address')}
      />

      <View className="mt-2">
        <Button title="Đăng ký" onPress={handleRegister} loading={submitting} size="lg" />
      </View>

      <View className="mt-5 mb-4 flex-row flex-wrap items-center justify-center gap-1.5">
        <Text className="text-sm text-slate-sub">Đã có tài khoản?</Text>
        <Pressable onPress={() => router.replace('/(auth)/login')} className="px-1 py-0.5">
          <Text className="text-sm font-bold text-brand">Đăng nhập</Text>
        </Pressable>
      </View>
    </Screen>
  );
}
