import { Ionicons } from '@expo/vector-icons';
import { router } from 'expo-router';
import React, { useState } from 'react';
import { Image, Pressable, Text, View } from 'react-native';
import { Screen } from '@/components/layout/Screen';
import { Button } from '@/components/ui/Button';
import { useAuth } from '@/hooks/useAuth';
import { colors } from '@/theme/colors';

const appLogo = require('../assets/logo.png');

interface OnboardingSlide {
  titlePrefix: string;
  titleHighlight: string;
  titleSuffix?: string;
  subtitle: string;
  heroBgClass: string;
  decorPrimaryClass: string;
  decorSecondaryClass: string;
  decorIconColor: string;
  kind: 'logo' | 'community' | 'care';
}

const ONBOARDING_SLIDES: OnboardingSlide[] = [
  {
    titlePrefix: 'Tìm Người Bạn\n',
    titleHighlight: 'Mơ Ước',
    titleSuffix: ' Của Bạn',
    subtitle:
      'Kết nối nhận nuôi thú cưng đáng yêu và mang đến mái ấm hạnh phúc cho các bé gần bạn.',
    heroBgClass: 'bg-pastel-yellow',
    decorPrimaryClass: 'bg-amber-200/50',
    decorSecondaryClass: 'bg-amber-200/45',
    decorIconColor: colors.warmYellow,
    kind: 'logo',
  },
  {
    titlePrefix: 'Kết Nối Cộng Đồng\n',
    titleHighlight: 'Yêu Thú Cưng',
    subtitle:
      'Chia sẻ khoảnh khắc đáng yêu, trao đổi kinh nghiệm và chung tay tìm kiếm thú cưng thất lạc.',
    heroBgClass: 'bg-pastel-blue',
    decorPrimaryClass: 'bg-blue-200/50',
    decorSecondaryClass: 'bg-blue-200/45',
    decorIconColor: colors.primary,
    kind: 'community',
  },
  {
    titlePrefix: 'Chăm Sóc Toàn Diện\n',
    titleHighlight: 'Mỗi Ngày',
    subtitle:
      'Quản lý hồ sơ sức khỏe, nhắc lịch tiêm phòng và khám phá cửa hàng, phòng khám uy tín quanh bạn.',
    heroBgClass: 'bg-pastel-green',
    decorPrimaryClass: 'bg-emerald-200/50',
    decorSecondaryClass: 'bg-emerald-200/45',
    decorIconColor: colors.success,
    kind: 'care',
  },
];

export default function WelcomeScreen() {
  const { isAuthenticated } = useAuth();
  const [step, setStep] = useState(0);

  const slide = ONBOARDING_SLIDES[step];
  const isLastStep = step === ONBOARDING_SLIDES.length - 1;

  const ctaTitle = !isLastStep
    ? 'Tiếp tục'
    : isAuthenticated
      ? 'Vào trang Khám phá'
      : 'Đăng nhập';

  const handleCtaPress = () => {
    if (!isLastStep) {
      setStep((prev) => Math.min(prev + 1, ONBOARDING_SLIDES.length - 1));
      return;
    }
    if (isAuthenticated) {
      router.replace('/(tabs)/explore');
    } else {
      router.replace('/(auth)/login');
    }
  };

  return (
    <Screen scroll edges={['top', 'bottom']}>
      <View className="flex-1 justify-between px-5 pt-3 pb-6">
        {/* Top Hero Illustration Container */}
        <View className={`relative overflow-hidden rounded-[36px] ${slide.heroBgClass} px-6 pt-8 pb-8 items-center`}>
          <View className={`absolute -top-10 -left-10 h-40 w-40 rounded-full ${slide.decorPrimaryClass}`} />
          <View className={`absolute top-12 -right-8 h-32 w-32 rounded-full ${slide.decorSecondaryClass}`} />
          <View className="absolute bottom-4 left-6 opacity-35">
            <Ionicons name="paw" size={28} color={slide.decorIconColor} />
          </View>
          <View className="absolute top-6 right-8 opacity-40">
            <Ionicons name="paw" size={22} color={slide.decorIconColor} />
          </View>

          {slide.kind === 'logo' ? (
            <View style={{ width: 196, height: 196, borderRadius: 98, overflow: 'hidden' }}>
              <Image
                source={appLogo}
                style={{ width: 196, height: 196, borderRadius: 98, transform: [{ scale: 1.13 }] }}
                resizeMode="cover"
              />
            </View>
          ) : slide.kind === 'community' ? (
            <View className="relative h-48 w-48 items-center justify-center rounded-full bg-brand/15">
              <Ionicons name="chatbubbles" size={76} color={colors.primary} />
              <View className="absolute top-6 right-7 h-9 w-9 items-center justify-center rounded-full bg-white/90">
                <Ionicons name="heart" size={18} color={colors.heart} />
              </View>
              <View className="absolute bottom-6 left-7 h-9 w-9 items-center justify-center rounded-full bg-white/90">
                <Ionicons name="paw" size={18} color={colors.warmYellow} />
              </View>
            </View>
          ) : (
            <View className="relative h-48 w-48 items-center justify-center rounded-full bg-emerald-500/15">
              <Ionicons name="medkit" size={76} color={colors.success} />
              <View className="absolute top-6 right-7 h-9 w-9 items-center justify-center rounded-full bg-white/90">
                <Ionicons name="calendar" size={18} color={colors.primary} />
              </View>
              <View className="absolute bottom-6 left-7 h-9 w-9 items-center justify-center rounded-full bg-white/90">
                <Ionicons name="paw" size={18} color={colors.success} />
              </View>
            </View>
          )}
        </View>

        {/* Centered Title & Subtitle */}
        <View className="mt-7 items-center px-3">
          <Text className="text-center text-[30px] font-extrabold leading-[38px] text-navy">
            {slide.titlePrefix}
            <Text className="text-brand">{slide.titleHighlight}</Text>
            {slide.titleSuffix ?? ''}
          </Text>
          <Text className="mt-3 text-center text-sm leading-6 text-slate-sub">
            {slide.subtitle}
          </Text>
        </View>

        {/* Bottom CTA & Indicator */}
        <View className="mt-8">
          <Button
            title={ctaTitle}
            size="lg"
            onPress={handleCtaPress}
            rightIcon={<Ionicons name="arrow-forward" size={18} color={colors.white} />}
          />

          {!isAuthenticated ? (
            <View className="mt-4 flex-row flex-wrap items-center justify-center gap-1.5">
              <Text className="text-sm text-slate-sub">Đã có tài khoản?</Text>
              <Pressable onPress={() => router.push('/(auth)/login')} className="px-1 py-0.5">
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
            {ONBOARDING_SLIDES.map((item, index) => (
              <Pressable
                key={item.kind}
                hitSlop={8}
                onPress={() => setStep(index)}
                accessibilityRole="button"
                accessibilityLabel={`Trang giới thiệu ${index + 1}`}
                className={
                  index === step
                    ? 'h-2 w-7 rounded-full bg-warm-yellow'
                    : 'h-2 w-2 rounded-full bg-amber-200'
                }
              />
            ))}
          </View>
        </View>
      </View>
    </Screen>
  );
}
