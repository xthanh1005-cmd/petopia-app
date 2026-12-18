import { Ionicons } from '@expo/vector-icons';
import React from 'react';
import { Text, View } from 'react-native';
import { getStatusMeta } from '@/utils/format';

interface StatusBadgeProps {
  status?: string | null;
  label?: string;
  className?: string;
}

export function StatusBadge({ status, label, className = '' }: StatusBadgeProps) {
  const meta = getStatusMeta(status);
  const display = label || meta.label;

  return (
    <View
      style={{ backgroundColor: meta.bg }}
      className={`shrink-0 flex-row items-center self-start rounded-full px-3 py-1 ${className}`}
    >
      <Ionicons name="ellipse" size={7} color={meta.text} />
      <Text maxFontSizeMultiplier={1.15} style={{ color: meta.text }} className="ml-1.5 text-[11px] font-bold">
        {display}
      </Text>
    </View>
  );
}
