import { Feather } from "@expo/vector-icons";
import DateTimePicker, {
  DateTimePickerAndroid,
} from "@react-native-community/datetimepicker";
import { useState } from "react";
import {
  Modal,
  Platform,
  Text,
  TouchableOpacity,
  View,
} from "react-native";

interface TimeFieldProps {
  label?: string;
  value: string;
  onChange?: (next: string) => void;
  onBlur?: () => void;
  placeholder?: string;
  onPress?: () => void;
  containerClassName?: string;
  error?: string | null;
}

// Parse "hh:mm AM/PM" into a Date — the date portion is irrelevant, we only
// care about the time-of-day the picker should open on.
function parseTime(value: string | null | undefined): Date | null {
  if (!value) return null;
  const m = /^(\d{1,2}):(\d{2})\s*(AM|PM)$/i.exec(value.trim());
  if (!m) return null;
  let hours = Number(m[1]) % 12;
  if (/PM/i.test(m[3])) hours += 12;
  const d = new Date();
  d.setHours(hours, Number(m[2]), 0, 0);
  return d;
}

// Format a Date back into the "hh:mm AM/PM" string the schema validates.
function formatTime(d: Date): string {
  let hours = d.getHours();
  const minutes = d.getMinutes().toString().padStart(2, "0");
  const period = hours >= 12 ? "PM" : "AM";
  hours = hours % 12 || 12;
  return `${hours.toString().padStart(2, "0")}:${minutes} ${period}`;
}

export function TimeField({
  label,
  value,
  onChange,
  onBlur,
  placeholder = "--:-- --",
  onPress,
  containerClassName,
  error,
}: TimeFieldProps) {
  const [iosOpen, setIosOpen] = useState(false);
  const hasValue = !!value;
  const initialPickerTime = parseTime(value) ?? new Date();

  const open = () => {
    // No onChange handler → fall back to the caller's onPress (display-only).
    if (!onChange) {
      onPress?.();
      return;
    }
    if (Platform.OS === "android") {
      DateTimePickerAndroid.open({
        value: initialPickerTime,
        mode: "time",
        is24Hour: false,
        onChange: (event, selected) => {
          if (event.type === "set" && selected) {
            onChange(formatTime(selected));
          }
          onBlur?.();
        },
      });
    } else {
      setIosOpen(true);
    }
  };

  const borderClass = error ? "border-red-500" : "border-hairline";

  return (
    <View className={`mb-4 ${containerClassName ?? ""}`}>
      {label && (
        <Text className="text-[13px] font-medium text-ink mb-1.5">{label}</Text>
      )}
      <TouchableOpacity
        onPress={open}
        activeOpacity={0.7}
        className={`h-11 px-3 rounded-md border bg-white flex-row items-center justify-between ${borderClass}`}
      >
        <Text
          className={`text-[14px] ${hasValue ? "text-ink" : "text-[#94A3B8]"}`}
        >
          {hasValue ? value : placeholder}
        </Text>
        <Feather name="clock" size={16} color="#64748B" />
      </TouchableOpacity>
      {error && <Text className="text-[12px] text-red-500 mt-1">{error}</Text>}

      {/* iOS uses a bottom-sheet modal with the spinner picker — the
          imperative Android API has no equivalent on iOS. */}
      {Platform.OS === "ios" && (
        <Modal
          transparent
          animationType="slide"
          visible={iosOpen}
          onRequestClose={() => {
            setIosOpen(false);
            onBlur?.();
          }}
        >
          <View className="flex-1 justify-end bg-black/40">
            <View className="bg-white rounded-t-2xl pb-6">
              <View className="flex-row justify-end px-4 py-3 border-b border-hairline">
                <TouchableOpacity
                  onPress={() => {
                    setIosOpen(false);
                    onBlur?.();
                  }}
                  hitSlop={8}
                >
                  <Text className="text-[15px] font-semibold text-brand">
                    Done
                  </Text>
                </TouchableOpacity>
              </View>
              <DateTimePicker
                value={initialPickerTime}
                mode="time"
                display="spinner"
                is24Hour={false}
                onChange={(_event, selected) => {
                  if (selected) onChange?.(formatTime(selected));
                }}
              />
            </View>
          </View>
        </Modal>
      )}
    </View>
  );
}
