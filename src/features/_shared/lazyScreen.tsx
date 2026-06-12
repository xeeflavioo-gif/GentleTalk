import { ComponentType, lazy, Suspense } from "react";
import { ActivityIndicator, View } from "react-native";

function ScreenFallback() {
  return (
    <View className="flex-1 items-center justify-center bg-white">
      <ActivityIndicator color="#2563EB" />
    </View>
  );
}

// Wraps a dynamic import + named export into a default-exported screen
// component ready to be the page of an expo-router route file.
export function lazyScreen<P extends object>(
  loader: () => Promise<{ [key: string]: ComponentType<P> }>,
  exportName: string,
): ComponentType<P> {
  const LazyComponent = lazy(async () => {
    const mod = await loader();
    return { default: mod[exportName] };
  });

  return function LazyScreen(props: P) {
    return (
      <Suspense fallback={<ScreenFallback />}>
        <LazyComponent {...props} />
      </Suspense>
    );
  };
}
