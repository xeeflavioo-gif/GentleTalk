import { Feather } from "@expo/vector-icons";
import { Text, TextInput, TextInputProps, TouchableOpacity, View } from "react-native";

interface TextFieldProps extends Omit<TextInputProps, "className"> {
  label?: string;
  containerClassName?: string;
  leftIcon?: keyof typeof Feather.glyphMap;
  rightIcon?: keyof typeof Feather.glyphMap;
  onRightIconPress?: () => void;
  error?: string | null;
}

export function TextField({
  label,
  containerClassName,
  placeholderTextColor = "#94A3B8",
  leftIcon,
  rightIcon,
  onRightIconPress,
  error,
  ...rest
}: TextFieldProps) {
  const hasAffix = !!leftIcon || !!rightIcon;
  const borderClass = error ? "border-red-500" : "border-hairline";

  return (
    <View className={`mb-4 ${containerClassName ?? ""}`}>
      {label && (
        <Text className="text-[13px] font-medium text-ink mb-1.5">{label}</Text>
      )}
      {hasAffix ? (
        // Composite input row with leading/trailing icons
        <View
          className={`flex-row items-center h-11 px-3 rounded-md border bg-white ${borderClass}`}
        >
          {leftIcon && (
            <Feather name={leftIcon} size={16} color="#64748B" className="mr-2" />
          )}
          <TextInput
            placeholderTextColor={placeholderTextColor}
            className="flex-1 text-[14px] text-ink ml-2"
            {...rest}
          />
          {rightIcon && (
            <TouchableOpacity
              onPress={onRightIconPress}
              hitSlop={8}
              disabled={!onRightIconPress}
              className="ml-2"
            >
              <Feather name={rightIcon} size={16} color="#64748B" />
            </TouchableOpacity>
          )}
        </View>
      ) : (
        <TextInput
          placeholderTextColor={placeholderTextColor}
          className={`h-11 px-3 rounded-md border bg-white text-[14px] text-ink ${borderClass}`}
          {...rest}
        />
      )}
      {error && (
        <Text className="text-[12px] text-red-500 mt-1">{error}</Text>
      )}
    </View>
  );
}
