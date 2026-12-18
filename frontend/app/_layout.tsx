// @ts-expect-error CSS import handled by NativeWind Metro bundler
import '../global.css';
import '@/utils/androidTextFix';
import { Stack, usePathname } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import React, { useEffect } from 'react';
import { Image, Platform } from 'react-native';
import { SafeAreaProvider } from 'react-native-safe-area-context';
import { ToastProvider } from '@/components/feedback/Toast';
import { AuthProvider } from '@/providers/AuthProvider';

const appFavicon = require('../assets/favicon.png');

function getPageTitle(pathname: string): string {
  const path = pathname.replace(/\/+$/, '') || '/';

  if (path === '/') return 'Chào mừng';
  if (path === '/login') return 'Đăng nhập';
  if (path === '/register') return 'Đăng ký';
  if (path === '/explore') return 'Khám phá';
  if (path === '/community') return 'Cộng đồng';
  if (path === '/community/create') return 'Tạo bài viết';
  if (path.startsWith('/community/edit/')) return 'Chỉnh sửa bài viết';
  if (path.startsWith('/community/')) return 'Chi tiết bài viết';
  if (path === '/lost-pets') return 'Thú cưng thất lạc';
  if (path === '/lost-pets/create') return 'Báo thú cưng thất lạc';
  if (path.startsWith('/lost-pets/edit/')) return 'Chỉnh sửa tin thất lạc';
  if (path.startsWith('/lost-pets/')) return 'Chi tiết thất lạc';
  if (path === '/adoptions') return 'Nhận nuôi thú cưng';
  if (path === '/adoptions/create') return 'Đăng tin nhận nuôi';
  if (path.startsWith('/adoptions/edit/')) return 'Chỉnh sửa tin nhận nuôi';
  if (/^\/adoptions\/[^/]+\/request$/.test(path)) return 'Gửi yêu cầu nhận nuôi';
  if (/^\/adoptions\/[^/]+\/requests$/.test(path)) return 'Danh sách ứng tuyển';
  if (path.startsWith('/adoptions/')) return 'Chi tiết nhận nuôi';
  if (path === '/stores') return 'Cửa hàng';
  if (path === '/stores/create') return 'Đăng ký cửa hàng';
  if (path.startsWith('/stores/edit/')) return 'Chỉnh sửa cửa hàng';
  if (/^\/stores\/[^/]+\/services\/create$/.test(path)) return 'Thêm dịch vụ';
  if (/^\/stores\/[^/]+\/services\/edit\//.test(path)) return 'Chỉnh sửa dịch vụ';
  if (/^\/stores\/[^/]+\/services$/.test(path)) return 'Dịch vụ cửa hàng';
  if (path.startsWith('/stores/')) return 'Chi tiết cửa hàng';
  if (path === '/pets') return 'Thú cưng của tôi';
  if (path === '/pets/explore') return 'Cộng đồng thú cưng';
  if (path === '/pets/create') return 'Thêm thú cưng';
  if (path.startsWith('/pets/edit/')) return 'Chỉnh sửa thú cưng';
  if (path.startsWith('/pets/')) return 'Chi tiết thú cưng';
  if (path === '/profile') return 'Hồ sơ';
  if (path === '/profile/edit') return 'Chỉnh sửa hồ sơ';
  if (path.startsWith('/profile/')) return 'Hồ sơ thành viên';
  if (path === '/my-adoptions') return 'Yêu cầu nhận nuôi của tôi';
  if (path === '/health/reminders') return 'Nhắc lịch chăm sóc';
  if (path === '/health/reminders/create') return 'Tạo lịch nhắc';
  if (path.startsWith('/health/reminders/edit/')) return 'Chỉnh sửa lịch nhắc';
  if (/^\/health\/pets\/[^/]+\/records\/create$/.test(path)) return 'Thêm hồ sơ sức khỏe';
  if (/^\/health\/pets\/[^/]+\/records\/edit\//.test(path)) return 'Chỉnh sửa hồ sơ sức khỏe';
  if (/^\/health\/pets\/[^/]+\/records\/[^/]+$/.test(path)) return 'Chi tiết hồ sơ y tế';
  if (/^\/health\/pets\/[^/]+\/records$/.test(path)) return 'Hồ sơ sức khỏe';
  if (path === '/reports') return 'Báo cáo vi phạm';
  if (path === '/reports/create') return 'Gửi báo cáo vi phạm';
  if (path === '/notifications') return 'Thông báo';
  if (path === '/chat') return 'Tin nhắn';
  if (path.startsWith('/chat/')) return 'Trò chuyện';
  if (path === '/settings') return 'Cài đặt';
  return 'Cộng đồng thú cưng';
}

function resolveWebFaviconUri(): string {
  if (typeof appFavicon === 'string') return appFavicon;
  if (appFavicon && typeof appFavicon === 'object') {
    if ('uri' in appFavicon && typeof appFavicon.uri === 'string') {
      return appFavicon.uri;
    }
    if ('default' in appFavicon && typeof appFavicon.default === 'string') {
      return appFavicon.default;
    }
  }
  const resolved = Image.resolveAssetSource?.(appFavicon);
  return resolved?.uri || '/favicon.ico';
}

let cachedCircularFavicon: string | null = null;

function applyFaviconHref(href: string) {
  document.querySelectorAll('link[rel*="icon"]').forEach((el) => el.remove());
  (['icon', 'shortcut icon'] as const).forEach((rel) => {
    const link = document.createElement('link');
    link.rel = rel;
    link.type = 'image/png';
    link.href = href;
    document.head.appendChild(link);
  });
}

export default function RootLayout() {
  const pathname = usePathname();

  useEffect(() => {
    if (Platform.OS !== 'web' || typeof document === 'undefined') return;
    const pageTitle = getPageTitle(pathname);
    const fullTitle = `Petopia - ${pageTitle}`;
    document.title = fullTitle;
    const rafId =
      typeof window !== 'undefined' && typeof window.requestAnimationFrame === 'function'
        ? window.requestAnimationFrame(() => {
            document.title = fullTitle;
          })
        : null;

    const faviconUri = resolveWebFaviconUri();
    if (cachedCircularFavicon) {
      applyFaviconHref(cachedCircularFavicon);
    } else {
      applyFaviconHref(faviconUri);

      if (typeof window !== 'undefined' && typeof window.Image !== 'undefined') {
        const img = new window.Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => {
          try {
            const size = 64;
            const canvas = document.createElement('canvas');
            canvas.width = size;
            canvas.height = size;
            const ctx = canvas.getContext('2d');
            if (!ctx) return;
            ctx.beginPath();
            ctx.arc(size / 2, size / 2, size / 2, 0, Math.PI * 2);
            ctx.closePath();
            ctx.clip();
            ctx.drawImage(img, 0, 0, size, size);
            cachedCircularFavicon = canvas.toDataURL('image/png');
            applyFaviconHref(cachedCircularFavicon);
          } catch {
            // Keep original faviconUri on canvas error
          }
        };
        img.src = faviconUri;
      }
    }

    return () => {
      if (rafId !== null && typeof window !== 'undefined' && typeof window.cancelAnimationFrame === 'function') {
        window.cancelAnimationFrame(rafId);
      }
    };
  }, [pathname]);

  return (
    <SafeAreaProvider>
      <ToastProvider>
        <AuthProvider>
          <StatusBar style="dark" />
          <Stack screenOptions={{ headerShown: false, contentStyle: { backgroundColor: '#FFFFFF' } }} />
        </AuthProvider>
      </ToastProvider>
    </SafeAreaProvider>
  );
}
