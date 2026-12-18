import { Ionicons } from '@expo/vector-icons';
import React, { useState } from 'react';
import { Pressable, Text, View } from 'react-native';
import { StatusBadge } from '@/components/lostPets/StatusBadge';
import { Button } from '@/components/ui/Button';
import { Chip } from '@/components/ui/Chip';
import { TextInput } from '@/components/ui/TextInput';
import { StoreServicePayload } from '@/services/store.service';
import { colors } from '@/theme/colors';
import { PetStoreService, ServiceStatus } from '@/types/models';
import { formatCurrency } from '@/utils/format';
import { getFieldError, validateRequired } from '@/utils/validation';

interface ServiceRowProps {
  service: PetStoreService;
  isOwner?: boolean;
  onEdit?: () => void;
  onDelete?: () => void;
}

export function ServiceRow({
  service,
  isOwner = false,
  onEdit,
  onDelete,
}: ServiceRowProps) {
  const fromVal = Number(service.price_from ?? 0);
  const toVal = Number(service.price_to ?? 0);
  const priceText =
    toVal > fromVal
      ? fromVal > 0
        ? `${formatCurrency(fromVal)} - ${formatCurrency(toVal)}`
        : `Đến ${formatCurrency(toVal)}`
      : fromVal > 0
        ? formatCurrency(fromVal)
        : 'Liên hệ';

  return (
    <View className="mb-3 rounded-2xl bg-surface p-3.5 border border-slate-100">
      <View className="flex-row items-start justify-between gap-2">
        <View className="flex-1">
          <Text className="text-[15px] font-bold text-navy">{service.service_name}</Text>
          {service.description ? (
            <Text className="mt-1 text-xs leading-5 text-slate-sub">{service.description}</Text>
          ) : null}
        </View>
        <View className="items-end">
          <Text className="text-sm font-bold text-brand">{priceText}</Text>
          {isOwner && (
            <View className="mt-1.5">
              <StatusBadge status={service.status} />
            </View>
          )}
        </View>
      </View>

      {isOwner && (onEdit || onDelete) && (
        <View className="mt-3 flex-row items-center justify-end gap-2 pt-2.5 border-t border-slate-200/70">
          {onEdit && (
            <Pressable
              onPress={onEdit}
              className="flex-row items-center rounded-full bg-white px-3 py-1.5 border border-slate-200"
            >
              <Ionicons name="create-outline" size={14} color={colors.textPrimary} />
              <Text className="ml-1 text-xs font-semibold text-navy">Sửa</Text>
            </Pressable>
          )}
          {onDelete && (
            <Pressable
              onPress={onDelete}
              className="flex-row items-center rounded-full bg-pastel-pink px-3 py-1.5"
            >
              <Ionicons name="trash-outline" size={14} color={colors.danger} />
              <Text className="ml-1 text-xs font-semibold text-rose-600">Xóa</Text>
            </Pressable>
          )}
        </View>
      )}
    </View>
  );
}

interface ServiceFormProps {
  initialValues?: PetStoreService | null;
  onSubmit: (payload: StoreServicePayload) => Promise<void>;
  onCancel?: () => void;
  submitLabel?: string;
  apiErrors?: Record<string, string[]>;
}

const SERVICE_STATUS_OPTIONS: { value: ServiceStatus; label: string }[] = [
  { value: 'active', label: 'Đang phục vụ' },
  { value: 'inactive', label: 'Tạm ngưng' },
];

export function ServiceForm({
  initialValues,
  onSubmit,
  onCancel,
  submitLabel = 'Lưu dịch vụ',
  apiErrors,
}: ServiceFormProps) {
  const [serviceName, setServiceName] = useState(initialValues?.service_name ?? '');
  const [description, setDescription] = useState(initialValues?.description ?? '');
  const [priceFrom, setPriceFrom] = useState(
    initialValues?.price_from !== null && initialValues?.price_from !== undefined
      ? String(initialValues.price_from)
      : ''
  );
  const [priceTo, setPriceTo] = useState(
    initialValues?.price_to !== null && initialValues?.price_to !== undefined
      ? String(initialValues.price_to)
      : ''
  );
  const [status, setStatus] = useState<ServiceStatus>(initialValues?.status ?? 'active');
  const [submitting, setSubmitting] = useState(false);
  const [localErrors, setLocalErrors] = useState<Record<string, string | undefined>>({});

  const parsePrice = (raw: string): number | null => {
    const cleaned = raw.replace(/[.,\sđ₫]/gi, '').trim();
    if (!cleaned) return 0;
    if (!/^\d+$/.test(cleaned)) return null;
    const num = Number(cleaned);
    return Number.isFinite(num) && num >= 0 ? num : null;
  };

  const handleSubmit = async () => {
    const parsedFrom = parsePrice(priceFrom);
    const parsedTo = priceTo.trim() ? parsePrice(priceTo) : parsedFrom;

    const errors: Record<string, string | undefined> = {
      service_name: validateRequired(serviceName, 'tên dịch vụ'),
      price_from: parsedFrom === null ? 'Giá từ phải là số không âm hợp lệ.' : undefined,
      price_to:
        parsedTo === null
          ? 'Giá đến phải là số không âm hợp lệ.'
          : parsedFrom !== null && parsedTo < parsedFrom
            ? 'Giá đến phải lớn hơn hoặc bằng giá từ.'
            : undefined,
    };
    setLocalErrors(errors);
    if (Object.values(errors).some(Boolean) || parsedFrom === null || parsedTo === null) return;

    setSubmitting(true);
    try {
      await onSubmit({
        service_name: serviceName.trim(),
        description: description.trim() || undefined,
        price_from: parsedFrom,
        price_to: parsedTo,
        status,
      });
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <View className="pb-6">
      <TextInput
        label="Tên dịch vụ"
        required
        value={serviceName}
        onChangeText={setServiceName}
        placeholder="VD: Tắm gội & cắt tỉa lông trọn gói"
        error={getFieldError(apiErrors, 'service_name', localErrors.service_name)}
      />

      <TextInput
        label="Mô tả dịch vụ"
        value={description}
        onChangeText={setDescription}
        multiline
        placeholder="Quy trình chăm sóc, lưu ý cân nặng thú cưng..."
        error={getFieldError(apiErrors, 'description')}
      />

      <View className="flex-row gap-3">
        <View className="flex-1">
          <TextInput
            label="Giá từ (VNĐ)"
            value={priceFrom}
            onChangeText={setPriceFrom}
            keyboardType="numeric"
            placeholder="150000"
            error={getFieldError(apiErrors, 'price_from', localErrors.price_from)}
          />
        </View>
        <View className="flex-1">
          <TextInput
            label="Giá đến (VNĐ)"
            value={priceTo}
            onChangeText={setPriceTo}
            keyboardType="numeric"
            placeholder="350000"
            error={getFieldError(apiErrors, 'price_to', localErrors.price_to)}
          />
        </View>
      </View>

      <View className="mb-5">
        <Text className="mb-2 text-[13px] font-semibold text-navy">Trạng thái</Text>
        <View className="flex-row flex-wrap gap-2">
          {SERVICE_STATUS_OPTIONS.map((opt) => (
            <Chip
              key={opt.value}
              label={opt.label}
              selected={status === opt.value}
              onPress={() => setStatus(opt.value)}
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
