import { Ionicons } from '@expo/vector-icons';
import DateTimePicker, { DateTimePickerEvent } from '@react-native-community/datetimepicker';
import * as ImagePicker from 'expo-image-picker';
import React, { useState } from 'react';
import {
  Image,
  Platform,
  Pressable,
  Text,
  TextInput as RNTextInput,
  TextInputProps as RNTextInputProps,
  View,
} from 'react-native';
import { colors } from '@/theme/colors';
import { PickedFile } from '@/types/api';
import { formatDate, formatDateTime, resolveImageUrl } from '@/utils/format';

interface TextInputProps extends RNTextInputProps {
  label?: string;
  required?: boolean;
  error?: string;
  helperText?: string;
  isPassword?: boolean;
  leftIcon?: keyof typeof Ionicons.glyphMap;
  containerClassName?: string;
}

export function TextInput({
  label,
  required = false,
  error,
  helperText,
  isPassword = false,
  leftIcon,
  multiline = false,
  containerClassName = '',
  className = '',
  onFocus,
  onBlur,
  ...rest
}: TextInputProps) {
  const [focused, setFocused] = useState(false);
  const [secure, setSecure] = useState(isPassword);

  const borderClass = error
    ? 'border-rose-400 bg-rose-50/30'
    : focused
      ? 'border-brand bg-white'
      : 'border-slate-200 bg-white';

  return (
    <View className={`mb-4 ${containerClassName}`}>
      {label && (
        <Text className="mb-1.5 text-[13px] font-semibold text-navy">
          {label}
          {required ? <Text className="text-rose-500"> *</Text> : null}
        </Text>
      )}

      <View
        className={`flex-row items-center rounded-2xl border px-4 ${
          multiline ? 'min-h-[112px] items-start py-3' : 'h-[52px]'
        } ${borderClass}`}
      >
        {leftIcon && (
          <View className={`mr-2.5 ${multiline ? 'mt-0.5' : ''}`}>
            <Ionicons
              name={leftIcon}
              size={18}
              color={error ? colors.danger : focused ? colors.primary : colors.textMuted}
            />
          </View>
        )}

        <RNTextInput
          placeholderTextColor={colors.textMuted}
          secureTextEntry={secure}
          multiline={multiline}
          textAlignVertical={multiline ? 'top' : 'center'}
          onFocus={(e) => {
            setFocused(true);
            onFocus?.(e);
          }}
          onBlur={(e) => {
            setFocused(false);
            onBlur?.(e);
          }}
          className={`flex-1 text-[15px] text-navy ${multiline ? 'min-h-[86px]' : ''} ${className}`}
          {...rest}
        />

        {isPassword && (
          <Pressable
            onPress={() => setSecure((prev) => !prev)}
            className="ml-2 h-9 w-9 items-center justify-center rounded-full bg-surface-muted"
            hitSlop={8}
          >
            <Ionicons
              name={secure ? 'eye-off-outline' : 'eye-outline'}
              size={18}
              color={colors.textSecondary}
            />
          </Pressable>
        )}
      </View>

      {error ? (
        <View className="mt-1.5 flex-row items-center">
          <Ionicons name="alert-circle" size={14} color={colors.danger} />
          <Text className="ml-1 text-xs font-medium text-rose-600 flex-1">{error}</Text>
        </View>
      ) : helperText ? (
        <Text className="mt-1 text-xs text-slate-sub">{helperText}</Text>
      ) : null}
    </View>
  );
}

interface DatePickerFieldProps {
  label: string;
  value: string;
  onChange: (value: string) => void;
  mode?: 'date' | 'datetime';
  required?: boolean;
  error?: string;
  placeholder?: string;
}

