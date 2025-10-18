import { router } from '@inertiajs/react';

type RouteParams = Record<string, string | number | boolean>;

export function route(name: string, params: RouteParams = {}): string {
    return window.route(name, params);
}

// This will be available as window.route in your application
declare global {
    interface Window {
        route: (name: string, parameters?: RouteParams) => string;
    }
}
