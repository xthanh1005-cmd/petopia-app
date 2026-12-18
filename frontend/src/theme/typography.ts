import { TextStyle } from 'react-native';
import { colors } from './colors';

export const typography: Record<
  'hero' | 'h1' | 'h2' | 'h3' | 'body' | 'bodySmall' | 'caption' | 'label' | 'button',
  TextStyle
> = {
  hero: {
    fontSize: 30,
    lineHeight: 38,
    fontWeight: '800',
    color: colors.textPrimary,
    letterSpacing: -0.4,
  },
  h1: {
    fontSize: 24,
    lineHeight: 32,
    fontWeight: '800',
    color: colors.textPrimary,
    letterSpacing: -0.3,
  },
  h2: {
    fontSize: 19,
    lineHeight: 26,
    fontWeight: '700',
    color: colors.textPrimary,
  },
  h3: {
    fontSize: 16,
    lineHeight: 22,
    fontWeight: '700',
    color: colors.textPrimary,
  },
  body: {
    fontSize: 15,
    lineHeight: 22,
    fontWeight: '400',
    color: colors.textPrimary,
  },
  bodySmall: {
    fontSize: 13,
    lineHeight: 19,
    fontWeight: '400',
    color: colors.textSecondary,
  },
  caption: {
    fontSize: 12,
    lineHeight: 16,
    fontWeight: '500',
    color: colors.textSecondary,
  },
  label: {
    fontSize: 13,
    lineHeight: 18,
    fontWeight: '600',
    color: colors.textPrimary,
  },
  button: {
    fontSize: 16,
    lineHeight: 22,
    fontWeight: '700',
    color: colors.white,
  },
};