function toIsoDate(d: Date, mode: 'date' | 'datetime'): string {
  const yyyy = d.getFullYear();
  const mm = String(d.getMonth() + 1).padStart(2, '0');
  const dd = String(d.getDate()).padStart(2, '0');
  if (mode === 'date') {
    return `${yyyy}-${mm}-${dd}`;
  }
  const hh = String(d.getHours()).padStart(2, '0');
  const min = String(d.getMinutes()).padStart(2, '0');
  return `${yyyy}-${mm}-${dd} ${hh}:${min}:00`;
}

export function DatePickerField({
  label,
  value,
  onChange,
  mode = 'date',
  required = false,
  error,
  placeholder = 'Chọn ngày',
}: DatePickerFieldProps) {
  const [showPicker, setShowPicker] = useState(false);
  const [pickerMode, setPickerMode] = useState<'date' | 'time'>('date');

  const parsedDate = (() => {
    if (!value) return new Date();
    const d = new Date(value.includes('T') ? value : value.replace(' ', 'T'));
    return Number.isNaN(d.getTime()) ? new Date() : d;
  })();

  if (Platform.OS === 'web') {
    return (
      <TextInput
        label={label}
        required={required}
        value={value}
        onChangeText={onChange}
        placeholder={mode === 'date' ? 'YYYY-MM-DD (VD: 2026-12-11)' : 'YYYY-MM-DD HH:mm:00'}
        leftIcon="calendar-outline"
        error={error}
      />
    );
  }

  const handleChange = (event: DateTimePickerEvent, selected?: Date) => {
    if (event.type === 'dismissed' || !selected) {
      setShowPicker(false);
      setPickerMode('date');
      return;
    }

    if (mode === 'datetime' && Platform.OS === 'android' && pickerMode === 'date') {
      const merged = new Date(selected);
      merged.setHours(parsedDate.getHours(), parsedDate.getMinutes(), 0, 0);
      onChange(toIsoDate(merged, 'datetime'));
      setPickerMode('time');
      return;
    }

    if (mode === 'datetime' && Platform.OS === 'android' && pickerMode === 'time') {
      const merged = new Date(parsedDate);
      merged.setHours(selected.getHours(), selected.getMinutes(), 0, 0);
      onChange(toIsoDate(merged, 'datetime'));
      setShowPicker(false);
      setPickerMode('date');
      return;
    }

    if (Platform.OS === 'android') {
      setShowPicker(false);
    }
    onChange(toIsoDate(selected, mode));
  };

  const displayText = value
    ? mode === 'datetime'
      ? formatDateTime(value)
      : formatDate(value)
    : placeholder;

  return (
    <View className="mb-4">
      <Text className="mb-1.5 text-[13px] font-semibold text-navy">
        {label}
        {required ? <Text className="text-rose-500"> *</Text> : null}
      </Text>

      <Pressable
        onPress={() => {
          setPickerMode('date');
          setShowPicker((prev) => !prev);
        }}
        className={`h-[52px] flex-row items-center justify-between rounded-2xl border px-4 bg-white ${
          error ? 'border-rose-400' : 'border-slate-200'
        }`}
      >
        <View className="flex-row items-center flex-1">
          <Ionicons
            name="calendar-outline"
            size={18}
            color={error ? colors.danger : colors.primary}
          />
          <Text
            className={`ml-2.5 text-[15px] ${value ? 'text-navy font-medium' : 'text-muted'}`}
          >
            {displayText}
          </Text>
        </View>
        <Ionicons name="chevron-down" size={18} color={colors.textMuted} />
      </Pressable>

      {showPicker && (
        <View className="mt-2 rounded-2xl bg-surface p-2">
          <DateTimePicker
            value={parsedDate}
            mode={Platform.OS === 'ios' ? mode : pickerMode}
            display={Platform.OS === 'ios' ? 'spinner' : 'default'}
            onChange={handleChange}
          />
          {Platform.OS === 'ios' && (
            <Pressable
              onPress={() => setShowPicker(false)}
              className="mt-1 self-end rounded-full bg-brand px-4 py-1.5"
            >
              <Text className="text-xs font-bold text-white">Xong</Text>
            </Pressable>
          )}
        </View>
      )}

      {error ? (
        <View className="mt-1.5 flex-row items-center">
          <Ionicons name="alert-circle" size={14} color={colors.danger} />
          <Text className="ml-1 text-xs font-medium text-rose-600">{error}</Text>
        </View>
      ) : null}
    </View>
  );
}

