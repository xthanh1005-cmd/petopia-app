import React from 'react';
import { Platform, Text, TextProps } from 'react-native';

/**
 * Fix Android OEM custom-font text truncation (e.g. Xiaomi/Oppo/Vivo/Samsung fonts
 * rendering wider than the system metric used by React Native's Yoga text layout,
 * cutting off bold Vietnamese strings like "Đăng ký" or "Xem chi tiết").
 *
 * Prepending `fontFamily: 'Roboto'` forces Android's native Roboto font metrics while
 * still allowing explicit styles (like Ionicons' icon fontFamily) to override it.
 */
if (Platform.OS === 'android') {
  try {
    // Ensure css-interop finishes registering default components before wrapping Text
    require('react-native-css-interop/dist/runtime/components');
    const runtimeApi = require('react-native-css-interop/dist/runtime/api') as {
      interopComponents?: Map<unknown, React.ComponentType<Record<string, unknown>>>;
    };

    const interopComponents = runtimeApi?.interopComponents;
    const InteropText = interopComponents?.get(Text);

    if (interopComponents && InteropText) {
      const WrappedText = React.forwardRef<Text, TextProps & { className?: string }>(
        function AndroidSafeText({ style, maxFontSizeMultiplier, className, ...props }, ref) {
          const usesCustomFontClass =
            typeof className === 'string' && /\bfont-(mono|serif)\b/.test(className);
          const nextStyle = usesCustomFontClass ? style : [{ fontFamily: 'Roboto' }, style];

          return React.createElement(InteropText, {
            ...props,
            ref,
            className,
            maxFontSizeMultiplier: maxFontSizeMultiplier ?? 1.2,
            style: nextStyle,
          });
        }
      );

      WrappedText.displayName = 'AndroidSafeText';
      interopComponents.set(Text, WrappedText as unknown as React.ComponentType<Record<string, unknown>>);
    }
  } catch {
    // Ignore if css-interop internals differ
  }
}
