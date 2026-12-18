import { router } from 'expo-router';
import React, { createContext, useCallback, useEffect, useRef, useState } from 'react';
import { authService, LoginPayload, RegisterPayload } from '@/services/auth.service';
import {
  clearStoredToken,
  getStoredToken,
  setStoredToken,
  setUnauthorizedListener,
} from '@/services/axios';
import { notificationService } from '@/services/notification.service';
import { User } from '@/types/models';

interface AuthContextValue {
  user: User | null;
  token: string | null;
  isLoading: boolean;
  isAuthenticated: boolean;
  unreadNotifications: number;
  login: (payload: LoginPayload) => Promise<User>;
  register: (payload: RegisterPayload) => Promise<User>;
  logout: () => Promise<void>;
  refreshUser: () => Promise<User | null>;
  refreshUnreadCount: () => Promise<void>;
  setUser: React.Dispatch<React.SetStateAction<User | null>>;
  requireAuth: (redirectTo?: string) => boolean;
  consumePendingRedirect: () => string | null;
}

export const AuthContext = createContext<AuthContextValue | null>(null);

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [user, setUser] = useState<User | null>(null);
  const [token, setToken] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);
  const [unreadNotifications, setUnreadNotifications] = useState(0);
  const pendingRedirectRef = useRef<string | null>(null);

  const refreshUnreadCount = useCallback(async () => {
    try {
      const currentToken = await getStoredToken();
      if (!currentToken) {
        setUnreadNotifications(0);
        return;
      }
      const count = await notificationService.getUnreadCount();
      setUnreadNotifications(count);
    } catch {
      // Ignore background badge refresh errors
    }
  }, []);

  const refreshUser = useCallback(async (): Promise<User | null> => {
    try {
      const me = await authService.me();
      setUser(me);
      return me;
    } catch {
      return null;
    }
  }, []);

  useEffect(() => {
    setUnauthorizedListener(() => {
      setToken(null);
      setUser(null);
      setUnreadNotifications(0);
    });

    let mounted = true;
    (async () => {
      try {
        const savedToken = await getStoredToken();
        if (!savedToken) {
          return;
        }
        if (mounted) setToken(savedToken);
        const me = await authService.me();
        if (mounted) {
          setUser(me);
          void refreshUnreadCount();
        }
      } catch {
        await clearStoredToken();
        if (mounted) {
          setToken(null);
          setUser(null);
        }
      } finally {
        if (mounted) setIsLoading(false);
      }
    })();

    return () => {
      mounted = false;
      setUnauthorizedListener(null);
    };
  }, [refreshUnreadCount]);

  const login = useCallback(
    async (payload: LoginPayload): Promise<User> => {
      const session = await authService.login(payload);
      await setStoredToken(session.token);
      setToken(session.token);
      setUser(session.user);
      void refreshUnreadCount();
      return session.user;
    },
    [refreshUnreadCount]
  );

  const register = useCallback(
    async (payload: RegisterPayload): Promise<User> => {
      const session = await authService.register(payload);
      await setStoredToken(session.token);
      setToken(session.token);
      setUser(session.user);
      setUnreadNotifications(0);
      return session.user;
    },
    []
  );

  const logout = useCallback(async (): Promise<void> => {
    try {
      await authService.logout();
    } catch {
      // Clear local session even if server token already expired
    } finally {
      await clearStoredToken();
      setToken(null);
      setUser(null);
      setUnreadNotifications(0);
    }
  }, []);

  const requireAuth = useCallback(
    (redirectTo?: string): boolean => {
      if (user) return true;
      if (redirectTo) {
        pendingRedirectRef.current = redirectTo;
      }
      router.push('/(auth)/login');
      return false;
    },
    [user]
  );

  const consumePendingRedirect = useCallback((): string | null => {
    const target = pendingRedirectRef.current;
    pendingRedirectRef.current = null;
    return target;
  }, []);

  return (
    <AuthContext.Provider
      value={{
        user,
        token,
        isLoading,
        isAuthenticated: Boolean(user),
        unreadNotifications,
        login,
        register,
        logout,
        refreshUser,
        refreshUnreadCount,
        setUser,
        requireAuth,
        consumePendingRedirect,
      }}
    >
      {children}
    </AuthContext.Provider>
  );
}
