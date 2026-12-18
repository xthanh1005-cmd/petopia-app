import { Ionicons } from '@expo/vector-icons';
import React, { useState } from 'react';
import { Image, Pressable, Text, View } from 'react-native';
import { Avatar } from '@/components/ui/Avatar';
import { Button } from '@/components/ui/Button';
import { Chip } from '@/components/ui/Chip';
import { ImagePickerField, TextInput } from '@/components/ui/TextInput';
import { PostPayload } from '@/services/post.service';
import { colors } from '@/theme/colors';
import { shadows } from '@/theme/spacing';
import { PickedFile } from '@/types/api';
import { Post, PostCategory, PostImage, PostVisibility, User } from '@/types/models';
import { resolveImageUrl } from '@/utils/format';
import { getFieldError, validateRequired } from '@/utils/validation';

interface PostComposerBarProps {
  user?: User | null;
  onPress: () => void;
}

export function PostComposerBar({ user, onPress }: PostComposerBarProps) {
  return (
    <Pressable
      onPress={onPress}
      style={shadows.soft}
      className="mb-4 flex-row items-center rounded-3xl bg-white p-3.5 border border-slate-100 active:opacity-90"
    >
      <Avatar uri={user?.avatar} name={user?.full_name} size={40} />
      <View className="ml-3 flex-1 rounded-full bg-surface px-4 py-2.5">
        <Text className="text-sm text-slate-sub">Bạn đang nghĩ gì về thú cưng hôm nay?</Text>
      </View>
      <View className="ml-2.5 h-10 w-10 items-center justify-center rounded-full bg-pastel-blue">
        <Ionicons name="image-outline" size={20} color={colors.primary} />
      </View>
    </Pressable>
  );
}

interface PostComposerProps {
  initialValues?: Post | null;
  categories: PostCategory[];
  onSubmit: (payload: PostPayload) => Promise<void>;
  onCancel?: () => void;
  submitLabel?: string;
  apiErrors?: Record<string, string[]>;
}

const VISIBILITY_OPTIONS: { value: PostVisibility; label: string }[] = [
  { value: 'public', label: 'Công khai' },
  { value: 'friends', label: 'Bạn bè' },
  { value: 'private', label: 'Riêng tư' },
];

export function PostComposer({
  initialValues,
  categories,
  onSubmit,
  onCancel,
  submitLabel = 'Đăng bài viết',
  apiErrors,
}: PostComposerProps) {
  const [content, setContent] = useState(initialValues?.content ?? '');
  const [categoryId, setCategoryId] = useState<number | null>(
    initialValues?.category_id ?? categories[0]?.id ?? null
  );
  const [visibility, setVisibility] = useState<PostVisibility>(
    initialValues?.visibility ?? 'public'
  );
  const [existingImages, setExistingImages] = useState<PostImage[]>(initialValues?.images ?? []);
  const [removedIds, setRemovedIds] = useState<number[]>([]);
  const [imageFiles, setImageFiles] = useState<PickedFile[]>([]);
  const [submitting, setSubmitting] = useState(false);
  const [localError, setLocalError] = useState<string | undefined>();

  const handleRemoveExisting = (img: PostImage) => {
    setRemovedIds((prev) => [...prev, img.id]);
    setExistingImages((prev) => prev.filter((item) => item.id !== img.id));
  };

  const handleSubmit = async () => {
    const err = validateRequired(content, 'nội dung bài viết');
    setLocalError(err);
    if (err) return;

    setSubmitting(true);
    try {
      await onSubmit({
        content: content.trim(),
        category_id: categoryId,
        visibility,
        remove_image_ids: removedIds.length > 0 ? removedIds : undefined,
        image_files: imageFiles.length > 0 ? imageFiles : undefined,
      });
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <View className="pb-6">
      <TextInput
        label="Nội dung bài viết"
        required
        value={content}
        onChangeText={setContent}
        multiline
        placeholder="Chia sẻ kinh nghiệm, câu chuyện hoặc đặt câu hỏi cho cộng đồng Petopia..."
        error={getFieldError(apiErrors, 'content', localError)}
      />

      {categories.length > 0 && (
        <View className="mb-4">
          <Text className="mb-2 text-[13px] font-semibold text-navy">Danh mục bài viết</Text>
          <View className="flex-row flex-wrap gap-2">
            {categories.map((cat) => (
              <Chip
                key={cat.id}
                label={cat.name}
                selected={categoryId === cat.id}
                onPress={() => setCategoryId(cat.id)}
              />
            ))}
          </View>
        </View>
      )}

      {existingImages.length > 0 && (
        <View className="mb-4">
          <Text className="mb-2 text-[13px] font-semibold text-navy">Ảnh hiện tại</Text>
          <View className="flex-row flex-wrap gap-2.5">
            {existingImages.map((img) => (
              <View
                key={img.id}
                className="relative h-20 w-20 rounded-2xl overflow-hidden bg-surface-muted"
              >
                <Image
                  source={{ uri: resolveImageUrl(img.image_url) }}
                  className="h-full w-full"
                  resizeMode="cover"
                />
                <Pressable
                  onPress={() => handleRemoveExisting(img)}
                  className="absolute right-1 top-1 h-6 w-6 items-center justify-center rounded-full bg-white/95"
                >
                  <Ionicons name="close" size={14} color={colors.heart} />
                </Pressable>
              </View>
            ))}
          </View>
        </View>
      )}

      <ImagePickerField
        label="Thêm hình ảnh"
        multiple
        files={imageFiles}
        onChangeFiles={setImageFiles}
        hint="Chọn ảnh đính kèm bài viết"
      />

      <View className="mb-5">
        <Text className="mb-2 text-[13px] font-semibold text-navy">Quyền hiển thị</Text>
        <View className="flex-row flex-wrap gap-2">
          {VISIBILITY_OPTIONS.map((opt) => (
            <Chip
              key={opt.value}
              label={opt.label}
              selected={visibility === opt.value}
              onPress={() => setVisibility(opt.value)}
            />
          ))}
        </View>
      </View>

      <View className="gap-3">
        <Button title={submitLabel} onPress={handleSubmit} loading={submitting} />
        {onCancel && <Button title="Hủy" variant="outline" onPress={onCancel} />}
      </View>
    </View>
  );
}
