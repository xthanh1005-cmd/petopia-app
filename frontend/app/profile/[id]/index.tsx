import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect, useLocalSearchParams } from 'expo-router';
import React, { useCallback, useEffect, useRef, useState } from 'react';
import { Pressable, ScrollView, Text, View } from 'react-native';
import { PostCard } from '@/components/community/PostCard';
import { EmptyState } from '@/components/feedback/EmptyState';
import { ErrorView } from '@/components/feedback/Error';
import { Loading } from '@/components/feedback/Loading';
import { useToast } from '@/components/feedback/Toast';
import { Header } from '@/components/layout/Header';
import { Screen } from '@/components/layout/Screen';
import { PetCard } from '@/components/pets/PetCard';
import { Avatar } from '@/components/ui/Avatar';
import { Button } from '@/components/ui/Button';
import { Chip } from '@/components/ui/Chip';
import { useAuth } from '@/hooks/useAuth';
import { chatService } from '@/services/chat.service';
import { postService } from '@/services/post.service';
import { userService } from '@/services/user.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { Pet, Post, User } from '@/types/models';
import { confirmAction } from '@/utils/format';
import { extractApiError } from '@/utils/validation';

type ProfileTab = 'posts' | 'pets' | 'followers' | 'following';

export default function PublicProfileScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { user: currentUser, requireAuth } = useAuth();
  const { showToast } = useToast();

  const [profile, setProfile] = useState<User | null>(null);
  const [activeTab, setActiveTab] = useState<ProfileTab>('posts');
  const [posts, setPosts] = useState<Post[]>([]);
  const [pets, setPets] = useState<Pet[]>([]);
  const [followers, setFollowers] = useState<User[]>([]);
  const [following, setFollowing] = useState<User[]>([]);
  const [loading, setLoading] = useState(true);
  const [tabLoading, setTabLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [followBusy, setFollowBusy] = useState(false);
  const hasFocusedRef = useRef(false);

  const loadProfile = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const data = await userService.getUser(id);
      setProfile(data);
    } catch (err) {
      setError(extractApiError(err).message);
    } finally {
      setLoading(false);
    }
  }, [id]);

  const loadTabContent = useCallback(
    async (tab: ProfileTab) => {
      setTabLoading(true);
      try {
        if (tab === 'posts') {
          const res = await userService.getUserPosts(id, { per_page: 20 });
          setPosts(res.data);
        } else if (tab === 'pets') {
          const res = await userService.getUserPets(id, { per_page: 20 });
          setPets(res.data);
        } else if (tab === 'followers') {
          const res = await userService.getFollowers(id, { per_page: 30 });
          setFollowers(res.data);
        } else {
          const res = await userService.getFollowing(id, { per_page: 30 });
          setFollowing(res.data);
        }
      } catch {
        // Keep previous tab state on minor fetch failure
      } finally {
        setTabLoading(false);
      }
    },
    [id]
  );

  useEffect(() => {
    if (id) void loadProfile();
  }, [id, loadProfile]);

  useEffect(() => {
    if (id) void loadTabContent(activeTab);
  }, [id, activeTab, loadTabContent]);

  useFocusEffect(
    useCallback(() => {
      if (!hasFocusedRef.current) {
        hasFocusedRef.current = true;
        return;
      }
      if (id) {
        void loadProfile();
        void loadTabContent(activeTab);
      }
    }, [id, activeTab, loadProfile, loadTabContent])
  );

  const handleDeletePost = (post: Post) => {
    confirmAction(
      'Xóa bài viết',
      'Bạn chắc chắn muốn xóa bài viết này?',
      async () => {
        try {
          await postService.deletePost(post.id);
          setPosts((prev) => prev.filter((p) => p.id !== post.id));
          showToast('Đã xóa bài viết.');
        } catch (err) {
          showToast(extractApiError(err).message, 'error');
        }
      },
      'Xóa',
      true
    );
  };

  const isSelf = Boolean(currentUser && profile && currentUser.id === profile.id);

  const handleToggleFollow = async () => {
    if (!profile || !requireAuth(`/profile/${id}`)) return;
    setFollowBusy(true);
    try {
      const res = await userService.toggleFollow(profile.id);
      setProfile((prev) =>
        prev
          ? { ...prev, is_following: res.following, followers_count: res.followers_count }
          : prev
      );
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    } finally {
      setFollowBusy(false);
    }
  };

  const handleChat = async () => {
    if (!profile || !requireAuth(`/profile/${id}`)) return;
    try {
      const conv = await chatService.createOrGetConversation({ participant_id: profile.id });
      router.push(`/chat/${conv.id}`);
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    }
  };

  const handleToggleLike = async (post: Post) => {
    if (!requireAuth(`/profile/${id}`)) return;
    try {
      const res = await postService.toggleLike(post.id);
      setPosts((prev) =>
        prev.map((p) =>
          p.id === post.id ? { ...p, is_liked: res.liked, likes_count: res.likes_count } : p
        )
      );
    } catch (err) {
      showToast(extractApiError(err).message, 'error');
    }
  };

  return (
    <Screen edges={['top', 'bottom']}>
      <Header
        title="Hồ sơ thành viên"
        right={
          !isSelf && profile ? (
            <Pressable
              onPress={() => {
                if (requireAuth(`/reports/create?target_type=user&target_id=${profile.id}`)) {
                  router.push(`/reports/create?target_type=user&target_id=${profile.id}`);
                }
              }}
              className="h-10 w-10 items-center justify-center rounded-full bg-surface-muted"
            >
              <Ionicons name="flag-outline" size={18} color={colors.heart} />
            </Pressable>
          ) : undefined
        }
      />

      {loading ? (
        <Loading />
      ) : error || !profile ? (
        <ErrorView message={error || 'Không tìm thấy người dùng.'} onRetry={loadProfile} />
      ) : (
        <ScrollView className="flex-1 px-4" showsVerticalScrollIndicator={false}>
          <View
            style={shadows.card}
            className="mt-2 mb-5 items-center rounded-[28px] bg-white p-5 border border-slate-100"
          >
            <Avatar uri={profile.avatar} name={profile.full_name} size={84} />
            <Text className="mt-3 text-xl font-extrabold text-navy text-center">
              {profile.full_name}
            </Text>
            <View className="mt-1.5 rounded-full bg-pastel-blue px-3 py-1">
              <Text className="text-xs font-bold text-brand">
                {profile.role?.name || 'Thành viên Petopia'}
              </Text>
            </View>
            {profile.address ? (
              <Text className="mt-2 text-xs text-slate-sub text-center">{profile.address}</Text>
            ) : null}

            <View className="mt-4 w-full flex-row justify-between rounded-2xl bg-surface p-3">
              <View className="items-center flex-1">
                <Text className="text-base font-extrabold text-navy">{profile.posts_count ?? 0}</Text>
                <Text className="text-[11px] text-slate-sub">Bài viết</Text>
              </View>
              <View className="items-center flex-1 border-l border-slate-200">
                <Text className="text-base font-extrabold text-navy">{profile.pets_count ?? 0}</Text>
                <Text className="text-[11px] text-slate-sub">Thú cưng</Text>
              </View>
              <View className="items-center flex-1 border-l border-slate-200">
                <Text className="text-base font-extrabold text-navy">
                  {profile.followers_count ?? 0}
                </Text>
                <Text className="text-[11px] text-slate-sub">Theo dõi</Text>
              </View>
              <View className="items-center flex-1 border-l border-slate-200">
                <Text className="text-base font-extrabold text-navy">
                  {profile.following_count ?? 0}
                </Text>
                <Text className="text-[11px] text-slate-sub">Đang theo</Text>
              </View>
            </View>

            {!isSelf && (
              <View className="mt-4 w-full flex-row gap-3">
                <View className="flex-1">
                  <Button
                    title={profile.is_following ? 'Đang theo dõi' : 'Theo dõi'}
                    variant={profile.is_following ? 'outline' : 'primary'}
                    size="sm"
                    loading={followBusy}
                    onPress={handleToggleFollow}
                  />
                </View>
                <View className="flex-1">
                  <Button
                    title="Nhắn tin"
                    variant="secondary"
                    size="sm"
                    onPress={handleChat}
                  />
                </View>
              </View>
            )}
          </View>

          <ScrollView horizontal showsHorizontalScrollIndicator={false} className="mb-4">
            <View className="flex-row gap-2">
              <Chip
                label="Bài viết"
                selected={activeTab === 'posts'}
                onPress={() => setActiveTab('posts')}
              />
              <Chip
                label="Thú cưng"
                selected={activeTab === 'pets'}
                onPress={() => setActiveTab('pets')}
              />
              <Chip
                label="Người theo dõi"
                selected={activeTab === 'followers'}
                onPress={() => setActiveTab('followers')}
              />
              <Chip
                label="Đang theo dõi"
                selected={activeTab === 'following'}
                onPress={() => setActiveTab('following')}
              />
            </View>
          </ScrollView>

          {tabLoading ? (
            <Loading />
          ) : activeTab === 'posts' ? (
            posts.length > 0 ? (
              posts.map((post) => (
                <PostCard
                  key={post.id}
                  post={post}
                  isOwner={Boolean(currentUser && currentUser.id === post.user_id)}
                  onPress={() => router.push(`/community/${post.id}`)}
                  onToggleLike={() => handleToggleLike(post)}
                  onEdit={() => router.push(`/community/edit/${post.id}`)}
                  onDelete={() => handleDeletePost(post)}
                  onReport={() => {
                    const targetUrl = `/reports/create?target_type=post&target_id=${post.id}`;
                    if (requireAuth(targetUrl)) {
                      router.push(targetUrl);
                    }
                  }}
                />
              ))
            ) : (
              <EmptyState title="Chưa có bài viết nào" />
            )
          ) : activeTab === 'pets' ? (
            pets.length > 0 ? (
              <View className="flex-row flex-wrap justify-between pb-6">
                {pets.map((pet, idx) => (
                  <PetCard
                    key={pet.id}
                    pet={pet}
                    index={idx}
                    onPress={() => router.push(`/pets/${pet.id}`)}
                  />
                ))}
              </View>
            ) : (
              <EmptyState title="Chưa có thú cưng nào" />
            )
          ) : (
            (() => {
              const list = activeTab === 'followers' ? followers : following;
              return list.length > 0 ? (
                <View className="gap-2.5 pb-6">
                  {list.map((person) => (
                    <Pressable
                      key={person.id}
                      onPress={() => router.push(`/profile/${person.id}`)}
                      className="flex-row items-center rounded-2xl bg-surface p-3"
                    >
                      <Avatar uri={person.avatar} name={person.full_name} size={42} />
                      <View className="ml-3 flex-1">
                        <Text className="text-sm font-bold text-navy">{person.full_name}</Text>
                        <Text className="text-xs text-slate-sub">
                          {person.role?.name || 'Thành viên'}
                        </Text>
                      </View>
                      <Ionicons name="chevron-forward" size={18} color={colors.textMuted} />
                    </Pressable>
                  ))}
                </View>
              ) : (
                <EmptyState
                  icon="people-outline"
                  title={
                    activeTab === 'followers'
                      ? 'Chưa có người theo dõi'
                      : 'Chưa theo dõi ai'
                  }
                />
              );
            })()
          )}
        </ScrollView>
      )}
    </Screen>
  );
}
