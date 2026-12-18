import { Ionicons } from '@expo/vector-icons';
import * as ImagePicker from 'expo-image-picker';
import { router, useLocalSearchParams } from 'expo-router';
import React, { useCallback, useEffect, useState } from 'react';
import {
  ActivityIndicator,
  FlatList,
  Image,
  KeyboardAvoidingView,
  Platform,
  Pressable,
  Text,
  TextInput as RNTextInput,
  View,
} from 'react-native';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { Avatar } from '@/components/ui/Avatar';
import { useAuth } from '@/hooks/useAuth';
import { chatService } from '@/services/chat.service';
import { colors } from '@/theme/colors';
import { PickedFile } from '@/types/api';
import { Conversation, Message } from '@/types/models';
import { confirmAction, formatDateTime, resolveImageUrl } from '@/utils/format';
import { extractApiError } from '@/utils/validation';

export default function ChatConversationScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { user, isAuthenticated, isLoading, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [conversation, setConversation] = useState<Conversation | null>(null);
  const [messages, setMessages] = useState<Message[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [text, setText] = useState('');
  const [pickedImage, setPickedImage] = useState<PickedFile | null>(null);
  const [sending, setSending] = useState(false);

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      requireAuth(`/chat/${id}`);
    }
  }, [id, isAuthenticated, isLoading, requireAuth]);

  const loadChat = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const [conv, msgRes] = await Promise.all([
        chatService.getConversation(id),
        chatService.getMessages(id, { per_page: 40 }),
      ]);
      setConversation(conv);
      setMessages(msgRes.data);
      void chatService.markAsRead(id).catch(() => {});
    } catch (err) {
      setError(extractApiError(err).message);
    } finally {
      setLoading(false);
    }
  }, [id]);

  useEffect(() => {
    if (id && isAuthenticated) void loadChat();
  }, [id, isAuthenticated, loadChat]);

  const otherUser =
    conversation?.members?.find((m) => m.user_id !== user?.id)?.user ||
    conversation?.members?.[0]?.user;

  const handlePickImage = async () => {
    const perm = await ImagePicker.requestMediaLibraryPermissionsAsync();
    if (!perm.granted) return;
    const result = await ImagePicker.launchImageLibraryAsync({
      mediaTypes: ['images'],
      quality: 0.85,
    });
    if (result.canceled || !result.assets[0]) return;
    const asset = result.assets[0];
    setPickedImage({
      uri: asset.uri,
      name: asset.fileName || `msg-${Date.now()}.jpg`,
      type: asset.mimeType || 'image/jpeg',
      file: (asset as unknown as { file?: File }).file,
    });
  };

  const handleSend = async () => {
    if (!text.trim() && !pickedImage) return;
    setSending(true);
    try {
      const sent = await chatService.sendMessage(id, {
        message_type: pickedImage ? 'image' : 'text',
        content: text.trim() || undefined,
        attachment: pickedImage,
      });
      setMessages((prev) => [sent, ...prev]);
      setText('');
      setPickedImage(null);
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    } finally {
      setSending(false);
    }
  };

  const handleDeleteMessage = (msg: Message) => {
    if (msg.sender_id !== user?.id) return;
    confirmAction('Xóa tin nhắn', 'Bạn muốn xóa tin nhắn này?', async () => {
      try {
        await chatService.deleteMessage(msg.id);
        setMessages((prev) => prev.filter((m) => m.id !== msg.id));
      } catch (err) {
        showToast(extractApiError(err).message, 'error');
      }
    }, 'Xóa', true);
  };

  return (
    <Screen edges={['top', 'bottom']}>
      <Header
        title={otherUser?.full_name || 'Trò chuyện'}
        right={
          otherUser ? (
            <Pressable onPress={() => router.push(`/profile/${otherUser.id}`)}>
              <Avatar uri={otherUser.avatar} name={otherUser.full_name} size={36} />
            </Pressable>
          ) : undefined
        }
      />

      <KeyboardAvoidingView
        className="flex-1"
        behavior={Platform.OS === 'ios' ? 'padding' : undefined}
      >
        {loading ? (
          <Loading />
        ) : error ? (
          <ErrorView message={error} onRetry={loadChat} />
        ) : (
          <FlatList
            data={Platform.OS === 'web' ? [...messages].reverse() : messages}
            inverted={Platform.OS !== 'web'}
            keyExtractor={(item) => String(item.id)}
            contentContainerStyle={{ padding: 16, flexGrow: 1 }}
            renderItem={({ item }) => {
              const isMine = item.sender_id === user?.id;
              return (
                <Pressable
                  onLongPress={() => handleDeleteMessage(item)}
                  className={`mb-3 max-w-[80%] ${isMine ? 'self-end items-end' : 'self-start items-start'}`}
                >
                  <View
                    className={`rounded-3xl px-4 py-2.5 ${
                      isMine ? 'bg-brand rounded-br-md' : 'bg-surface-muted rounded-bl-md'
                    }`}
                  >
                    {item.attachment_url ? (
                      <Image
                        source={{ uri: resolveImageUrl(item.attachment_url) }}
                        className="mb-1.5 h-44 w-52 rounded-2xl bg-white/30"
                        resizeMode="cover"
                      />
                    ) : null}
                    {item.content ? (
                      <Text
                        className={`text-[14px] leading-5 ${isMine ? 'text-white' : 'text-navy'}`}
                      >
                        {item.content}
                      </Text>
                    ) : null}
                  </View>
                  <View className="mt-1 flex-row items-center gap-2 px-1">
                    <Text className="text-[10px] text-muted">
                      {formatDateTime(item.created_at)}
                    </Text>
                    {isMine && (
                      <Pressable onPress={() => handleDeleteMessage(item)} hitSlop={6}>
                        <Ionicons name="trash-outline" size={12} color={colors.textMuted} />
                      </Pressable>
                    )}
                  </View>
                </Pressable>
              );
            }}
            showsVerticalScrollIndicator={false}
          />
        )}

        {/* Composer */}
        <View className="border-t border-slate-100 bg-white px-3 py-2.5">
          {pickedImage && (
            <View className="mb-2 flex-row items-center">
              <View className="relative h-14 w-14 rounded-xl overflow-hidden">
                <Image source={{ uri: pickedImage.uri }} className="h-full w-full" />
                <Pressable
                  onPress={() => setPickedImage(null)}
                  className="absolute right-0.5 top-0.5 h-5 w-5 items-center justify-center rounded-full bg-white"
                >
                  <Ionicons name="close" size={12} color={colors.heart} />
                </Pressable>
              </View>
            </View>
          )}

          <View className="flex-row items-center gap-2">
            <Pressable
              onPress={handlePickImage}
              className="h-10 w-10 items-center justify-center rounded-full bg-pastel-blue"
            >
              <Ionicons name="image-outline" size={20} color={colors.primary} />
            </Pressable>

            <RNTextInput
              value={text}
              onChangeText={setText}
              onSubmitEditing={() => void handleSend()}
              returnKeyType="send"
              placeholder="Nhập tin nhắn..."
              placeholderTextColor={colors.textMuted}
              style={
                Platform.OS === 'web'
                  ? ({ outlineStyle: 'none', outlineWidth: 0, boxShadow: 'none' } as never)
                  : undefined
              }
              className="flex-1 rounded-full border border-slate-200 bg-surface px-4 py-2.5 text-sm text-navy"
            />

            <Pressable
              onPress={handleSend}
              disabled={sending || (!text.trim() && !pickedImage)}
              className={`h-11 w-11 items-center justify-center rounded-full bg-brand ${
                sending || (!text.trim() && !pickedImage) ? 'opacity-50' : 'active:opacity-85'
              }`}
            >
              {sending ? (
                <ActivityIndicator size="small" color={colors.white} />
              ) : (
                <Ionicons name="send" size={18} color={colors.white} />
              )}
            </Pressable>
          </View>
        </View>
      </KeyboardAvoidingView>
    </Screen>
  );
}
