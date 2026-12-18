import { Ionicons } from '@expo/vector-icons';
import React from 'react';
import { Pressable, Text, View } from 'react-native';
import { colors } from '@/theme/colors';

interface SectionHeaderProps {
  title: string;
  actionLabel?: string;
  onAction?: () => void;
  className?: string;
}

export function SectionHeader({
  title,
  actionLabel = 'Xem tất cả',
  onAction,
  className = '',
}: SectionHeaderProps) {
  return (
    <View className={`flex-row items-center justify-between mb-3 ${className}`}>
      <Text className="flex-1 mr-2 text-[18px] font-bold text-navy">{title}</Text>
      {onAction && (
        <Pressable onPress={onAction} className="shrink-0 flex-row items-center pl-1 py-0.5 active:opacity-75">
          <Text className="text-[13px] font-semibold text-warm-yellow mr-0.5">
            {actionLabel}
          </Text>
          <Ionicons name="chevron-forward" size={14} color={colors.warmYellow} />
        </Pressable>
      )}
    </View>
  );
}
