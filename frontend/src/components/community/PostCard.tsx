import { Ionicons } from '@expo/vector-icons';
import React from 'react';
import { Image, Pressable, Text, View } from 'react-native';
import { Avatar } from '@/components/ui/Avatar';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { Post } from '@/types/models';
import { formatRelativeTime, resolveImageUrl } from '@/utils/format';

interface PostCardProps {
  post: Post;
  isOwner?: boolean;
  onPress?: () => void;
  onPressAuthor?: () => void;
  onToggleLike?: () => void;
  onEdit?: () => void;
  onDelete?: () => void;
  onReport?: () => void;
  fullContent?: boolean;
}

export function PostCard({
  post,
  isOwner = false,
  onPress,
  onPressAuthor,
  onToggleLike,
  onEdit,
  onDelete,
  onReport,
  fullContent = false,
}: PostCardProps) {
  const images = post.images ?? [];

  return (
    <View style={shadows.card} className="mb-3.5 rounded-3xl bg-white p-4 border border-slate-100">
      <View className="flex-row items-center justify-between mb-3">
        <Pressable
          onPress={onPressAuthor}
          className="flex-row items-center flex-1 mr-2 active:opacity-80"
        >
          <Avatar uri={post.user?.avatar} name={post.user?.full_name} size={42} />
          <View className="ml-3 flex-1">
            <Text className="text-[15px] font-bold text-navy" numberOfLines={1}>
              {post.user?.full_name || 'Thành viên Petopia'}
            </Text>
            <View className="flex-row items-center mt-0.5">
              <Text className="text-xs text-slate-sub">
                {formatRelativeTime(post.created_at)}
              </Text>
              {post.visibility !== 'public' && (
                <Text className="ml-2 text-[11px] font-medium text-brand">
                  • {post.visibility === 'friends' ? 'Bạn bè' : 'Riêng tư'}
                </Text>
              )}
            </View>
          </View>
        </Pressable>

        <View className="flex-row items-center gap-1.5 shrink-0">
          {post.category?.name ? (
            <View className="max-w-[130px] rounded-full bg-pastel-blue px-2.5 py-1">
              <Text className="text-[11px] font-semibold text-brand" numberOfLines={1}>
                {post.category.name}
              </Text>
            </View>
          ) : null}

          {isOwner ? (
            <>
              {onEdit && (
                <Pressable
                  onPress={onEdit}
                  className="h-8 w-8 items-center justify-center rounded-full bg-surface-muted"
                >
                  <Ionicons name="create-outline" size={16} color={colors.textPrimary} />
                </Pressable>
              )}
              {onDelete && (
                <Pressable
                  onPress={onDelete}
                  className="h-8 w-8 items-center justify-center rounded-full bg-pastel-pink"
                >
                  <Ionicons name="trash-outline" size={15} color={colors.danger} />
                </Pressable>
              )}
            </>
          ) : onReport ? (
            <Pressable
              onPress={onReport}
              className="h-8 w-8 items-center justify-center rounded-full bg-surface-muted"
            >
              <Ionicons name="flag-outline" size={15} color={colors.textSecondary} />
            </Pressable>
          ) : null}
        </View>
      </View>

      <Pressable onPress={onPress} disabled={!onPress}>
        <Text
          className="text-[15px] leading-[22px] text-navy mb-3"
          numberOfLines={fullContent ? undefined : 5}
        >
          {post.content}
        </Text>

        {images.length === 1 && (
          <View className="mb-3 h-56 w-full overflow-hidden rounded-2xl bg-surface-muted">
            <Image
              source={{ uri: resolveImageUrl(images[0].image_url) }}
              className="h-full w-full"
              resizeMode="cover"
            />
          </View>
        )}

        {images.length > 1 && (
          <View className="mb-3 flex-row flex-wrap gap-2">
            {images.slice(0, 4).map((img) => (
              <View
                key={img.id}
                className="h-36 w-[48.5%] overflow-hidden rounded-2xl bg-surface-muted"
              >
                <Image
                  source={{ uri: resolveImageUrl(img.image_url) }}
                  className="h-full w-full"
                  resizeMode="cover"
                />
              </View>
            ))}
          </View>
        )}
      </Pressable>

      <View className="flex-row items-center justify-between pt-2.5 border-t border-slate-100">
        <View className="flex-row items-center gap-2.5">
          <Pressable
            onPress={onToggleLike}
            className="flex-row items-center rounded-full bg-surface px-3.5 py-1.5 active:opacity-80"
          >
            <Ionicons
              name={post.is_liked ? 'heart' : 'heart-outline'}
              size={18}
              color={post.is_liked ? colors.heart : colors.textSecondary}
            />
            <Text
              className={`ml-1.5 text-xs font-bold ${
                post.is_liked ? 'text-heart' : 'text-slate-sub'
              }`}
            >
              {post.likes_count ?? 0}
            </Text>
          </Pressable>

          <Pressable
            onPress={onPress}
            className="flex-row items-center rounded-full bg-surface px-3.5 py-1.5 active:opacity-80"
          >
            <Ionicons name="chatbubble-outline" size={17} color={colors.textSecondary} />
            <Text className="ml-1.5 text-xs font-bold text-slate-sub">
              {post.comments_count ?? 0}
            </Text>
          </Pressable>
        </View>

        {onPress && (
          <Pressable onPress={onPress} className="shrink-0 pl-2 py-1">
            <Text className="text-xs font-semibold text-brand">Xem chi tiết</Text>
          </Pressable>
        )}
      </View>
    </View>
  );
}
