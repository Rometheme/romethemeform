export type ActionCallback = (...args: any[]) => unknown;

export interface ActionHookRegistration {
  id: number;
  namespace: string;
  callback: ActionCallback;
  priority: number;
}

export interface ActionHookChange {
  type: 'added' | 'removed';
  registration: ActionHookRegistration;
}

export class ActionHooks {
  private actions: Map<string, ActionHookRegistration[]> = new Map();
  private listeners: Map<string, Set<(change: ActionHookChange) => void>> = new Map();
  private nextId = 0;

  addAction(hookName: string, namespace: string, callback: ActionCallback, priority = 10): void {
    if (!this.actions.has(hookName)) {
      this.actions.set(hookName, []);
    }

    const callbacks = this.actions.get(hookName)!;

    if (callbacks.some((item) => item.namespace === namespace && item.callback === callback)) {
      return;
    }

    const registration: ActionHookRegistration = {
      id: this.nextId++,
      namespace,
      callback,
      priority,
    };

    callbacks.push(registration);
    callbacks.sort((a, b) => a.priority - b.priority);

    this.notify(hookName, { type: 'added', registration });
  }

  removeAction(hookName: string, namespace: string): void {
    const callbacks = this.actions.get(hookName);
    if (!callbacks) {
      return;
    }

    const removed = callbacks.filter((item) => item.namespace === namespace);
    if (!removed.length) {
      return;
    }

    const remaining = callbacks.filter((item) => item.namespace !== namespace);
    if (!remaining.length) {
      this.actions.delete(hookName);
    } else {
      this.actions.set(hookName, remaining);
    }

    removed.forEach((registration) => {
      this.notify(hookName, { type: 'removed', registration });
    });
  }

  getActions(hookName: string): ActionHookRegistration[] {
    const callbacks = this.actions.get(hookName);
    return callbacks ? [...callbacks] : [];
  }

  hasAction(hookName: string): boolean {
    return (this.actions.get(hookName)?.length ?? 0) > 0;
  }

  runAction(hookName: string, registration: ActionHookRegistration, ...args: any[]): unknown {
    try {
      return registration.callback(...args);
    } catch (error) {
      console.error(`Error in action hook "${hookName}" for namespace "${registration.namespace}":`, error);
      return undefined;
    }
  }

  doAction(hookName: string, ...args: any[]): void {
    const callbacks = this.actions.get(hookName);
    if (!callbacks) {
      return;
    }

    [...callbacks].forEach((registration) => {
      this.runAction(hookName, registration, ...args);
    });
  }

  subscribe(hookName: string, callback: (change: ActionHookChange) => void): () => void {
    if (!this.listeners.has(hookName)) {
      this.listeners.set(hookName, new Set());
    }

    const listeners = this.listeners.get(hookName)!;
    listeners.add(callback);

    return () => {
      listeners.delete(callback);
      if (listeners.size === 0) {
        this.listeners.delete(hookName);
      }
    };
  }

  private notify(hookName: string, change: ActionHookChange): void {
    this.listeners.get(hookName)?.forEach((callback) => {
      try {
        callback(change);
      } catch (error) {
        console.error(`Error notifying action listeners for "${hookName}":`, error);
      }
    });
  }
}

export type FilterCallback<T = any> = (value: T, ...args: any[]) => T;

export interface FilterHookRegistration {
  id: number;
  namespace: string;
  callback: FilterCallback;
  priority: number;
}

export class FilterHooks {
  private filters: Map<string, FilterHookRegistration[]> = new Map();
  private listeners: Map<string, Set<() => void>> = new Map();
  private nextId = 0;

  addFilter(hookName: string, namespace: string, callback: FilterCallback, priority = 10): void {
    if (!this.filters.has(hookName)) {
      this.filters.set(hookName, []);
    }

    const callbacks = this.filters.get(hookName)!;

    if (callbacks.some((item) => item.namespace === namespace && item.callback === callback)) {
      return;
    }

    callbacks.push({
      id: this.nextId++,
      namespace,
      callback,
      priority,
    });
    callbacks.sort((a, b) => a.priority - b.priority);

    this.notify(hookName);
  }

  removeFilter(hookName: string, namespace: string): void {
    const callbacks = this.filters.get(hookName);
    if (!callbacks) {
      return;
    }

    const filtered = callbacks.filter((item) => item.namespace !== namespace);
    if (filtered.length === callbacks.length) {
      return;
    }

    if (filtered.length === 0) {
      this.filters.delete(hookName);
    } else {
      this.filters.set(hookName, filtered);
    }

    this.notify(hookName);
  }

  doFilter<T = any>(hookName: string, value: T, ...args: any[]): T {
    const callbacks = this.filters.get(hookName);
    if (!callbacks) {
      return value;
    }

    let result = value;
    [...callbacks].forEach((item) => {
      try {
        const transformed = item.callback(result, ...args);
        if (transformed !== undefined) {
          result = transformed;
        }
      } catch (error) {
        console.error(`Error in filter hook "${hookName}" for namespace "${item.namespace}":`, error);
      }
    });

    return result;
  }

  applyFilters<T = any>(hookName: string, value: T, ...args: any[]): T {
    return this.doFilter(hookName, value, ...args);
  }

  subscribe(hookName: string, callback: () => void): () => void {
    if (!this.listeners.has(hookName)) {
      this.listeners.set(hookName, new Set());
    }

    const listeners = this.listeners.get(hookName)!;
    listeners.add(callback);

    return () => {
      listeners.delete(callback);
      if (listeners.size === 0) {
        this.listeners.delete(hookName);
      }
    };
  }

  private notify(hookName: string): void {
    this.listeners.get(hookName)?.forEach((callback) => {
      try {
        callback();
      } catch (error) {
        console.error(`Error notifying filter listeners for "${hookName}":`, error);
      }
    });
  }
}
