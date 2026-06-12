import { useRef } from "react";
import { TextInput, View } from "react-native";

interface OtpInputProps {
  length?: number;
  value: string;
  onChange: (next: string) => void;
  autoFocus?: boolean;
}

export function OtpInput({
  length = 6,
  value,
  onChange,
  autoFocus = true,
}: OtpInputProps) {
  const refs = useRef<(TextInput | null)[]>([]);

  const handleChange = (text: string, index: number) => {
    const digit = text.replace(/\D/g, "").slice(-1);
    const chars = value.split("");
    chars[index] = digit;
    const next = chars.join("").slice(0, length);
    onChange(next);

    if (digit && index < length - 1) {
      refs.current[index + 1]?.focus();
    }
  };

  const handleKeyPress = (
    e: { nativeEvent: { key: string } },
    index: number,
  ) => {
    if (e.nativeEvent.key === "Backspace" && !value[index] && index > 0) {
      refs.current[index - 1]?.focus();
    }
  };

  return (
    <View className="flex-row justify-between">
      {Array.from({ length }).map((_, i) => (
        <TextInput
          key={i}
          ref={(el) => {
            refs.current[i] = el;
          }}
          value={value[i] ?? ""}
          onChangeText={(t) => handleChange(t, i)}
          onKeyPress={(e) => handleKeyPress(e, i)}
          keyboardType="number-pad"
          maxLength={1}
          autoFocus={autoFocus && i === 0}
          className="w-12 h-12 rounded-lg border border-hairline bg-white text-center text-[18px] font-semibold text-ink"
        />
      ))}
    </View>
  );
}
