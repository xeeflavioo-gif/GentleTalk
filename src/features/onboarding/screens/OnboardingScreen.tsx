import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { useEffect, useRef, useState } from "react";
import { Animated, Easing, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

// Loading splash: brand-tinted placeholder mark, wordmark, and animated
// progress bar that resolves to /sign-in after a short delay.
const TOTAL_DURATION_MS = 2200;

export function OnboardingScreen() {
  const progress = useRef(new Animated.Value(0)).current;
  const [width] = useState(0);

  useEffect(() => {
    Animated.timing(progress, {
      toValue: 1,
      duration: TOTAL_DURATION_MS,
      easing: Easing.inOut(Easing.quad),
      useNativeDriver: false,
    }).start();

    const timer = setTimeout(() => {
      router.replace("/sign-in" as never);
    }, TOTAL_DURATION_MS + 100);

    return () => clearTimeout(timer);
  }, [progress]);

  const progressWidth = progress.interpolate({
    inputRange: [0, 1],
    outputRange: ["0%", "100%"],
  });

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      {/* Decorative dots */}
      <View className="absolute top-24 left-8 w-2 h-2 rounded-full bg-brand/30" />
      <View className="absolute top-32 right-12 w-1.5 h-1.5 rounded-full bg-brand/20" />
      <View className="absolute top-44 left-16 w-1 h-1 rounded-full bg-brand/30" />
      <View className="absolute top-1/3 right-8 w-2 h-2 rounded-full bg-brand/20" />
      <View className="absolute bottom-1/3 left-6 w-1.5 h-1.5 rounded-full bg-brand/30" />

      {/* Brand block */}
      <View className="flex-1 items-center justify-center px-6">
        <View className="w-28 h-28 rounded-3xl bg-brand/10 items-center justify-center">
          <Feather name="message-circle" size={56} color="#2563EB" />
        </View>
        <View className="mt-6 flex-row items-baseline">
          <Text className="text-[34px] font-semibold text-ink tracking-tight">
            Gentle
          </Text>
          <Text className="text-[34px] font-semibold text-brand tracking-tight">
            Talk
          </Text>
        </View>
        <Text className="mt-1 text-[14px] tracking-[6px] text-ink-muted uppercase">
          System
        </Text>
      </View>

      {/* Progress */}
      <View className="px-10 pb-10" onLayout={() => width}>
        <View className="h-1.5 rounded-full bg-hairline overflow-hidden">
          <Animated.View
            style={{ width: progressWidth }}
            className="h-full bg-brand"
          />
        </View>
        <Text className="text-center mt-3 text-[13px] text-ink-muted">
          Loading your account...
        </Text>
      </View>

      {/* Soft wavy bottom accent */}
      <View className="absolute bottom-0 left-0 right-0 h-16 bg-brand/5 rounded-t-[40px]" />
    </SafeAreaView>
  );
}
