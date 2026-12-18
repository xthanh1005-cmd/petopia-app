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
      <Text className="text-[18px] font-bold text-navy">{title}</Text>
      {onAction && (
        <Pressable onPress={onAction} className="flex-row items-center active:opacity-75">
          <Text className="text-[13px] font-semibold text-warm-yellow mr-0.5">
            {actionLabel}
          </Text>
          <Ionicons name="chevron-forward" size={14} color={colors.warmYellow} />
        </Pressable>
      )}
    </View>
  );
}
