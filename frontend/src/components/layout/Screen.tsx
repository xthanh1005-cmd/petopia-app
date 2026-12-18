import React from 'react';
import {
  KeyboardAvoidingView,
  Platform,
  RefreshControl,
  ScrollView,
  View,
} from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { colors } from '@/theme/colors';

interface ScreenProps {
  children: React.ReactNode;
  scroll?: boolean;
  padded?: boolean;
  refreshing?: boolean;
  onRefresh?: () => void;
  keyboardAware?: boolean;
  edges?: ('top' | 'bottom' | 'left' | 'right')[];
  className?: string;
  contentClassName?: string;
}

export function Screen({
  children,
  scroll = false,
  padded = false,
  refreshing = false,
  onRefresh,
  keyboardAware = false,
  edges = ['top', 'bottom'],
  className = '',
  contentClassName = '',
}: ScreenProps) {
  const body = scroll ? (
    <ScrollView
      showsVerticalScrollIndicator={false}
      keyboardShouldPersistTaps="handled"
      refreshControl={
        onRefresh ? (
          <RefreshControl
            refreshing={refreshing}
            onRefresh={onRefresh}
            tintColor={colors.primary}
            colors={[colors.primary]}
          />
        ) : undefined
      }
      contentContainerStyle={{ paddingBottom: 32 }}
      className={`flex-1 ${padded ? 'px-4' : ''} ${contentClassName}`}
    >
      {children}
    </ScrollView>
  ) : (
    <View className={`flex-1 ${padded ? 'px-4' : ''} ${contentClassName}`}>{children}</View>
  );

  return (
    <SafeAreaView edges={edges} className={`flex-1 bg-white ${className}`}>
      {keyboardAware ? (
        <KeyboardAvoidingView
          className="flex-1"
          behavior={Platform.OS === 'ios' ? 'padding' : undefined}
        >
          {body}
        </KeyboardAvoidingView>
      ) : (
        body
      )}
    </SafeAreaView>
  );
}
