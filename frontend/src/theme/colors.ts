export const colors = {
  background: '#FFFFFF',
  surface: '#F8FAFC',
  surfaceMuted: '#F1F5F9',

  primary: '#2B8CFF',
  primaryDark: '#1A73E8',
  primaryLight: '#E8F3FF',

  coverBg: '#4DA3FF',
  coverCircle: '#77B9FF',

  yellowWarm: '#FFB84D',
  warmYellow: '#FFB84D',
  yellowLight: '#FFF4D6',
  greenLight: '#E4F7EC',
  blueLight: '#E6F4FF',
  pinkLight: '#FFE9EE',
  heart: '#FF5C7A',

  textPrimary: '#14233C',
  textSecondary: '#64748B',
  textMuted: '#94A3B8',

  border: '#E2E8F0',
  white: '#FFFFFF',

  success: '#16A34A',
  successBg: '#E4F7EC',
  warning: '#D97706',
  warningBg: '#FFF4D6',
  danger: '#EF4444',
  dangerBg: '#FEE2E2',
  info: '#2B8CFF',
  infoBg: '#E6F4FF',
} as const;

export const cardPastels = [colors.yellowLight, colors.greenLight, colors.blueLight, colors.pinkLight] as const;

export type ColorToken = keyof typeof colors;