interface ImagePickerFieldProps {
  label?: string;
  multiple?: boolean;
  files: PickedFile[];
  onChangeFiles: (files: PickedFile[]) => void;
  existingUrls?: string[];
  onRemoveExistingUrl?: (url: string, index: number) => void;
  hint?: string;
}

export function ImagePickerField({
  label = 'Hình ảnh',
  multiple = true,
  files,
  onChangeFiles,
  existingUrls = [],
  onRemoveExistingUrl,
  hint = 'Chạm để chọn ảnh từ thư viện',
}: ImagePickerFieldProps) {
  const handlePick = async () => {
    const permission = await ImagePicker.requestMediaLibraryPermissionsAsync();
    if (!permission.granted) return;

    const result = await ImagePicker.launchImageLibraryAsync({
      mediaTypes: ['images'],
      allowsMultipleSelection: multiple,
      quality: 0.85,
    });

    if (result.canceled || !result.assets.length) return;

    const mapped: PickedFile[] = result.assets.map((asset, index) => ({
      uri: asset.uri,
      name: asset.fileName || `image-${Date.now()}-${index}.jpg`,
      type: asset.mimeType || 'image/jpeg',
      file: (asset as unknown as { file?: File }).file,
    }));

    if (multiple) {
      onChangeFiles([...files, ...mapped]);
    } else {
      onChangeFiles([mapped[0]]);
    }
  };

  return (
    <View className="mb-4">
      {label ? (
        <Text className="mb-2 text-[13px] font-semibold text-navy">{label}</Text>
      ) : null}

      <Pressable
        onPress={handlePick}
        className="items-center justify-center rounded-[18px] border border-dashed border-brand/50 bg-pastel-blue/60 px-4 py-5 active:opacity-85"
      >
        <View className="h-11 w-11 items-center justify-center rounded-full bg-white mb-2">
          <Ionicons name="images-outline" size={22} color={colors.primary} />
        </View>
        <Text className="text-sm font-semibold text-navy">{hint}</Text>
        <Text className="mt-0.5 text-xs text-slate-sub">
          {multiple ? 'Có thể chọn nhiều ảnh' : 'Chọn 1 ảnh'}
        </Text>
      </Pressable>

      {(existingUrls.length > 0 || files.length > 0) && (
        <View className="mt-3 flex-row flex-wrap gap-2.5">
          {existingUrls.map((url, idx) => (
            <View key={`existing-${idx}`} className="relative h-20 w-20 rounded-2xl overflow-hidden bg-surface-muted">
              <Image source={{ uri: resolveImageUrl(url) }} className="h-full w-full" resizeMode="cover" />
              {onRemoveExistingUrl && (
                <Pressable
                  onPress={() => onRemoveExistingUrl(url, idx)}
                  className="absolute right-1 top-1 h-6 w-6 items-center justify-center rounded-full bg-white/95"
                >
                  <Ionicons name="close" size={14} color={colors.heart} />
                </Pressable>
              )}
            </View>
          ))}

          {files.map((file, idx) => (
            <View key={`picked-${idx}`} className="relative h-20 w-20 rounded-2xl overflow-hidden bg-surface-muted">
              <Image source={{ uri: file.uri }} className="h-full w-full" resizeMode="cover" />
              <Pressable
                onPress={() => onChangeFiles(files.filter((_, i) => i !== idx))}
                className="absolute right-1 top-1 h-6 w-6 items-center justify-center rounded-full bg-white/95"
              >
                <Ionicons name="close" size={14} color={colors.heart} />
              </Pressable>
            </View>
          ))}
        </View>
      )}
    </View>
  );
}
