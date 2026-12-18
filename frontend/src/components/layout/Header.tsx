import { Ionicons } from '@expo/vector-icons';
import { router } from 'expo-router';
import React from 'react';
import { Pressable, Text, View } from 'react-native';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';

interface HeaderProps {
  title: string;
  subtitle?: string;
  showBack?: boolean;
  onBack?: () => void;
  right?: React.ReactNode;
  className?: string;
}

export function Header({
  title,
  subtitle,
  showBack = true,
  onBack,
  right,
  className = '',
}: HeaderProps) {
  const handleBack = () => {
    if (onBack) {
      onBack();
      return;
    }
    if (router.canGoBack()) {
      router.back();
    } else {
      router.replace('/(tabs)/explore');
    }
  };

  return (
    <View className={`flex-row items-center justify-between px-4 py-3 bg-white ${className}`}>
      <View className="flex-row items-center flex-1 mr-2">
        {showBack && (
          <Pressable
            onPress={handleBack}
            style={shadows.soft}
            className="mr-3 h-10 w-10 items-center justify-center rounded-full bg-white border border-slate-100 active:opacity-80"
          >
            <Ionicons name="chevron-back" size={20} color={colors.textPrimary} />
          </Pressable>
        )}

        <View className="flex-1">
          <Text className="text-[19px] font-bold text-navy" numberOfLines={1}>
            {title}
          </Text>
          {subtitle ? (
            <Text className="text-xs text-slate-sub mt-0.5" numberOfLines={1}>
              {subtitle}
            </Text>
          ) : null}
        </View>
      </View>

      {right ? <View className="flex-row items-center gap-2">{right}</View> : null}
    </View>
  );
}
