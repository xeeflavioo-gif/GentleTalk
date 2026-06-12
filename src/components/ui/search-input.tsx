import { Feather } from "@expo/vector-icons";
import { TextInput, TextInputProps, View } from "react-native";

interface SearchInputProps extends Omit<TextInputProps, "className"> {
  containerClassName?: string;
}

export function SearchInput({
  containerClassName,
  placeholder = "Search...",
  placeholderTextColor = "#94A3B8",
  ...rest
}: SearchInputProps) {
  return (
    <View
      className={`flex-row items-center h-11 px-3 rounded-lg border border-hairline bg-white ${containerClassName ?? ""}`}
    >
      <Feather name="search" size={16} color="#64748B" />
      <TextInput
        placeholder={placeholder}
        placeholderTextColor={placeholderTextColor}
        className="flex-1 ml-2 text-[14px] text-ink"
        {...rest}
      />
    </View>
  );
}
