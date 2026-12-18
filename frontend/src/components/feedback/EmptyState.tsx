import { Ionicons } from '@expo/vector-icons';
import React from 'react';
import { Pressable, Text, View } from 'react-native';
import { colors } from '@/theme/colors';

interface EmptyStateProps {
  icon?: keyof typeof Ionicons.glyphMap;
  title: string;
  subtitle?: string;
  actionLabel?: string;
  onAction?: () => void;
}

export function EmptyState({
  icon = 'paw-outline',
  title,
  subtitle,
  actionLabel,
  onAction,
}: EmptyStateProps) {
  return (
    <View className="items-center justify-center px-6 py-12">
      <View className="h-16 w-16 items-center justify-center rounded-full bg-pastel-yellow mb-4">
        <Ionicons name={icon} size={30} color={colors.warmYellow} />
      </View>
      <Text className="text-base font-bold text-navy text-center mb-1.5">{title}</Text>
      {subtitle && (
        <Text className="text-sm text-slate-sub text-center leading-5 mb-5">{subtitle}</Text>
      )}
      {actionLabel && onAction && (
        <Pressable
          onPress={onAction}
          className="rounded-full bg-brand px-6 py-3 active:opacity-85"
        >
          <Text className="text-sm font-bold text-white">{actionLabel}</Text>
        </Pressable>
      )}
    </View>
  );
}
