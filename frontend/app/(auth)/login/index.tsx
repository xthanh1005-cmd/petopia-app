import { Ionicons } from '@expo/vector-icons';
import { router } from 'expo-router';
import React, { useState } from 'react';
import { Image, Pressable, Text, View } from 'react-native';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { Button } from '@/components/ui/Button';
import { TextInput } from '@/components/ui/TextInput';
import { useAuth } from '@/hooks/useAuth';
import { colors } from '@/theme/colors';
import { extractApiError, getFieldError, validateEmail, validateRequired } from '@/utils/validation';

export default function LoginScreen() {
  const { login, consumePendingRedirect } = useAuth();
  const { showToast } = useToast();

  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [formError, setFormError] = useState<string | null>(null);
  const [apiErrors, setApiErrors] = useState<Record<string, string[]> | undefined>();
  const [localErrors, setLocalErrors] = useState<Record<string, string | undefined>>({});

  const handleLogin = async () => {
    const errors: Record<string, string | undefined> = {
      email: validateEmail(email),
      password: validateRequired(password, 'mật khẩu'),
    };
    setLocalErrors(errors);
    setFormError(null);
    setApiErrors(undefined);

    if (Object.values(errors).some(Boolean)) return;

    setSubmitting(true);
    try {
      await login({ email: email.trim(), password });
      showToast('Đăng nhập thành công!');
      const next = consumePendingRedirect();
      if (next) {
        router.replace(next as never);
      } else {
        router.replace('/(tabs)/explore');
      }
    } catch (err) {
      const apiErr = extractApiError(err);
      setApiErrors(apiErr.errors);
      setFormError(apiErr.message);
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <Screen scroll padded keyboardAware edges={['top', 'bottom']}>
      <Header
        title="Đăng nhập"
        onBack={() => {
          consumePendingRedirect();
          if (router.canGoBack()) {
            router.back();
          } else {
            router.replace('/(tabs)/explore');
          }
        }}
        className="px-0"
      />

      <View className="mt-4 mb-7 items-center">
        <View style={{ width: 64, height: 64, borderRadius: 32, overflow: 'hidden', marginBottom: 12 }}>
          <Image
            source={require('../../../assets/logo.png')}
            style={{ width: 64, height: 64, borderRadius: 32, transform: [{ scale: 1.12 }] }}
            resizeMode="cover"
          />
        </View>
        <Text className="text-2xl font-extrabold text-navy">Chào mừng trở lại!</Text>
        <Text className="mt-1.5 text-sm text-slate-sub text-center">
          Đăng nhập để kết nối cộng đồng và chăm sóc thú cưng của bạn.
        </Text>
      </View>

      {formError && (
        <View className="mb-4 flex-row items-center rounded-2xl bg-pastel-pink px-4 py-3">
          <Ionicons name="alert-circle" size={18} color={colors.danger} />
          <Text className="ml-2 flex-1 text-xs font-semibold text-rose-700">{formError}</Text>
        </View>
      )}

      <TextInput
        label="Email"
        required
        value={email}
        onChangeText={setEmail}
        keyboardType="email-address"
        autoCapitalize="none"
        leftIcon="mail-outline"
        placeholder="tenban@gmail.com"
        error={getFieldError(apiErrors, 'email', localErrors.email)}
      />

      <TextInput
        label="Mật khẩu"
        required
        value={password}
        onChangeText={setPassword}
        isPassword
        leftIcon="lock-closed-outline"
        placeholder="Nhập mật khẩu"
        error={getFieldError(apiErrors, 'password', localErrors.password)}
      />

      <View className="mt-2">
        <Button title="Đăng nhập" onPress={handleLogin} loading={submitting} size="lg" />
      </View>

      <View className="mt-6 flex-row flex-wrap items-center justify-center gap-1.5">
        <Text className="text-sm text-slate-sub">Chưa có tài khoản?</Text>
        <Pressable onPress={() => router.push('/(auth)/register')} className="px-1 py-0.5">
          <Text className="text-sm font-bold text-brand">Đăng ký ngay</Text>
        </Pressable>
      </View>
    </Screen>
  );
}
