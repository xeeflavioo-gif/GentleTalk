import { Text, TouchableOpacity, View } from "react-native";

interface SegmentedControlProps<T extends string> {
  options: { value: T; label: string }[];
  value: T;
  onChange: (next: T) => void;
  variant?: "filled" | "pill";
  className?: string;
}

export function SegmentedControl<T extends string>({
  options,
  value,
  onChange,
  variant = "filled",
  className,
}: SegmentedControlProps<T>) {
  if (variant === "pill") {
    return (
      <View className={`flex-row gap-2 ${className ?? ""}`}>
        {options.map((opt) => {
          const isActive = opt.value === value;
          return (
            <TouchableOpacity
              key={opt.value}
              onPress={() => onChange(opt.value)}
              activeOpacity={0.7}
              className={`px-4 py-2 rounded-full ${
                isActive ? "bg-brand" : "bg-white border border-hairline"
              }`}
            >
              <Text
                className={`text-[13px] font-semibold ${
                  isActive ? "text-white" : "text-ink"
                }`}
              >
                {opt.label}
              </Text>
            </TouchableOpacity>
          );
        })}
      </View>
    );
  }

  // filled: inset segmented control on a surface background
  return (
    <View
      className={`flex-row p-1 rounded-lg bg-surface ${className ?? ""}`}
    >
      {options.map((opt) => {
        const isActive = opt.value === value;
        return (
          <TouchableOpacity
            key={opt.value}
            onPress={() => onChange(opt.value)}
            activeOpacity={0.7}
            className={`flex-1 py-2 rounded-md items-center ${
              isActive ? "bg-white" : ""
            }`}
          >
            <Text
              className={`text-[13px] font-semibold ${
                isActive ? "text-ink" : "text-ink-muted"
              }`}
            >
              {opt.label}
            </Text>
          </TouchableOpacity>
        );
      })}
    </View>
  );
}
