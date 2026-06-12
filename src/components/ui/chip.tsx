import { Text, TouchableOpacity } from "react-native";

interface ChipProps {
  label: string;
  selected?: boolean;
  onPress?: () => void;
  size?: "sm" | "md";
  disabled?: boolean;
}

const sizeClasses = {
  sm: "px-3 py-1.5 rounded-md",
  md: "px-4 py-2 rounded-lg",
};

const textSize = {
  sm: "text-[12px]",
  md: "text-[13px]",
};

export function Chip({
  label,
  selected = false,
  onPress,
  size = "md",
  disabled,
}: ChipProps) {
  return (
    <TouchableOpacity
      onPress={onPress}
      disabled={disabled}
      activeOpacity={0.7}
      className={`${sizeClasses[size]} border ${
        selected
          ? "bg-brand border-brand"
          : "bg-white border-hairline"
      } ${disabled ? "opacity-50" : ""}`}
    >
      <Text
        className={`${textSize[size]} font-medium ${
          selected ? "text-white" : "text-ink"
        }`}
      >
        {label}
      </Text>
    </TouchableOpacity>
  );
}
