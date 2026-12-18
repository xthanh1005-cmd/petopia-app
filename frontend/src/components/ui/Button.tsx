import React from 'react';
import { ActivityIndicator, Pressable, PressableProps, Text, View } from 'react-native';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';

type ButtonVariant = 'primary' | 'secondary' | 'outline' | 'danger' | 'ghost';
type ButtonSize = 'sm' | 'md' | 'lg';

interface ButtonProps extends Omit<PressableProps, 'children'> {
  title: string;
  variant?: ButtonVariant;
  size?: ButtonSize;
  loading?: boolean;
  leftIcon?: React.ReactNode;
  rightIcon?: React.ReactNode;
  fullWidth?: boolean;
  className?: string;
}

export function Button({
  title,
  variant = 'primary',
  size = 'md',
  loading = false,
  disabled = false,
  leftIcon,
  rightIcon,
  fullWidth = true,
  className = '',
  ...rest
}: ButtonProps) {
  const isDisabled = disabled || loading;

  const containerVariant = {
    primary: 'bg-brand',
    secondary: 'bg-warm-yellow',
    outline: 'bg-surface-muted border border-slate-200',
    danger: 'bg-pastel-pink border border-red-200',
    ghost: 'bg-transparent',
  }[variant];

  const textVariant = {
    primary: 'text-white',
    secondary: 'text-white',
    outline: 'text-navy',
    danger: 'text-red-600',
    ghost: 'text-brand',
  }[variant];

  const sizeClass = {
    sm: 'h-10 px-4',
    md: 'h-[50px] px-6',
    lg: 'h-[54px] px-7',
  }[size];

  const textSize = size === 'sm' ? 'text-sm' : 'text-base';
  const spinnerColor =
    variant === 'primary' || variant === 'secondary' ? colors.white : colors.primary;

  return (
    <Pressable
      disabled={isDisabled}
      style={variant === 'primary' && !isDisabled ? shadows.button : undefined}
      className={`flex-row items-center justify-center rounded-full ${sizeClass} ${containerVariant} ${
        fullWidth ? 'w-full' : 'self-start'
      } ${isDisabled ? 'opacity-60' : 'active:opacity-85'} ${className}`}
      {...rest}
    >
      {loading ? (
        <ActivityIndicator size="small" color={spinnerColor} />
      ) : (
        <View className="flex-row items-center justify-center">
          {leftIcon ? <View className="mr-2">{leftIcon}</View> : null}
          <Text className={`font-bold ${textSize} ${textVariant}`}>{title}</Text>
          {rightIcon ? <View className="ml-2">{rightIcon}</View> : null}
        </View>
      )}
    </Pressable>
  );
}
