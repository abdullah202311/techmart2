declare global {
  interface Window {
    __TECHMART_CONFIG__?: {
      basename?: string;
      backendBase?: string;
    };
  }
}

const normalizeBase = (value?: string) => {
  if (!value || value === '/') {
    return '';
  }

  return value.replace(/\/+$/, '');
};

export const getRouterBasename = () => {
  const runtimeBase = normalizeBase(window.__TECHMART_CONFIG__?.basename);
  const envBase = normalizeBase(import.meta.env.BASE_URL);

  return runtimeBase || envBase || undefined;
};

export const getBackendBase = () => {
  const runtimeBase = normalizeBase(window.__TECHMART_CONFIG__?.backendBase);
  const envBase = normalizeBase(import.meta.env.VITE_BACKEND_BASE_URL);

  return runtimeBase || envBase;
};

export const getPublicAssetUrl = (path: string) => {
  const cleanPath = path.replace(/^\/+/, '');
  const base = getRouterBasename();

  return `${base || ''}/${cleanPath}`;
};

export const getSiteBaseUrl = () => {
  const base = getRouterBasename() || '';
  return `${window.location.origin}${base}`;
};
