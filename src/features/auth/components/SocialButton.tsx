import { Feather } from "@expo/vector-icons";
import { Text, TouchableOpacity } from "react-native";

interface SocialButtonProps {
  provider: "google" | "apple";
  label: string;
  onPress?: () => void;
}

const providerStyle: Record<
  SocialButtonProps["provider"],
  { icon: keyof typeof Feather.glyphMap; color: string }
> = {
  google: { icon: "chrome", color: "#EA4335" },
  apple: { icon: "smartphone", color: "#0F172A" },
};

export function SocialButton({ provider, label, onPress }: SocialButtonProps) {
  const cfg = providerStyle[provider];
  return (
    <TouchableOpacity
      onPress={onPress}
      activeOpacity={0.85}
      className="h-[52px] flex-row items-center justify-center rounded-lg border border-hairline bg-white mb-3"
    >
      <Feather name={cfg.icon} size={18} color={cfg.color} />
      <Text className="ml-2 text-[15px] font-semibold text-ink">{label}</Text>
    </TouchableOpacity>
  );
}
