import { Feather } from "@expo/vector-icons";
import { useState } from "react";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { ScreenHeader } from "../../../components/layout/screen-header";
import { MiniLineChart } from "../../../components/ui/mini-line-chart";

type MoodLevel = "awful" | "sad" | "okay" | "good" | "great";

type MoodOption = {
  value: MoodLevel;
  label: string;
  bg: string;
  icon: keyof typeof Feather.glyphMap;
  iconColor: string;
};

type MoodChipProps = {
  option: MoodOption;
  selected: boolean;
  onPress: () => void;
};
// 5-point mood scale. Order is left → right from worst → best so the row
// reads as a Likert-style emotional scale.
const MOOD_OPTIONS: MoodOption[] = [
  {
    value: "awful",
    label: "Awful",
    bg: "bg-red-300",
    icon: "frown",
    iconColor: "#FFFFFF",
  },
  {
    value: "sad",
    label: "Sad",
    bg: "bg-blue-300",
    icon: "frown",
    iconColor: "#FFFFFF",
  },
  {
    value: "okay",
    label: "Okay",
    bg: "bg-amber-300",
    icon: "meh",
    iconColor: "#FFFFFF",
  },
  {
    value: "good",
    label: "Good",
    bg: "bg-emerald-300",
    icon: "smile",
    iconColor: "#FFFFFF",
  },
  {
    value: "great",
    label: "Great",
    bg: "bg-emerald-500",
    icon: "smile",
    iconColor: "#FFFFFF",
  },
];

const MOOD_DATA = [4, 5, 4, 5, 4, 9, 6];
const MOOD_LABELS = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];

function MoodChip({ option, selected, onPress }: MoodChipProps) {
  return (
    <TouchableOpacity
      onPress={onPress}
      activeOpacity={0.75}
      className="items-center"
    >
      <View
        className={`w-12 h-12 rounded-full items-center justify-center ${option.bg} ${
          selected ? "border-2 border-brand" : ""
        }`}
      >
        <Feather name={option.icon} size={26} color={option.iconColor} />
      </View>
      <Text
        className={`text-[12px] mt-1.5 ${
          selected ? "text-brand font-semibold" : "text-ink"
        }`}
      >
        {option.label}
      </Text>
    </TouchableOpacity>
  );
}

// Smiling-cloud illustration placeholder for the hero card. Composed from
// soft white shapes + a Feather face + sparkle dots.
function CloudFaceIllustration() {
  return (
    <View className="w-[80px] h-[64px] items-center justify-center">
      <View className="absolute top-1 left-0 w-2 h-2 rounded-full bg-white" />
      <View className="absolute top-3 right-2 w-1.5 h-1.5 rounded-full bg-white" />
      <View className="absolute -top-1 right-5 w-1 h-1 rounded-full bg-white" />
      <View className="w-[68px] h-12 rounded-3xl bg-white items-center justify-center shadow-sm">
        <Feather name="smile" size={26} color="#2563EB" />
      </View>
      <View className="absolute -bottom-1 left-2 w-3 h-3 rounded-full bg-white" />
      <View className="absolute -bottom-1 right-1 w-3 h-3 rounded-full bg-white" />
    </View>
  );
}

function SeatedFigureIllustration() {
  return (
    <View className="w-[110px] h-[110px] items-center justify-end">
      <View className="absolute bottom-0 -left-1 w-3 h-8 rounded-full bg-emerald-300 -rotate-12" />
      <View className="absolute bottom-2 left-2 w-2.5 h-6 rounded-full bg-emerald-200 rotate-12" />
      <View className="absolute bottom-1 -right-1 w-3 h-7 rounded-full bg-emerald-300 rotate-12" />
      <View className="absolute top-1 w-12 h-12 rounded-full bg-amber-100 items-center justify-center">
        <Feather name="user" size={22} color="#7C3AED" />
      </View>
      <View className="w-[88px] h-12 rounded-t-3xl bg-brand" />
    </View>
  );
}

export function PatientMoodTrackerScreen() {
  const [selected, setSelected] = useState<MoodLevel | null>(null);

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader title="Mood Tracker" iconColor="#2563EB" />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-5 pt-1 pb-6"
        showsVerticalScrollIndicator={false}
      >
        {/* Hero check-in card */}
        <View className="flex-row items-center p-4 rounded-2xl bg-brand/10 mb-6">
          <View className="flex-1 pr-2">
            <Text className="text-[15px] font-semibold text-ink">
              How are you feeling today?
            </Text>
            <Text className="text-[12px] text-ink-muted mt-1">
              Your feelings matter.
            </Text>
          </View>
          <CloudFaceIllustration />
        </View>

        {/* Mood scale */}
        <View className="flex-row justify-between mb-7">
          {MOOD_OPTIONS.map((opt) => (
            <MoodChip
              key={opt.value}
              option={opt}
              selected={selected === opt.value}
              onPress={() => setSelected(opt.value)}
            />
          ))}
        </View>

        {/* Mood History */}
        <View className="flex-row items-center justify-between mb-3">
          <Text className="text-[16px] font-semibold text-ink">
            Mood History
          </Text>
          <TouchableOpacity
            activeOpacity={0.7}
            className="flex-row items-center h-8 px-3 rounded-lg border border-hairline bg-white"
          >
            <Text className="text-[12px] font-medium text-ink mr-1">
              This Week
            </Text>
            <Feather name="chevron-down" size={14} color="#64748B" />
          </TouchableOpacity>
        </View>

        <View className="mb-6">
          <MiniLineChart
            data={MOOD_DATA}
            xLabels={MOOD_LABELS}
            yTicks={[2, 4, 6, 8, 10]}
            height={180}
          />
        </View>

        {/* Insights */}
        <Text className="text-[16px] font-semibold text-ink mb-3">
          Insights
        </Text>
        <View className="flex-row items-end p-4 rounded-2xl bg-brand/10 overflow-hidden">
          <View className="flex-1 pr-2 pb-2">
            <Text className="text-[13px] leading-[20px] text-ink">
              You&apos;ve been feeling better this week. Keep going! 💙
            </Text>
          </View>
          <SeatedFigureIllustration />
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
