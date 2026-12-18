import { Ionicons } from '@expo/vector-icons';
import { router } from 'expo-router';
import React from 'react';
import { Image, Pressable, Text, View } from 'react-native';
import { Screen } from '@/components/layout/Screen';
import { Button } from '@/components/ui/Button';
import { useAuth } from '@/hooks/useAuth';
import { colors } from '@/theme/colors';

export default function WelcomeScreen() {
  const { isAuthenticated } = useAuth();

  return (
    <Screen scroll edges={['top', 'bottom']}>
      <View className="flex-1 justify-between px-5 pt-3 pb-6">
        {/* Top Hero Illustration Container (Figma Welcome) */}
        <View className="relative overflow-hidden rounded-[36px] bg-pastel-yellow px-6 pt-8 pb-8 items-center">
          <View className="absolute -top-10 -left-10 h-40 w-40 rounded-full bg-amber-200/50" />
          <View className="absolute top-12 -right-8 h-32 w-32 rounded-full bg-amber-200/45" />
          <View className="absolute bottom-4 left-6 opacity-35">
            <Ionicons name="paw" size={28} color={colors.warmYellow} />
          </View>
          <View className="absolute top-6 right-8 opacity-40">
            <Ionicons name="paw" size={22} color={colors.warmYellow} />
          </View>

          <View className="h-56 w-56 items-center justify-center rounded-full bg-white/75 overflow-hidden border-4 border-white">
            <Image
              source={require('../assets/icon.png')}
              className="h-44 w-44 rounded-full"
              resizeMode="contain"
            />
          </View>

          <View className="mt-5 flex-row items-center rounded-full bg-white/95 px-4 py-1.5">
            <Ionicons name="heart" size={14} color={colors.heart} />
            <Text className="ml-1.5 text-xs font-bold text-navy">
              Petopia • Cộng đồng yêu thú cưng
            </Text>
          </View>
        </View>

        {/* Centered Title & Subtitle */}
        <View className="mt-7 items-center px-3">
          <Text className="text-center text-[30px] font-extrabold leading-[38px] text-navy">
            Tìm Người Bạn{'\n'}
            <Text className="text-brand">Dream</Text> Của Bạn
          </Text>
          <Text className="mt-3 text-center text-sm leading-6 text-slate-sub">
            Kết nối nhận nuôi, chia sẻ khoảnh khắc đáng yêu, tìm thú cưng thất lạc và chăm sóc sức khỏe toàn diện.
          </Text>
        </View>

        {/* Bottom CTA & Indicator */}
        <View className="mt-8">
          <Button
            title="Continue"
            size="lg"
            onPress={() => router.replace('/(tabs)/explore')}
            rightIcon={<Ionicons name="arrow-forward" size={18} color={colors.white} />}
          />

          {!isAuthenticated ? (
            <View className="mt-4 flex-row items-center justify-center gap-1.5">
              <Text className="text-sm text-slate-sub">Đã có tài khoản?</Text>
              <Pressable onPress={() => router.push('/(auth)/login')}>
                <Text className="text-sm font-bold text-brand">Đăng nhập</Text>
              </Pressable>
            </View>
          ) : (
            <Pressable
              onPress={() => router.replace('/(tabs)/explore')}
              className="mt-4 items-center"
            >
              <Text className="text-sm font-semibold text-brand">Vào trang Khám phá</Text>
            </Pressable>
          )}

          <View className="mt-5 flex-row items-center justify-center gap-2">
            <View className="h-2 w-7 rounded-full bg-warm-yellow" />
            <View className="h-2 w-2 rounded-full bg-amber-200" />
            <View className="h-2 w-2 rounded-full bg-amber-200" />
          </View>
        </View>
      </View>
    </Screen>
  );
}
