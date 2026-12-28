declare const wp: Record<string, any>;

interface Window {
  wp: Record<string, any>;
  rtmform: typeof import('../rtmform').rtmform;
  RTMFORM_DASHBOARD?: {
    restUrl?: string;
    nonce?: string;
    adminUrl?: string;
    pluginUrl?: string;
    version?: string;
    isPro?: boolean;
    recaptcha?: {
      version: 'v2' | 'v3';
    };
    [key: string]: unknown;
  };
  RTMFORM_QUICKSTART?: import('./quickstart').QuickStartConfig;
  RTMFormQuickStart?: import('./quickstart').QuickStartApi;
  MY_PLUGIN?: {
    lockedMenus?: string[];
    [key: string]: unknown;
  };
}

declare namespace JSX {
  interface Element {}
  interface IntrinsicAttributes {
    key?: string | number;
  }
  interface IntrinsicElements {
    [elemName: string]: any;
  }
}

declare module React {
  interface HTMLAttributes<T> {
    T?: any;
  }
}

declare module '*.scss';
declare module '*.css';
