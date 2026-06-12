import { Feather } from "@expo/vector-icons";
import { Text, View } from "react-native";

interface BrandLogoProps {
  size?: "sm" | "md" | "lg";
  showWordmark?: boolean;
  wordmarkClassName?: string;
}

const sizeMap = {
  sm: { box: "w-9 h-9 rounded-lg", icon: 18, text: "text-[18px]" },
  md: { box: "w-10 h-10 rounded-xl", icon: 20, text: "text-[22px]" },
  lg: { box: "w-12 h-12 rounded-xl", icon: 24, text: "text-[24px]" },
};

// Placeholder brand mark: rounded brand-tinted square holding a chat-bubble
// icon. Real artwork should replace the icon + the wordmark style once the
// design system ships official assets.
export function BrandLogo({
  size = "md",
  showWordmark = true,
  wordmarkClassName,
}: BrandLogoProps) {
  const s = sizeMap[size];
  return (
    <View className="flex-row items-center">
      <View className={`${s.box} bg-brand/10 items-center justify-center`}>
        <Feather name="message-circle" size={s.icon} color="#2563EB" />
      </View>
      {showWordmark && (
        <Text
          className={`ml-2 ${s.text} font-semibold text-ink ${wordmarkClassName ?? ""}`}
        >
          Gentle<Text className="text-brand">Talk</Text>
        </Text>
      )}
    </View>
  );
}
