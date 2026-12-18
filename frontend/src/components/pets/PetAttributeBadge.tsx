import React from 'react';
import { Text, View } from 'react-native';

type BadgeTone = 'yellow' | 'green' | 'blue' | 'pink' | 'muted';

interface PetAttributeBadgeProps {
  label: string;
  value: string;
  tone?: BadgeTone;
}

export function PetAttributeBadge({
  label,
  value,
  tone = 'blue',
}: PetAttributeBadgeProps) {
  const toneClass = {
    yellow: 'bg-pastel-yellow',
    green: 'bg-pastel-green',
    blue: 'bg-pastel-blue',
    pink: 'bg-pastel-pink',
    muted: 'bg-surface-muted',
  }[tone];

  return (
    <View className={`min-w-[82px] flex-1 items-center justify-center rounded-2xl px-3 py-2.5 ${toneClass}`}>
      <Text className="text-[11px] font-medium text-slate-sub mb-0.5">{label}</Text>
      <Text className="text-[13px] font-bold text-navy text-center" numberOfLines={2}>
        {value}
      </Text>
    </View>
  );
}
