import { Feather } from "@expo/vector-icons";
import { useState } from "react";
import {
  Modal,
  Pressable,
  ScrollView,
  Text,
  TouchableOpacity,
  View,
} from "react-native";

interface SelectProps {
  label?: string;
  value?: string;
  placeholder?: string;
  options?: readonly string[];
  onChange?: (next: string) => void;
  onPress?: () => void;
  containerClassName?: string;
}

export function Select({
  label,
  value,
  placeholder = "Select",
  options,
  onChange,
  onPress,
  containerClassName,
}: SelectProps) {
  const [open, setOpen] = useState(false);
  const hasValue = !!value;

  const handlePress = () => {
    // With an options list we manage our own picker; otherwise defer to the
    // caller's onPress so existing display-only Selects keep working.
    if (options && options.length > 0) {
      setOpen(true);
    } else {
      onPress?.();
    }
  };

  return (
    <View className={`mb-4 ${containerClassName ?? ""}`}>
      {label && (
        <Text className="text-[13px] font-medium text-ink mb-1.5">{label}</Text>
      )}
      <TouchableOpacity
        onPress={handlePress}
        activeOpacity={0.7}
        className="h-11 px-3 rounded-md border border-hairline bg-white flex-row items-center justify-between"
      >
        <Text
          className={`text-[14px] ${hasValue ? "text-ink" : "text-[#94A3B8]"}`}
        >
          {hasValue ? value : placeholder}
        </Text>
        <Feather name="chevron-down" size={18} color="#64748B" />
      </TouchableOpacity>

      {options && options.length > 0 && (
        <Modal
          transparent
          animationType="slide"
          visible={open}
          onRequestClose={() => setOpen(false)}
        >
          <Pressable
            className="flex-1 justify-end bg-black/40"
            onPress={() => setOpen(false)}
          >
            <Pressable className="bg-white rounded-t-2xl pb-6 max-h-[70%]">
              <View className="flex-row items-center justify-between px-4 py-3 border-b border-hairline">
                <Text className="text-[15px] font-semibold text-ink">
                  {label ?? "Select"}
                </Text>
                <TouchableOpacity onPress={() => setOpen(false)} hitSlop={8}>
                  <Text className="text-[15px] font-semibold text-brand">
                    Done
                  </Text>
                </TouchableOpacity>
              </View>
              <ScrollView showsVerticalScrollIndicator={false}>
                {options.map((opt) => {
                  const selected = opt === value;
                  return (
                    <TouchableOpacity
                      key={opt}
                      activeOpacity={0.7}
                      onPress={() => {
                        onChange?.(opt);
                        setOpen(false);
                      }}
                      className="flex-row items-center justify-between px-4 py-3.5 border-b border-hairline"
                    >
                      <Text
                        className={`text-[14px] ${
                          selected ? "text-brand font-medium" : "text-ink"
                        }`}
                      >
                        {opt}
                      </Text>
                      {selected && (
                        <Feather name="check" size={18} color="#2563EB" />
                      )}
                    </TouchableOpacity>
                  );
                })}
              </ScrollView>
            </Pressable>
          </Pressable>
        </Modal>
      )}
    </View>
  );
}
