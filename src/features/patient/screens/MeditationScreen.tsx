import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { useState } from "react";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { ScreenHeader } from "../../../components/layout/screen-header";

// Category keys drive both the filter pills and each session's tag. "all" is
// a virtual category that shows every session.
type CategoryKey = "all" | "sports" | "sleep" | "breathing";

interface Category {
  key: CategoryKey;
  label: string;
}

const CATEGORIES: Category[] = [
  { key: "all", label: "All" },
  { key: "sports", label: "Sports and activity" },
  { key: "sleep", label: "Sleep hygiene" },
  { key: "breathing", label: "Breathing exercise" },
];

interface Session {
  id: string;
  title: string;
  duration: string;
  category: Exclude<CategoryKey, "all">;
  icon: keyof typeof Feather.glyphMap;
  iconBg: string;
  iconColor: string;
}

// Each session belongs to exactly one real category so the "All" tab can
// concatenate them and the others can filter.
const SESSIONS: Session[] = [
  {
    id: "morning-stretch",
    title: "Morning Stretch",
    duration: "15 min",
    category: "sports",
    icon: "activity",
    iconBg: "bg-orange-100",
    iconColor: "#F97316",
  },
  {
    id: "energy-boost",
    title: "Energy Boost",
    duration: "12 min",
    category: "sports",
    icon: "zap",
    iconBg: "bg-amber-100",
    iconColor: "#D97706",
  },
  {
    id: "deep-sleep",
    title: "Deep Sleep",
    duration: "21 min",
    category: "sleep",
    icon: "moon",
    iconBg: "bg-brand/10",
    iconColor: "#1D4ED8",
  },
  {
    id: "bedtime-wind-down",
    title: "Bedtime Wind Down",
    duration: "18 min",
    category: "sleep",
    icon: "cloud",
    iconBg: "bg-indigo-100",
    iconColor: "#6366F1",
  },
  {
    id: "box-breathing",
    title: "Box Breathing",
    duration: "9 min",
    category: "breathing",
    icon: "wind",
    iconBg: "bg-sky-100",
    iconColor: "#0EA5E9",
  },
  {
    id: "calm-breath",
    title: "4-7-8 Breathing",
    duration: "11 min",
    category: "breathing",
    icon: "wind",
    iconBg: "bg-teal-100",
    iconColor: "#0D9488",
  },
];

// Meditating-figure illustration placeholder. Composed from a brand-tinted
// circle, a Feather user glyph, and decorative leaf/dot accents to approximate
// the Figma art without shipping a binary asset.
function MeditateIllustration() {
  return (
    <View className="w-[160px] h-[150px] items-center justify-center">
      {/* Decorative leaves */}
      <View className="absolute bottom-3 -left-1 w-4 h-12 rounded-full bg-brand/20 -rotate-12" />
      <View className="absolute bottom-6 left-3 w-3 h-9 rounded-full bg-brand/30 rotate-6" />
      <View className="absolute bottom-3 -right-1 w-4 h-12 rounded-full bg-brand/20 rotate-12" />
      <View className="absolute bottom-6 right-3 w-3 h-9 rounded-full bg-brand/30 -rotate-6" />
      {/* Sparkle dots */}
      <View className="absolute top-4 left-6 w-1.5 h-1.5 rounded-full bg-brand/40" />
      <View className="absolute top-8 right-8 w-1 h-1 rounded-full bg-brand/50" />

      {/* Figure */}
      <View className="w-[100px] h-[100px] rounded-full bg-brand/15 items-center justify-center">
        <Feather name="user" size={52} color="#1D4ED8" />
      </View>
    </View>
  );
}

interface SessionCardProps {
  session: Session;
  onPress: () => void;
}

// List row: square category icon, title + duration, circular play button.
function SessionCard({ session, onPress }: SessionCardProps) {
  return (
    <View className="flex-row items-center py-3 border-b border-hairline">
      {/* Icon */}
      <View
        className={`w-12 h-12 rounded-2xl items-center justify-center ${session.iconBg}`}
      >
        <Feather name={session.icon} size={22} color={session.iconColor} />
      </View>

      {/* Title + duration */}
      <View className="flex-1 ml-3">
        <Text className="text-[15px] font-semibold text-ink">
          {session.title}
        </Text>
        <Text className="text-[12px] text-ink-muted mt-0.5">
          {session.duration}
        </Text>
      </View>

      {/* Play */}
      <TouchableOpacity
        onPress={onPress}
        activeOpacity={0.8}
        hitSlop={8}
        className="w-10 h-10 rounded-full bg-brand items-center justify-center"
      >
        <Feather name="play" size={18} color="#FFFFFF" />
      </TouchableOpacity>
    </View>
  );
}

export function PatientMeditationScreen() {
  const [active, setActive] = useState<CategoryKey>("all");

  const visible =
    active === "all"
      ? SESSIONS
      : SESSIONS.filter((s) => s.category === active);

  const openSession = (session: Session) => {
    router.push({
      pathname: "/patient/meditation-session",
      params: {
        title: session.title,
        duration: session.duration,
        category: session.category,
      },
    } as never);
  };

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader
        title="Meditation"
        iconColor="#1D4ED8"
        titleClassName="text-brand-ink"
      />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-5 pb-6"
        showsVerticalScrollIndicator={false}
      >
        {/* Hero copy */}
        <Text className="text-[22px] font-bold text-brand-ink text-center leading-[30px] mt-1">
          Let&apos;s take a deep breath{"\n"}and relax your mind.
        </Text>

        {/* Illustration */}
        <View className="items-center my-4">
          <MeditateIllustration />
        </View>

        {/* Category pills */}
        <ScrollView
          horizontal
          showsHorizontalScrollIndicator={false}
          contentContainerClassName="gap-2 pb-1"
          className="mb-2"
        >
          {CATEGORIES.map((cat) => {
            const selected = active === cat.key;
            return (
              <TouchableOpacity
                key={cat.key}
                onPress={() => setActive(cat.key)}
                activeOpacity={0.8}
                className={`h-9 px-4 rounded-full items-center justify-center ${
                  selected ? "bg-brand-ink" : "bg-surface"
                }`}
              >
                <Text
                  className={`text-[13px] ${
                    selected ? "text-white font-semibold" : "text-ink-muted"
                  }`}
                >
                  {cat.label}
                </Text>
              </TouchableOpacity>
            );
          })}
        </ScrollView>

        {/* Session list */}
        <View className="mt-2">
          {visible.map((session) => (
            <SessionCard
              key={session.id}
              session={session}
              onPress={() => openSession(session)}
            />
          ))}
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}