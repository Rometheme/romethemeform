import { useState, useCallback } from '../wp';

export type ToastTone = 'success' | 'error' | 'warning';

export interface ToastMessage {
  id: number;
  tone: ToastTone;
  text: string;
}

export function useToast() {
  const [toast, setToast] = useState(null);

  const show = useCallback((tone: ToastTone, text: string) => setToast({ id: Date.now(), tone, text }), []);
  const dismiss = useCallback(() => setToast(null), []);

  return { toast: toast as ToastMessage | null, show, dismiss };
}
