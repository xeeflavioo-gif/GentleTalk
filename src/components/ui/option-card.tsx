import { Feather } from "@expo/vector-icons";
import { Text, TouchableOpacity, View } from "react-native";

interface OptionCardProps {
  title: string;
  description?: string;
  icon?: React.ReactNode;
  selected?: boolean;
  onPress?: () => void;
  trailing?: React.ReactNode;
  className?: string;
}

export function OptionCard({
  title,
  description,
  icon,
  selected = false,
  onPress,
  trailing,
  className,
}: OptionCardProps) {
  const defaultTrailing = selected ? (
    <View className="w-6 h-6 rounded-full bg-brand items-center justify-center">
      <Feather name="check" size={14} color="#FFFFFF" />
    </View>
  ) : (
    <Feather name="chevron-right" size={20} color="#2563EB" />
  );

  return (
    <TouchableOpacity
      onPress={onPress}
      activeOpacity={0.85}
      className={`flex-row items-center p-4 rounded-xl border ${
        selected ? "border-brand bg-brand/5" : "border-hairline bg-white"
      } ${className ?? ""}`}
    >
      {icon && <View className="mr-3">{icon}</View>}
      <View className="flex-1">
        <Text className="text-[15px] font-semibold text-ink">{title}</Text>
        {description && (
          <Text className="mt-0.5 text-[12px] leading-[18px] text-ink-muted">
            {description}
          </Text>
        )}
      </View>
      <View className="ml-3">{trailing ?? defaultTrailing}</View>
    </TouchableOpacity>
  );
}
