import React from 'react';
import { Image, Text, View } from 'react-native';
import { resolveImageUrl } from '@/utils/format';

interface AvatarProps {
  uri?: string | null;
  name?: string | null;
  size?: number;
  className?: string;
}

function getInitials(name?: string | null): string {
  if (!name || !name.trim()) return 'P';
  const parts = name.trim().split(/\s+/);
  const last = parts[parts.length - 1] || 'P';
  return last.charAt(0).toUpperCase();
}

export function Avatar({ uri, name, size = 44, className = '' }: AvatarProps) {
  const resolved = resolveImageUrl(uri);

  return (
    <View
      style={{ width: size, height: size, borderRadius: size / 2 }}
      className={`items-center justify-center overflow-hidden bg-pastel-blue ${className}`}
    >
      {resolved ? (
        <Image source={{ uri: resolved }} className="h-full w-full" resizeMode="cover" />
      ) : (
        <Text
          style={{ fontSize: Math.max(13, Math.round(size * 0.4)) }}
          className="font-bold text-brand"
        >
          {getInitials(name)}
        </Text>
      )}
    </View>
  );
}
