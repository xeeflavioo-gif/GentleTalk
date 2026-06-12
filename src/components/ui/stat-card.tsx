import { Feather } from "@expo/vector-icons";
import { Text, TouchableOpacity, View } from "react-native";

type StatTint = "blue" | "orange" | "green" | "red";

interface StatCardProps {
  value: number | string;
  label: string;
  icon: keyof typeof Feather.glyphMap;
  tint?: StatTint;
  onPress?: () => void;
}

const tintStyles: Record<StatTint, { bg: string; color: string }> = {
  blue: { bg: "bg-brand/10", color: "#2563EB" },
  orange: { bg: "bg-orange-100", color: "#F97316" },
  green: { bg: "bg-emerald-100", color: "#10B981" },
  red: { bg: "bg-red-100", color: "#EF4444" },
};

export function StatCard({
  value,
  label,
  icon,
  tint = "blue",
  onPress,
}: StatCardProps) {
  const t = tintStyles[tint];
  return (
    <TouchableOpacity
      onPress={onPress}
      activeOpacity={onPress ? 0.7 : 1}
      disabled={!onPress}
      className="flex-1 p-3 rounded-xl border border-hairline bg-white"
    >
      <View
        className={`w-8 h-8 rounded-lg items-center justify-center mb-2 ${t.bg}`}
      >
        <Feather name={icon} size={16} color={t.color} />
      </View>
      <Text className="text-[24px] font-bold text-ink leading-7">{value}</Text>
      <Text className="text-[11px] text-ink-muted leading-[14px] mt-0.5">
        {label}
      </Text>
    </TouchableOpacity>
  );
}
