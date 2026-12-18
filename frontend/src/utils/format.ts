import { Alert, Platform } from 'react-native';
import { API_BASE_URL } from '@/services/axios';
import { colors } from '@/theme/colors';
import { ReportTargetType } from '@/types/models';

export function confirmAction(
  title: string,
  message: string,
  onConfirm: () => void | Promise<void>,
  confirmLabel = 'Xác nhận',
  destructive = true
): void {
  if (Platform.OS === 'web') {
    const ok = typeof window !== 'undefined' ? window.confirm(`${title}\n\n${message}`) : true;
    if (ok) {
      void onConfirm();
    }
    return;
  }

  Alert.alert(title, message, [
    { text: 'Hủy', style: 'cancel' },
    {
      text: confirmLabel,
      style: destructive ? 'destructive' : 'default',
      onPress: () => {
        void onConfirm();
      },
    },
  ]);
}

export const SPECIES_OPTIONS = ['Chó', 'Mèo', 'Chim', 'Thỏ', 'Hamster', 'Cá', 'Sóc', 'Khác'] as const;

export const PET_GENDER_OPTIONS = [
  { value: 'male', label: 'Đực' },
  { value: 'female', label: 'Cái' },
  { value: 'unknown', label: 'Chưa rõ' },
] as const;

export const USER_GENDER_OPTIONS = [
  { value: 'male', label: 'Nam' },
  { value: 'female', label: 'Nữ' },
  { value: 'other', label: 'Khác' },
] as const;

export const RECORD_TYPES = [
  { value: 'vaccination', label: 'Tiêm phòng' },
  { value: 'deworming', label: 'Tẩy giun' },
  { value: 'checkup', label: 'Khám tổng quát' },
  { value: 'treatment', label: 'Điều trị' },
  { value: 'surgery', label: 'Phẫu thuật' },
  { value: 'other', label: 'Khác' },
] as const;

export const REMINDER_TYPES = [
  { value: 'vaccine', label: 'Tiêm phòng' },
  { value: 'deworming', label: 'Tẩy giun' },
  { value: 'medication', label: 'Uống / nhỏ thuốc' },
  { value: 'grooming', label: 'Tắm & spa' },
  { value: 'checkup', label: 'Tái khám' },
  { value: 'care', label: 'Chăm sóc' },
] as const;

export const REPEAT_TYPES = [
  { value: 'none', label: 'Không lặp' },
  { value: 'daily', label: 'Hàng ngày' },
  { value: 'weekly', label: 'Hàng tuần' },
  { value: 'monthly', label: 'Hàng tháng' },
  { value: 'yearly', label: 'Hàng năm' },
] as const;

export const REPORT_TARGET_TYPES: { value: ReportTargetType; label: string }[] = [
  { value: 'post', label: 'Bài viết' },
  { value: 'comment', label: 'Bình luận' },
  { value: 'adoption_post', label: 'Tin nhận nuôi' },
  { value: 'lost_pet_report', label: 'Tin thất lạc' },
  { value: 'pet_store', label: 'Cửa hàng' },
  { value: 'user', label: 'Người dùng' },
];

export const REPORT_REASONS = [
  'Nội dung spam hoặc quảng cáo sai sự thật',
  'Ngôn từ xúc phạm, quấy rối',
  'Thông tin giả mạo hoặc lừa đảo',
  'Hình ảnh phản cảm hoặc bạo lực động vật',
  'Vi phạm quy định cộng đồng khác',
] as const;

function parseDateValue(value?: string | null): Date | null {
  if (!value) return null;
  const normalized = value.includes('T') ? value : value.replace(' ', 'T');
  const d = new Date(normalized);
  return Number.isNaN(d.getTime()) ? null : d;
}

export function formatDate(value?: string | null): string {
  const d = parseDateValue(value);
  if (!d) return '';
  const dd = String(d.getDate()).padStart(2, '0');
  const mm = String(d.getMonth() + 1).padStart(2, '0');
  const yyyy = d.getFullYear();
  return `${dd}/${mm}/${yyyy}`;
}

export function formatDateTime(value?: string | null): string {
  const d = parseDateValue(value);
  if (!d) return '';
  const hh = String(d.getHours()).padStart(2, '0');
  const min = String(d.getMinutes()).padStart(2, '0');
  return `${hh}:${min} • ${formatDate(value)}`;
}

export function formatRelativeTime(value?: string | null): string {
  const d = parseDateValue(value);
  if (!d) return '';
  const diffMs = Date.now() - d.getTime();
  const diffMin = Math.floor(diffMs / 60000);
  if (diffMin < 1) return 'Vừa xong';
  if (diffMin < 60) return `${diffMin} phút trước`;
  const diffHour = Math.floor(diffMin / 60);
  if (diffHour < 24) return `${diffHour} giờ trước`;
  const diffDay = Math.floor(diffHour / 24);
  if (diffDay < 7) return `${diffDay} ngày trước`;
  return formatDate(value);
}

