import { Ionicons } from '@expo/vector-icons';
import React from 'react';
import { Pressable, Text, View } from 'react-native';
import { colors } from '@/theme/colors';

interface ErrorViewProps {
  message?: string;
  onRetry?: () => void;
}

export function ErrorView({
  message = 'Không thể tải dữ liệu. Vui lòng thử lại.',
  onRetry,
}: ErrorViewProps) {
  return (
    <View className="items-center justify-center px-6 py-12">
      <View className="h-16 w-16 items-center justify-center rounded-full bg-pastel-pink mb-4">
        <Ionicons name="cloud-offline-outline" size={30} color={colors.heart} />
      </View>
      <Text className="text-base font-bold text-navy text-center mb-1.5">
        Đã có sự cố xảy ra
      </Text>
      <Text className="text-sm text-slate-sub text-center mb-5 leading-5">{message}</Text>
      {onRetry && (
        <Pressable
          onPress={onRetry}
          className="rounded-full bg-brand px-6 py-3 active:opacity-85"
        >
          <Text className="text-sm font-bold text-white">Thử lại</Text>
        </Pressable>
      )}
    </View>
  );
}
