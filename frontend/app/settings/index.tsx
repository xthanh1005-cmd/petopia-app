import { Ionicons } from '@expo/vector-icons';
import { router } from 'expo-router';
import React, { useEffect, useState } from 'react';
import { Alert, Pressable, Text, View } from 'react-native';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { Button } from '@/components/ui/Button';
import { TextInput } from '@/components/ui/TextInput';
import { useAuth } from '@/hooks/useAuth';
import { authService } from '@/services/auth.service';
import { API_BASE_URL } from '@/services/axios';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { extractApiError, getFieldError, validateRequired } from '@/utils/validation';

export default function SettingsScreen() {
  const { isAuthenticated, isLoading, logout, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [showPasswordForm, setShowPasswordForm] = useState(false);
  const [currentPassword, setCurrentPassword] = useState('');
  const [newPassword, setNewPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');
  const [changingPwd, setChangingPwd] = useState(false);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();
  const [localErrors, setLocalErrors] = useState<Record<string, string | undefined>>({});

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth('/settings');
    }
  }, [isAuthenticated, isLoading, requireAuth]);

  const handleChangePassword = async () => {
    const errors: Record<string, string | undefined> = {
      current_password: validateRequired(currentPassword, 'mật khẩu hiện tại'),
      password:
        validateRequired(newPassword, 'mật khẩu mới') ||
        (newPassword.length < 6 ? 'Mật khẩu tối thiểu 6 ký tự.' : undefined),
      password_confirmation:
        confirmPassword !== newPassword ? 'Xác nhận mật khẩu không khớp.' : undefined,
    };
    setLocalErrors(errors);
    setApiErrors(undefined);
    if (Object.values(errors).some(Boolean)) return;

    setChangingPwd(true);
    try {
      await authService.changePassword({
        current_password: currentPassword,
        password: newPassword,
        password_confirmation: confirmPassword,
      });
      showToast('Đổi mật khẩu thành công!');
      setCurrentPassword('');
      setNewPassword('');
      setConfirmPassword('');
      setShowPasswordForm(false);
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      showToast(apiErr.message, 'error');
    } finally {
      setChangingPwd(false);
    }
  };

  const handleLogout = () => {
    Alert.alert('Đăng xuất', 'Bạn chắc chắn muốn đăng xuất khỏi tài khoản?', [
      { text: 'Hủy', style: 'cancel' },
      {
        text: 'Đăng xuất',
        style: 'destructive',
        onPress: async () => {
          await logout();
          showToast('Đã đăng xuất.');
          router.replace('/(auth)/login');
        },
      },
    ]);
  };

  const rows: {
    title: string;
    subtitle: string;
    icon: keyof typeof Ionicons.glyphMap;
    bg: string;
    color: string;
    onPress: () => void;
  }[] = [
    {
      title: 'Chỉnh sửa hồ sơ',
      subtitle: 'Họ tên, số điện thoại, địa chỉ và ảnh đại diện',
      icon: 'person-outline',
      bg: 'bg-pastel-blue',
      color: colors.primary,
      onPress: () => router.push('/profile/edit'),
    },
    {
      title: 'Đổi mật khẩu',
      subtitle: 'Cập nhật mật khẩu bảo vệ tài khoản',
      icon: 'lock-closed-outline',
      bg: 'bg-pastel-yellow',
      color: colors.warmYellow,
      onPress: () => setShowPasswordForm((p) => !p),
    },
    {
      title: 'Thông báo',
      subtitle: 'Xem lại thông báo và trạng thái đã đọc',
      icon: 'notifications-outline',
      bg: 'bg-pastel-green',
      color: colors.success,
      onPress: () => router.push('/notifications'),
    },
    {
      title: 'Lịch sử báo cáo vi phạm',
      subtitle: 'Theo dõi các báo cáo bạn đã gửi',
      icon: 'flag-outline',
      bg: 'bg-pastel-pink',
      color: colors.heart,
      onPress: () => router.push('/reports'),
    },
  ];

  return (
    <Screen scroll padded keyboardAware>
      <Header title="Cài đặt" className="px-0" />

      <View className="mt-2 gap-3">
        {rows.map((row) => (
          <Pressable
            key={row.title}
            onPress={row.onPress}
            style={shadows.soft}
            className="flex-row items-center rounded-2xl bg-white p-4 border border-slate-100 active:opacity-85"
          >
            <View className={`h-11 w-11 items-center justify-center rounded-2xl ${row.bg} mr-3.5`}>
              <Ionicons name={row.icon} size={20} color={row.color} />
            </View>
            <View className="flex-1">
              <Text className="text-[15px] font-bold text-navy">{row.title}</Text>
              <Text className="text-xs text-slate-sub mt-0.5">{row.subtitle}</Text>
            </View>
            <Ionicons name="chevron-forward" size={18} color={colors.textMuted} />
          </Pressable>
        ))}
      </View>

      {showPasswordForm && (
        <View className="mt-4 rounded-3xl bg-surface p-4 border border-slate-200">
          <Text className="text-base font-bold text-navy mb-3">Đổi mật khẩu</Text>

          <TextInput
            label="Mật khẩu hiện tại"
            required
            value={currentPassword}
            onChangeText={setCurrentPassword}
            isPassword
            error={getFieldError(apiErrors, 'current_password', localErrors.current_password)}
          />
          <TextInput
            label="Mật khẩu mới"
            required
            value={newPassword}
            onChangeText={setNewPassword}
            isPassword
            error={getFieldError(apiErrors, 'password', localErrors.password)}
          />
          <TextInput
            label="Xác nhận mật khẩu mới"
            required
            value={confirmPassword}
            onChangeText={setConfirmPassword}
            isPassword
            error={getFieldError(
              apiErrors,
              'password_confirmation',
              localErrors.password_confirmation
            )}
          />

          <Button
            title="Cập nhật mật khẩu"
            size="sm"
            loading={changingPwd}
            onPress={handleChangePassword}
          />
        </View>
      )}

      <View className="mt-6 rounded-2xl bg-surface p-4">
        <Text className="text-xs font-bold text-navy">Thông tin kết nối API</Text>
        <Text className="mt-1 text-xs text-slate-sub">{API_BASE_URL}</Text>
      </View>

      <View className="mt-8 pb-6">
        <Button title="Đăng xuất" variant="danger" onPress={handleLogout} />
      </View>
    </Screen>
  );
}
