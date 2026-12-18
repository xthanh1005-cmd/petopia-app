import { Ionicons } from '@expo/vector-icons';
import React, { createContext, useCallback, useContext, useRef, useState } from 'react';
import { Animated, Text, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';

type ToastType = 'success' | 'error' | 'info';

interface ToastState {
  id: number;
  message: string;
  type: ToastType;
}

interface ToastContextValue {
  showToast: (message: string, type?: ToastType) => void;
}

const ToastContext = createContext<ToastContextValue | null>(null);

export function ToastProvider({ children }: { children: React.ReactNode }) {
  const [toast, setToast] = useState<ToastState | null>(null);
  const opacity = useRef(new Animated.Value(0)).current;
  const timerRef = useRef<ReturnType<typeof setTimeout> | null>(null);
  const insets = useSafeAreaInsets();

  const showToast = useCallback(
    (message: string, type: ToastType = 'success') => {
      if (timerRef.current) clearTimeout(timerRef.current);
      setToast({ id: Date.now(), message, type });
      Animated.timing(opacity, {
        toValue: 1,
        duration: 180,
        useNativeDriver: true,
      }).start();

      timerRef.current = setTimeout(() => {
        Animated.timing(opacity, {
          toValue: 0,
          duration: 180,
          useNativeDriver: true,
        }).start(() => setToast(null));
      }, 2800);
    },
    [opacity]
  );

  const badgeStyle =
    toast?.type === 'error'
      ? { bg: 'bg-pastel-pink', icon: 'alert-circle' as const, color: colors.danger }
      : toast?.type === 'info'
        ? { bg: 'bg-pastel-blue', icon: 'information-circle' as const, color: colors.primary }
        : { bg: 'bg-pastel-green', icon: 'checkmark-circle' as const, color: colors.success };

  return (
    <ToastContext.Provider value={{ showToast }}>
      {children}
      {toast && (
        <Animated.View
          pointerEvents="none"
          style={[{ opacity, top: Math.max(insets.top + 8, 16) }, shadows.floating]}
          className="absolute left-4 right-4 z-50"
        >
          <View
            className={`flex-row items-center rounded-2xl px-4 py-3 border border-white/80 ${badgeStyle.bg}`}
          >
            <Ionicons name={badgeStyle.icon} size={20} color={badgeStyle.color} />
            <Text className="ml-2.5 flex-1 text-sm font-semibold text-navy" numberOfLines={3}>
              {toast.message}
            </Text>
          </View>
        </Animated.View>
      )}
    </ToastContext.Provider>
  );
}

export function useToast() {
  const ctx = useContext(ToastContext);
  if (!ctx) {
    throw new Error('useToast must be used inside ToastProvider');
  }
  return ctx;
}
