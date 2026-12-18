import { Ionicons } from '@expo/vector-icons';
import React, { useState } from 'react';
import { Image, ScrollView, Text, useWindowDimensions, View } from 'react-native';
import { colors } from '@/theme/colors';
import { resolveImageUrl } from '@/utils/format';

interface PetGalleryProps {
  images: string[];
  height?: number;
  roundedBottom?: boolean;
}

export function PetGallery({
  images,
  height = 310,
  roundedBottom = true,
}: PetGalleryProps) {
  const { width: screenWidth } = useWindowDimensions();
  const [activeIndex, setActiveIndex] = useState(0);
  const validImages = images.map((u) => resolveImageUrl(u)).filter(Boolean) as string[];

  return (
    <View
      style={{ height }}
      className={`relative w-full overflow-hidden bg-pastel-yellow ${
        roundedBottom ? 'rounded-b-[36px]' : 'rounded-3xl'
      }`}
    >
      {/* Decorative Figma pastel circles */}
      <View className="absolute -top-12 -left-10 h-44 w-44 rounded-full bg-amber-200/40" />
      <View className="absolute top-10 -right-12 h-36 w-36 rounded-full bg-amber-200/35" />

      {validImages.length > 0 ? (
        <ScrollView
          horizontal
          pagingEnabled
          showsHorizontalScrollIndicator={false}
          onMomentumScrollEnd={(e) => {
            const idx = Math.round(e.nativeEvent.contentOffset.x / Math.max(1, screenWidth));
            setActiveIndex(idx);
          }}
        >
          {validImages.map((uri, idx) => (
            <View key={`${uri}-${idx}`} style={{ width: screenWidth, height }}>
              <Image source={{ uri }} className="h-full w-full" resizeMode="cover" />
            </View>
          ))}
        </ScrollView>
      ) : (
        <View className="flex-1 items-center justify-center">
          <Ionicons name="paw" size={64} color={colors.warmYellow} />
          <Text className="mt-2 text-xs font-semibold text-amber-700">Chưa có hình ảnh</Text>
        </View>
      )}

      {validImages.length > 1 && (
        <View className="absolute bottom-5 left-0 right-0 flex-row items-center justify-center gap-1.5">
          {validImages.map((_, idx) => (
            <View
              key={idx}
              className={`h-2 rounded-full ${
                idx === activeIndex ? 'w-6 bg-warm-yellow' : 'w-2 bg-white/80'
              }`}
            />
          ))}
        </View>
      )}
    </View>
  );
}
