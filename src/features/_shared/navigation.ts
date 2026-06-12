import { router } from "expo-router";

// Single source of truth for "back" across the app: always pop exactly one
// entry off the navigation history (-1). Guarded so it's a no-op rather than a
// crash when there's nothing to pop (e.g. a screen opened as a fresh root).
export function goBack() {
  if (router.canGoBack()) router.back();
}
