import { Ionicons } from '@expo/vector-icons';
import React, { useState } from 'react';
import { Pressable, Text, View } from 'react-native';
import { Avatar } from '@/components/ui/Avatar';
import { Button } from '@/components/ui/Button';
import { TextInput } from '@/components/ui/TextInput';
import { colors } from '@/theme/colors';
import { PetStoreReview } from '@/types/models';
import { formatRelativeTime } from '@/utils/format';

interface ReviewCardProps {
  review: PetStoreReview;
  isOwn?: boolean;
  onDelete?: () => void;
}

export function ReviewCard({ review, isOwn = false, onDelete }: ReviewCardProps) {
  return (
    <View className="mb-3 rounded-2xl bg-surface p-3.5 border border-slate-100">
      <View className="flex-row items-center justify-between mb-2">
        <View className="flex-row items-center flex-1 mr-2">
          <Avatar uri={review.user?.avatar} name={review.user?.full_name} size={36} />
          <View className="ml-2.5 flex-1">
            <Text className="text-sm font-bold text-navy" numberOfLines={1}>
              {review.user?.full_name || 'Người dùng'}
            </Text>
            <Text className="text-[11px] text-muted">
              {formatRelativeTime(review.created_at)}
            </Text>
          </View>
        </View>

        <View className="flex-row items-center gap-2">
          <View className="flex-row items-center rounded-full bg-pastel-yellow px-2.5 py-1">
            {[1, 2, 3, 4, 5].map((star) => (
              <Ionicons
                key={star}
                name={star <= review.rating ? 'star' : 'star-outline'}
                size={12}
                color={colors.warmYellow}
              />
            ))}
          </View>
          {isOwn && onDelete && (
            <Pressable
              onPress={onDelete}
              className="h-7 w-7 items-center justify-center rounded-full bg-pastel-pink"
            >
              <Ionicons name="trash-outline" size={14} color={colors.danger} />
            </Pressable>
          )}
        </View>
      </View>

      {review.content ? (
        <Text className="text-[13px] leading-5 text-navy">{review.content}</Text>
      ) : null}
    </View>
  );
}

interface ReviewFormProps {
  onSubmit: (payload: { rating: number; content?: string }) => Promise<void>;
  apiErrors?: Record<string, string[]>;
}

export function ReviewForm({ onSubmit, apiErrors }: ReviewFormProps) {
  const [rating, setRating] = useState(5);
  const [content, setContent] = useState('');
  const [submitting, setSubmitting] = useState(false);

  const handleSubmit = async () => {
    setSubmitting(true);
    try {
      await onSubmit({
        rating,
        content: content.trim() || undefined,
      });
      setContent('');
      setRating(5);
    } catch {
      // Parent handler already displays error toast and field validation
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <View className="rounded-3xl bg-pastel-blue/45 p-4 mb-4">
      <Text className="text-[15px] font-bold text-navy mb-2">Đánh giá cửa hàng</Text>

      <View className="flex-row items-center gap-2 mb-3">
        {[1, 2, 3, 4, 5].map((star) => (
          <Pressable
            key={star}
            onPress={() => setRating(star)}
            className="h-9 w-9 items-center justify-center rounded-full bg-white"
          >
            <Ionicons
              name={star <= rating ? 'star' : 'star-outline'}
              size={20}
              color={colors.warmYellow}
            />
          </Pressable>
        ))}
        <Text className="ml-1 text-xs font-semibold text-navy">{rating}/5 sao</Text>
      </View>

      <TextInput
        label="Nhận xét (tùy chọn)"
        value={content}
        onChangeText={setContent}
        multiline
        placeholder="Chia sẻ trải nghiệm dịch vụ của bạn tại cửa hàng..."
        error={apiErrors?.content?.[0] || apiErrors?.rating?.[0]}
      />

      <Button title="Gửi đánh giá" size="sm" onPress={handleSubmit} loading={submitting} />
    </View>
  );
}
