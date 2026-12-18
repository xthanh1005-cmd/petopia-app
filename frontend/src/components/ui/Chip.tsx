import React from 'react';
import { Platform, Pressable, Text, View } from 'react-native';

interface ChipProps {
  label: string;
  selected?: boolean;
  onPress?: () => void;
  leftIcon?: React.ReactNode;
  className?: string;
}

export function Chip({
  label,
  selected = false,
  onPress,
  leftIcon,
  className = '',
}: ChipProps) {
  return (
    <Pressable
      onPress={onPress}
      className={`shrink-0 flex-row items-center rounded-full px-4 py-2 ${
        selected ? 'bg-brand' : 'bg-surface-muted'
      } ${onPress ? 'active:opacity-80' : ''} ${className}`}
    >
      {leftIcon ? <View className="mr-1.5">{leftIcon}</View> : null}
      <Text
        maxFontSizeMultiplier={1.15}
        style={Platform.OS === 'android' ? { fontFamily: 'Roboto' } : undefined}
        className={`text-[13px] font-semibold ${selected ? 'text-white' : 'text-navy'}`}
      >
        {label}
      </Text>
    </Pressable>
  );
}
