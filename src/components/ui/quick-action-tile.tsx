import { Feather } from "@expo/vector-icons";
import { Text, TouchableOpacity, View } from "react-native";

interface QuickActionTileProps {
  icon: keyof typeof Feather.glyphMap;
  label: string;
  onPress?: () => void;
}

// Square brand-tinted tile used in the patient home grid. Two-line labels
// wrap naturally; the wrapper width controls aspect ratio.
export function QuickActionTile({
  icon,
  label,
  onPress,
}: QuickActionTileProps) {
  return (
    <TouchableOpacity
      onPress={onPress}
      activeOpacity={0.8}
      className="flex-1 items-center"
    >
      <View className="w-full aspect-square rounded-2xl bg-brand/10 items-center justify-center">
        <Feather name={icon} size={26} color="#2563EB" />
      </View>
      <Text className="text-[12px] text-ink mt-2 text-center leading-[16px]">
        {label}
      </Text>
    </TouchableOpacity>
  );
}
