import React from 'react';
import { ActivityIndicator, Platform, Pressable, PressableProps, Text, View } from 'react-native';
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
    sm: 'min-h-[40px] py-2 px-3.5',
    md: 'min-h-[50px] py-3 px-5',
    lg: 'min-h-[54px] py-3 px-6',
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
          <Text
            maxFontSizeMultiplier={1.15}
            style={Platform.OS === 'android' ? { fontFamily: 'Roboto' } : undefined}
            className={`font-bold text-center flex-shrink ${textSize} ${textVariant}`}
          >
            {title}
          </Text>
          {rightIcon ? <View className="ml-2">{rightIcon}</View> : null}
        </View>
      )}
    </Pressable>
  );
}
