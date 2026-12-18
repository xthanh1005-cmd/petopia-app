import { useCallback, useEffect, useRef, useState } from 'react';
import { PaginatedResponse, PaginationMeta } from '@/types/api';
import { extractApiError } from '@/utils/validation';

interface UsePaginationOptions {
  enabled?: boolean;
  perPage?: number;
}

export function usePagination<T>(
  fetcher: (page: number, perPage: number) => Promise<PaginatedResponse<T>>,
  deps: unknown[] = [],
  options: UsePaginationOptions = {}
) {
  const { enabled = true, perPage = 15 } = options;
  const [items, setItems] = useState<T[]>([]);
  const [meta, setMeta] = useState<PaginationMeta | null>(null);
  const [loading, setLoading] = useState<boolean>(enabled);
  const [refreshing, setRefreshing] = useState(false);
  const [loadingMore, setLoadingMore] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const requestIdRef = useRef(0);
  const fetcherRef = useRef(fetcher);
  fetcherRef.current = fetcher;

  const loadPage = useCallback(
    async (page: number, mode: 'initial' | 'refresh' | 'more') => {
      if (!enabled) return;
      const reqId = ++requestIdRef.current;

      if (mode === 'initial') setLoading(true);
      if (mode === 'refresh') setRefreshing(true);
      if (mode === 'more') setLoadingMore(true);
      if (mode !== 'more') setError(null);

      try {
        const res = await fetcherRef.current(page, perPage);
        if (reqId !== requestIdRef.current) return;
        setMeta(res.meta);
        setItems((prev) => (page === 1 ? res.data : [...prev, ...res.data]));
      } catch (err) {
        if (reqId !== requestIdRef.current) return;
        const apiErr = extractApiError(err);
        setError(apiErr.message);
      } finally {
        if (reqId === requestIdRef.current) {
          setLoading(false);
          setRefreshing(false);
          setLoadingMore(false);
        }
      }
    },
    [enabled, perPage]
  );

  useEffect(() => {
    if (!enabled) {
      setLoading(false);
      return;
    }
    void loadPage(1, 'initial');
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [enabled, loadPage, ...deps]);

  const hasMore = meta ? meta.current_page < meta.last_page : false;

  const refresh = useCallback(async () => {
    await loadPage(1, 'refresh');
  }, [loadPage]);

  const reload = useCallback(async () => {
    await loadPage(1, 'initial');
  }, [loadPage]);

  const loadMore = useCallback(async () => {
    if (!enabled || loading || refreshing || loadingMore || !hasMore || !meta) {
      return;
    }
    await loadPage(meta.current_page + 1, 'more');
  }, [enabled, hasMore, loadPage, loading, loadingMore, meta, refreshing]);

  return {
    items,
    setItems,
    meta,
    loading,
    refreshing,
    loadingMore,
    error,
    hasMore,
    refresh,
    reload,
    loadMore,
  };
}
