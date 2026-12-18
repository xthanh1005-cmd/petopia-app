import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect, useLocalSearchParams } from 'expo-router';
import React, { useCallback, useEffect, useRef, useState } from 'react';
import {
  ActivityIndicator,
  KeyboardAvoidingView,
  Platform,
  Pressable,
  ScrollView,
  Text,
  TextInput as RNTextInput,
  View,
} from 'react-native';
import { CommentItem } from '@/components/community/CommentItem';
import { PostCard } from '@/components/community/PostCard';
import { EmptyState } from '@/components/feedback/EmptyState';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { useAuth } from '@/hooks/useAuth';
import { usePagination } from '@/hooks/usePagination';
import { postService } from '@/services/post.service';
import { colors } from '@/theme/colors';
import { Comment, Post } from '@/types/models';
import { confirmAction } from '@/utils/format';
import { extractApiError } from '@/utils/validation';

export default function PostDetailScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { user, isAuthenticated, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [post, setPost] = useState<Post | null>(null);
  const [loadingPost, setLoadingPost] = useState(true);
  const [postError, setPostError] = useState<string | null>(null);
  const [commentText, setCommentText] = useState('');
  const [replyTo, setReplyTo] = useState<Comment | null>(null);
  const [sendingComment, setSendingComment] = useState(false);
  const hasFocusedRef = useRef(false);

  const loadPost = useCallback(async () => {
    setLoadingPost(true);
    setPostError(null);
    try {
      const data = await postService.getPost(id);
      setPost(data);
    } catch (err) {
      setPostError(extractApiError(err).message);
    } finally {
      setLoadingPost(false);
    }
  }, [id]);

  useEffect(() => {
    if (id) void loadPost();
  }, [id, loadPost]);

  useFocusEffect(
    useCallback(() => {
      if (!hasFocusedRef.current) {
        hasFocusedRef.current = true;
        return;
      }
      if (id) void loadPost();
    }, [id, loadPost])
  );

  const commentFetcher = useCallback(
    (page: number, perPage: number) => postService.getComments(id, { page, per_page: perPage }),
    [id]
  );

  const {
    items: comments,
    loading: loadingComments,
    loadingMore,
    hasMore,
    reload: reloadComments,
    loadMore: loadMoreComments,
  } = usePagination<Comment>(commentFetcher, [id], { enabled: Boolean(id) });

  const handleToggleLike = async () => {
    if (!post || !requireAuth(`/community/${id}`)) return;
    try {
      const res = await postService.toggleLike(post.id);
      setPost((prev) =>
        prev ? { ...prev, is_liked: res.liked, likes_count: res.likes_count } : prev
      );
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    }
  };

  const handleDeletePost = () => {
    if (!post) return;
    confirmAction('Xóa bài viết', 'Bạn chắc chắn muốn xóa bài viết này?', async () => {
      try {
        await postService.deletePost(post.id);
        showToast('Đã xóa bài viết.');
        if (router.canGoBack()) {
          router.back();
        } else {
          router.replace('/(tabs)/community');
        }
      } catch (err) {
        showToast(extractApiError(err).message, 'error');
      }
    }, 'Xóa', true);
  };

  const handleSendComment = async () => {
    if (!requireAuth(`/community/${id}`)) return;
    if (!commentText.trim()) return;

    setSendingComment(true);
    try {
      await postService.createComment(id, {
        content: commentText.trim(),
        parent_id: replyTo?.id ?? null,
      });
      setCommentText('');
      setReplyTo(null);
      await Promise.all([reloadComments(), loadPost()]);
      showToast('Đã gửi bình luận.');
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    } finally {
      setSendingComment(false);
    }
  };

  const handleDeleteComment = (comment: Comment) => {
    confirmAction('Xóa bình luận', 'Bạn muốn xóa bình luận này?', async () => {
      try {
        await postService.deleteComment(comment.id);
        await Promise.all([reloadComments(), loadPost()]);
        showToast('Đã xóa bình luận.');
      } catch (err) {
        showToast(extractApiError(err).message, 'error');
      }
    }, 'Xóa', true);
  };

  return (
    <Screen edges={['top', 'bottom']}>
      <Header title="Chi tiết bài viết" />
      <KeyboardAvoidingView
        className="flex-1"
        behavior={Platform.OS === 'ios' ? 'padding' : undefined}
      >
        {loadingPost ? (
          <Loading />
        ) : postError || !post ? (
          <ErrorView message={postError || 'Không tìm thấy bài viết.'} onRetry={loadPost} />
        ) : (
          <ScrollView className="flex-1 px-4" showsVerticalScrollIndicator={false}>
            <PostCard
              post={post}
              fullContent
              isOwner={Boolean(user && user.id === post.user_id)}
              onPressAuthor={() => router.push(`/profile/${post.user_id}`)}
              onToggleLike={handleToggleLike}
              onEdit={() => router.push(`/community/edit/${post.id}`)}
              onDelete={handleDeletePost}
              onReport={() => {
                if (requireAuth(`/reports/create?target_type=post&target_id=${post.id}`)) {
                  router.push(`/reports/create?target_type=post&target_id=${post.id}`);
                }
              }}
            />

            <Text className="mt-2 mb-3 text-base font-bold text-navy">
              Bình luận ({post.comments_count ?? comments.length})
            </Text>

            {loadingComments && comments.length === 0 ? (
              <Loading />
            ) : comments.length === 0 ? (
              <EmptyState
                icon="chatbubble-outline"
                title="Chưa có bình luận nào"
                subtitle="Hãy chia sẻ ý kiến của bạn bên dưới."
              />
            ) : (
              <View className="pb-6">
                {comments.map((comment) => (
                  <CommentItem
                    key={comment.id}
                    comment={comment}
                    currentUserId={user?.id}
                    postOwnerId={post.user_id}
                    onReply={(c) => setReplyTo(c)}
                    onDelete={handleDeleteComment}
                    onPressAuthor={(uid) => router.push(`/profile/${uid}`)}
                    onReport={(c) => {
                      if (requireAuth(`/reports/create?target_type=comment&target_id=${c.id}`)) {
                        router.push(`/reports/create?target_type=comment&target_id=${c.id}`);
                      }
                    }}
                  />
                ))}

                {hasMore && (
                  <Pressable
                    onPress={loadMoreComments}
                    className="mt-2 items-center rounded-full bg-surface-muted py-2.5"
                  >
                    {loadingMore ? (
                      <ActivityIndicator size="small" color={colors.primary} />
                    ) : (
                      <Text className="text-xs font-bold text-brand">Tải thêm bình luận</Text>
                    )}
                  </Pressable>
                )}
              </View>
            )}
          </ScrollView>
        )}

        {/* Pinned Bottom Comment Bar */}
        {post && (
          <View className="border-t border-slate-100 bg-white px-4 py-2.5">
            {replyTo && (
              <View className="mb-2 flex-row items-center justify-between rounded-xl bg-pastel-blue px-3 py-1.5">
                <Text className="text-xs text-navy flex-1" numberOfLines={1}>
                  Đang trả lời <Text className="font-bold">{replyTo.user?.full_name}</Text>
                </Text>
                <Pressable onPress={() => setReplyTo(null)}>
                  <Ionicons name="close" size={16} color={colors.textSecondary} />
                </Pressable>
              </View>
            )}

            {isAuthenticated ? (
              <View className="flex-row items-center gap-2">
                <RNTextInput
                  value={commentText}
                  onChangeText={setCommentText}
                  placeholder={replyTo ? 'Viết phản hồi...' : 'Viết bình luận của bạn...'}
                  placeholderTextColor={colors.textMuted}
                  style={
                    Platform.OS === 'web'
                      ? ({ outlineStyle: 'none', outlineWidth: 0, boxShadow: 'none' } as never)
                      : undefined
                  }
                  className="flex-1 rounded-full border border-slate-200 bg-surface px-4 py-2.5 text-sm text-navy"
                />
                <Pressable
                  onPress={handleSendComment}
                  disabled={sendingComment || !commentText.trim()}
                  className={`h-11 w-11 items-center justify-center rounded-full bg-brand ${
                    sendingComment || !commentText.trim() ? 'opacity-50' : 'active:opacity-85'
                  }`}
                >
                  {sendingComment ? (
                    <ActivityIndicator size="small" color={colors.white} />
                  ) : (
                    <Ionicons name="send" size={18} color={colors.white} />
                  )}
                </Pressable>
              </View>
            ) : (
              <Pressable
                onPress={() => requireAuth(`/community/${id}`)}
                className="items-center rounded-full bg-pastel-blue py-3"
              >
                <Text className="text-sm font-bold text-brand">
                  Đăng nhập để tham gia bình luận
                </Text>
              </Pressable>
            )}
          </View>
        )}
      </KeyboardAvoidingView>
    </Screen>
  );
}
