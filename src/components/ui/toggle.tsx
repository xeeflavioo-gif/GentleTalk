import { Pressable, View } from "react-native";

interface ToggleProps {
  value: boolean;
  onChange: (next: boolean) => void;
  disabled?: boolean;
}

export function Toggle({ value, onChange, disabled }: ToggleProps) {
  return (
    <Pressable
      onPress={() => !disabled && onChange(!value)}
      className={`w-11 h-7 rounded-full justify-center px-0.5 ${
        value ? "bg-brand" : "bg-hairline"
      } ${disabled ? "opacity-50" : ""}`}
    >
      <View
        className={`w-6 h-6 rounded-full bg-white shadow ${
          value ? "self-end" : "self-start"
        }`}
      />
    </Pressable>
  );
}
