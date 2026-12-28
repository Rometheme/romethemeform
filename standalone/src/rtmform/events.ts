type EventCallback = (payload?: any) => void;

interface EventListenerEntry {
  callback: EventCallback;
  once: boolean;
  id: number;
}

export class EventSystem {
  private listeners: Map<string, EventListenerEntry[]> = new Map();
  private nextId = 0;

  on(eventName: string, callback: EventCallback): () => void {
    if (!this.listeners.has(eventName)) {
      this.listeners.set(eventName, []);
    }
    const id = this.nextId++;
    this.listeners.get(eventName)!.push({ callback, once: false, id });

    return () => this.off(eventName, callback);
  }

  once(eventName: string, callback: EventCallback): () => void {
    if (!this.listeners.has(eventName)) {
      this.listeners.set(eventName, []);
    }
    const id = this.nextId++;
    this.listeners.get(eventName)!.push({ callback, once: true, id });

    return () => this.off(eventName, callback);
  }

  off(eventName: string, callback: EventCallback): void {
    const listeners = this.listeners.get(eventName);
    if (!listeners) {
      return;
    }
    const index = listeners.findIndex((item) => item.callback === callback);
    if (index !== -1) {
      listeners.splice(index, 1);
    }
  }

  emit(eventName: string, payload?: any): void {
    const listeners = this.listeners.get(eventName);
    if (!listeners) {
      return;
    }
    [...listeners].forEach((listener) => {
      try {
        listener.callback(payload);
        if (listener.once) {
          this.off(eventName, listener.callback);
        }
      } catch (error) {
        console.error(`Error in event listener for "${eventName}":`, error);
      }
    });
  }
}
