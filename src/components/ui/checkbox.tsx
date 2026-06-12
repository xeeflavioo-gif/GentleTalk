import { Feather } from "@expo/vector-icons";
import { Pressable, View } from "react-native";

interface CheckboxProps {
  checked: boolean;
  onChange: (next: boolean) => void;
  children?: React.ReactNode;
  className?: string;
}

export function Checkbox({
  checked,
  onChange,
  children,
  className,
}: CheckboxProps) {
  return (
    <Pressable
      onPress={() => onChange(!checked)}
      className={`flex-row items-start ${className ?? ""}`}
    >
      <View
        className={`w-5 h-5 rounded-[4px] border-2 items-center justify-center mt-0.5 ${
          checked ? "bg-brand border-brand" : "bg-white border-brand"
        }`}
      >
        {checked && <Feather name="check" size={14} color="#FFFFFF" />}
      </View>
      {children && <View className="ml-3 flex-1">{children}</View>}
    </Pressable>
  );
}
