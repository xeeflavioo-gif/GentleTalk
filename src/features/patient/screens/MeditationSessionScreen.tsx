import { Feather } from "@expo/vector-icons";
import { useLocalSearchParams } from "expo-router";
import { useState } from "react";
import { Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { ScreenHeader } from "../../../components/layout/screen-header";
import { goBack } from "../../_shared/navigation";

type CategoryKey = "sports" | "sleep" | "breathing";

// Per-category copy + accent so the same player adapts to whichever session
// was opened from the list.
const CATEGORY_META: Record<
  CategoryKey,
  { label: string; subtitle: string; icon: keyof typeof Feather.glyphMap }
> = {
  sports: {
    label: "Sports and activity",
    subtitle: "Move your body, lift your mood.",
    icon: "activity",
  },
  sleep: {
    label: "Sleep hygiene",
    subtitle: "Wind down and drift off gently.",
    icon: "moon",
  },
  breathing: {
    label: "Breathing exercise",
    subtitle: "Slow your breath, settle your mind.",
    icon: "wind",
  },
};

export function PatientMeditationSessionScreen() {
  const params = useLocalSearchParams<{
    title?: string;
    duration?: string;
    category?: string;
  }>();

  const [playing, setPlaying] = useState(false);

  const title = params.title ?? "Meditation";
  const duration = params.duration ?? "";
  const category = (params.category as CategoryKey) ?? "breathing";
  const meta = CATEGORY_META[category] ?? CATEGORY_META.breathing;

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader
        title={meta.label}
        iconColor="#1D4ED8"
        titleClassName="text-brand-ink"
      />

      <View className="flex-1 px-5 items-center">
        {/* Artwork */}
        <View className="w-full aspect-square rounded-3xl bg-brand/10 items-center justify-center mt-2">
          <View className="w-[120px] h-[120px] rounded-full bg-brand/15 items-center justify-center">
            <Feather name={meta.icon} size={56} color="#1D4ED8" />
          </View>
        </View>

        {/* Title + subtitle */}
        <Text className="text-[22px] font-bold text-ink text-center mt-6">
          {title}
        </Text>
        <Text className="text-[13px] text-ink-muted text-center mt-1.5">
          {meta.subtitle}
        </Text>

        {/* Progress placeholder */}
        <View className="w-full mt-8">
          <View className="h-1.5 rounded-full bg-surface overflow-hidden">
            <View className="h-full w-1/3 rounded-full bg-brand" />
          </View>
          <View className="flex-row justify-between mt-2">
            <Text className="text-[12px] text-ink-muted">0:00</Text>
            <Text className="text-[12px] text-ink-muted">{duration}</Text>
          </View>
        </View>

        {/* Transport controls */}
        <View className="flex-row items-center justify-center gap-8 mt-8">
          <TouchableOpacity hitSlop={10} activeOpacity={0.7}>
            <Feather name="rotate-ccw" size={26} color="#475569" />
          </TouchableOpacity>

          <TouchableOpacity
            onPress={() => setPlaying((p) => !p)}
            activeOpacity={0.85}
            className="w-16 h-16 rounded-full bg-brand items-center justify-center"
          >
            <Feather
              name={playing ? "pause" : "play"}
              size={26}
              color="#FFFFFF"
            />
          </TouchableOpacity>

          <TouchableOpacity hitSlop={10} activeOpacity={0.7}>
            <Feather name="rotate-cw" size={26} color="#475569" />
          </TouchableOpacity>
        </View>

        {/* Done */}
        <TouchableOpacity
          onPress={goBack}
          activeOpacity={0.7}
          className="mt-auto mb-2 h-11 px-6 items-center justify-center"
        >
          <Text className="text-[14px] font-medium text-brand">
            Back to sessions
          </Text>
        </TouchableOpacity>
      </View>
    </SafeAreaView>
  );
}