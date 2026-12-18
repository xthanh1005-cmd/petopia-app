import { Ionicons } from '@expo/vector-icons';
import React from 'react';
import { Pressable, Text, View } from 'react-native';
import { Avatar } from '@/components/ui/Avatar';
import { colors } from '@/theme/colors';
import { Comment } from '@/types/models';
import { formatRelativeTime } from '@/utils/format';

interface CommentItemProps {
  comment: Comment;
  currentUserId?: number;
  postOwnerId?: number;
  onReply?: (comment: Comment) => void;
  onDelete?: (comment: Comment) => void;
  onReport?: (comment: Comment) => void;
  onPressAuthor?: (userId: number) => void;
  isReply?: boolean;
}

export function CommentItem({
  comment,
  currentUserId,
  postOwnerId,
  onReply,
  onDelete,
  onReport,
  onPressAuthor,
  isReply = false,
}: CommentItemProps) {
  const canDelete =
    Boolean(currentUserId) &&
    (currentUserId === comment.user_id || currentUserId === postOwnerId);

  return (
    <View className={isReply ? 'ml-9 mt-2.5' : 'mb-3.5'}>
      <View className="flex-row items-start">
        <Pressable onPress={() => onPressAuthor?.(comment.user_id)}>
          <Avatar
            uri={comment.user?.avatar}
            name={comment.user?.full_name}
            size={isReply ? 30 : 36}
          />
        </Pressable>

        <View className="ml-2.5 flex-1">
          <View className="rounded-2xl bg-surface px-3.5 py-2.5">
            <View className="flex-row items-center justify-between mb-1">
              <Pressable onPress={() => onPressAuthor?.(comment.user_id)}>
                <Text className="text-[13px] font-bold text-navy">
                  {comment.user?.full_name || 'Thành viên'}
                </Text>
              </Pressable>
              <Text className="text-[11px] text-muted">
                {formatRelativeTime(comment.created_at)}
              </Text>
            </View>
            <Text className="text-[14px] leading-5 text-navy">{comment.content}</Text>
          </View>

          <View className="mt-1 flex-row items-center gap-4 px-2">
            {!isReply && onReply && (
              <Pressable onPress={() => onReply(comment)}>
                <Text className="text-xs font-semibold text-brand">Trả lời</Text>
              </Pressable>
            )}
            {canDelete && onDelete && (
              <Pressable onPress={() => onDelete(comment)}>
                <Text className="text-xs font-semibold text-rose-500">Xóa</Text>
              </Pressable>
            )}
            {currentUserId !== comment.user_id && onReport && (
              <Pressable onPress={() => onReport(comment)} className="flex-row items-center">
                <Ionicons name="flag-outline" size={12} color={colors.textMuted} />
                <Text className="ml-1 text-xs text-muted">Báo cáo</Text>
              </Pressable>
            )}
          </View>
        </View>
      </View>

      {comment.replies && comment.replies.length > 0 && (
        <View>
          {comment.replies.map((reply) => (
            <CommentItem
              key={reply.id}
              comment={reply}
              currentUserId={currentUserId}
              postOwnerId={postOwnerId}
              onDelete={onDelete}
              onReport={onReport}
              onPressAuthor={onPressAuthor}
              isReply
            />
          ))}
        </View>
      )}
    </View>
  );
}
