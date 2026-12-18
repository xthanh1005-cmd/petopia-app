import React from 'react';
import { Pressable, View, ViewProps } from 'react-native';
import { shadows } from '@/theme/spacing';

type CardTone = 'white' | 'yellow' | 'green' | 'blue' | 'pink' | 'muted';

interface CardProps extends ViewProps {
  tone?: CardTone;
  onPress?: () => void;
  className?: string;
}

export function Card({
  tone = 'white',
  onPress,
  className = '',
  children,
  style,
  ...rest
}: CardProps) {
  const toneClass = {
    white: 'bg-white',
    yellow: 'bg-pastel-yellow',
    green: 'bg-pastel-green',
    blue: 'bg-pastel-blue',
    pink: 'bg-pastel-pink',
    muted: 'bg-surface',
  }[tone];

  const baseClass = `rounded-3xl p-4 ${toneClass} ${className}`;

  if (onPress) {
    return (
      <Pressable
        onPress={onPress}
        style={[shadows.card, style]}
        className={`${baseClass} active:opacity-90`}
        {...rest}
      >
        {children}
      </Pressable>
    );
  }

  return (
    <View style={[shadows.card, style]} className={baseClass} {...rest}>
      {children}
    </View>
  );
}