export function formatCurrency(value?: number | string | null): string {
  if (value === null || value === undefined || value === '') return '0 đ';
  const num = Number(value);
  if (Number.isNaN(num)) return String(value);
  return `${Math.round(num).toLocaleString('vi-VN')} đ`;
}

export function formatPetAge(dateOfBirth?: string | null): string {
  const dob = parseDateValue(dateOfBirth);
  if (!dob) return 'Chưa rõ';
  const now = new Date();
  let months = (now.getFullYear() - dob.getFullYear()) * 12 + (now.getMonth() - dob.getMonth());
  if (months < 0) months = 0;
  if (months < 1) return 'Dưới 1 tháng';
  if (months < 12) return `${months} tháng`;
  const years = Math.floor(months / 12);
  const rem = months % 12;
  return rem > 0 ? `${years} tuổi ${rem} tháng` : `${years} tuổi`;
}

export function getGenderLabel(gender?: string | null): string {
  switch (gender) {
    case 'male':
      return 'Đực';
    case 'female':
      return 'Cái';
    case 'other':
      return 'Khác';
    default:
      return 'Chưa rõ';
  }
}

export function getUserGenderLabel(gender?: string | null): string {
  switch (gender) {
    case 'male':
      return 'Nam';
    case 'female':
      return 'Nữ';
    default:
      return 'Khác';
  }
}

export function getRecordTypeLabel(type?: string | null): string {
  const found = RECORD_TYPES.find((r) => r.value === type);
  return found ? found.label : type || 'Khác';
}

export function getReminderTypeLabel(type?: string | null): string {
  const found = REMINDER_TYPES.find((r) => r.value === type);
  return found ? found.label : type || 'Chăm sóc';
}

export function getRepeatTypeLabel(type?: string | null): string {
  const found = REPEAT_TYPES.find((r) => r.value === type);
  return found ? found.label : 'Không lặp';
}

export function getTargetTypeLabel(type?: string | null): string {
  const found = REPORT_TARGET_TYPES.find((r) => r.value === type);
  return found ? found.label : type || 'Khác';
}

export function getStatusMeta(status?: string | null): {
  label: string;
  bg: string;
  text: string;
} {
  switch (status) {
    case 'available':
      return { label: 'Sẵn sàng', bg: colors.greenLight, text: colors.success };
    case 'pending':
      return { label: 'Đang chờ', bg: colors.yellowLight, text: colors.warning };
    case 'approved':
      return { label: 'Đã duyệt', bg: colors.greenLight, text: colors.success };
    case 'reviewed':
      return { label: 'Đã xem xét', bg: colors.blueLight, text: colors.primaryDark };
    case 'adopted':
      return { label: 'Đã nhận nuôi', bg: colors.blueLight, text: colors.primaryDark };
    case 'completed':
    case 'found':
    case 'resolved':
    case 'active':
      return {
        label:
          status === 'found'
            ? 'Đã tìm thấy'
            : status === 'completed'
              ? 'Hoàn tất'
              : status === 'resolved'
                ? 'Đã xử lý'
                : 'Đang hoạt động',
        bg: colors.greenLight,
        text: colors.success,
      };
    case 'lost':
    case 'rejected':
    case 'missed':
      return {
        label:
          status === 'lost' ? 'Thất lạc' : status === 'rejected' ? 'Từ chối' : 'Bỏ lỡ',
        bg: colors.pinkLight,
        text: colors.danger,
      };
    case 'closed':
    case 'cancelled':
    case 'inactive':
    case 'dismissed':
    case 'deceased':
      return {
        label:
          status === 'closed'
            ? 'Đã đóng'
            : status === 'cancelled'
              ? 'Đã hủy'
              : status === 'inactive'
                ? 'Tạm ngưng'
                : status === 'dismissed'
                  ? 'Bỏ qua'
                  : 'Đã mất',
        bg: colors.surfaceMuted,
        text: colors.textSecondary,
      };
    default:
      return { label: status || 'Khác', bg: colors.surfaceMuted, text: colors.textSecondary };
  }
}

export function resolveImageUrl(url?: string | null): string | undefined {
  if (!url) return undefined;
  const trimmed = url.trim();
  if (!trimmed) return undefined;

  const origin = API_BASE_URL.replace(/\/api\/?$/, '');
  const localUploadMatch = trimmed.match(
    /^https?:\/\/(?:localhost|127\.0\.0\.1|10\.0\.2\.2|0\.0\.0\.0|10\.\d{1,3}\.\d{1,3}\.\d{1,3}|192\.168\.\d{1,3}\.\d{1,3}|172\.(?:1[6-9]|2\d|3[01])\.\d{1,3}\.\d{1,3})(?::\d+)?(?:\/[^?#]*)?(\/uploads\/.+)$/i
  );
  if (localUploadMatch) {
    return `${origin}${localUploadMatch[1]}`;
  }

  if (
    trimmed.startsWith('http://') ||
    trimmed.startsWith('https://') ||
    trimmed.startsWith('file://') ||
    trimmed.startsWith('data:') ||
    trimmed.startsWith('blob:')
  ) {
    return trimmed;
  }
  return `${origin}/${trimmed.replace(/^\/+/, '')}`;
}
