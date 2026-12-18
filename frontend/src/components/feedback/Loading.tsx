import React from 'react';
import { ActivityIndicator, Text, View } from 'react-native';
import { colors } from '@/theme/colors';

interface LoadingProps {
  message?: string;
  skeleton?: boolean;
  columns?: 1 | 2;
  count?: number;
}

export function Loading({
  message = 'Đang tải dữ liệu...',
  skeleton = false,
  columns = 1,
  count = 4,
}: LoadingProps) {
  if (!skeleton) {
    return (
      <View className="flex-1 items-center justify-center py-12 px-6">
        <View className="h-12 w-12 items-center justify-center rounded-full bg-pastel-blue mb-3">
          <ActivityIndicator size="small" color={colors.primary} />
        </View>
        <Text className="text-sm font-medium text-slate-sub">{message}</Text>
      </View>
    );
  }

  const items = Array.from({ length: count });

  if (columns === 2) {
    return (
      <View className="flex-row flex-wrap justify-between px-4 pt-2">
        {items.map((_, idx) => (
          <View
            key={idx}
            className="mb-3 w-[48%] rounded-3xl bg-surface-muted p-3"
          >
            <View className="h-28 w-full rounded-2xl bg-slate-200/80 mb-3" />
            <View className="h-4 w-3/4 rounded-full bg-slate-200/80 mb-2" />
            <View className="h-3 w-1/2 rounded-full bg-slate-200/70" />
          </View>
        ))}
      </View>
    );
  }

  return (
    <View className="px-4 pt-2">
      {items.map((_, idx) => (
        <View
          key={idx}
          className="mb-3 rounded-3xl bg-surface-muted p-4"
        >
          <View className="flex-row items-center mb-3">
            <View className="h-10 w-10 rounded-full bg-slate-200/80 mr-3" />
            <View className="flex-1">
              <View className="h-3.5 w-1/2 rounded-full bg-slate-200/80 mb-2" />
              <View className="h-3 w-1/3 rounded-full bg-slate-200/70" />
            </View>
          </View>
          <View className="h-24 w-full rounded-2xl bg-slate-200/70" />
        </View>
      ))}
    </View>
  );
}
