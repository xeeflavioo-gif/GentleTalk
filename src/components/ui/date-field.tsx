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

interface DateFieldProps {
  label?: string;
  value: string;
  onChange: (next: string) => void;
  onBlur?: () => void;
  placeholder?: string;
  maximumDate?: Date;
  minimumDate?: Date;
  containerClassName?: string;
  error?: string | null;
}

// Parse "YYYY-MM-DD" as a local-midnight date so we don't get a UTC shift
// that bumps the displayed day in non-zero timezones.
function fromISO(value: string | null | undefined): Date | null {
  if (!value) return null;
  const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value);
  if (m) return new Date(Number(m[1]), Number(m[2]) - 1, Number(m[3]));
  const d = new Date(value);
  return Number.isNaN(d.getTime()) ? null : d;
}

function toISODate(d: Date): string {
  const y = d.getFullYear().toString().padStart(4, "0");
  const m = (d.getMonth() + 1).toString().padStart(2, "0");
  const day = d.getDate().toString().padStart(2, "0");
  return `${y}-${m}-${day}`;
}

const displayFormatter = new Intl.DateTimeFormat("en-US", {
  month: "long",
  day: "numeric",
  year: "numeric",
});

export function DateField({
  label,
  value,
  onChange,
  onBlur,
  placeholder = "Select a date",
  maximumDate,
  minimumDate,
  containerClassName,
  error,
}: DateFieldProps) {
  const [iosOpen, setIosOpen] = useState(false);
  const parsed = fromISO(value);
  const initialPickerDate = parsed ?? maximumDate ?? new Date();

  const open = () => {
    if (Platform.OS === "android") {
      DateTimePickerAndroid.open({
        value: initialPickerDate,
        mode: "date",
        maximumDate,
        minimumDate,
        onChange: (event, selectedDate) => {
          if (event.type === "set" && selectedDate) {
            onChange(toISODate(selectedDate));
          }
          onBlur?.();
        },
      });
    } else {
      setIosOpen(true);
    }
  };

  const displayValue = parsed ? displayFormatter.format(parsed) : "";
  const borderClass = error ? "border-red-500" : "border-hairline";

  return (
    <View className={`mb-4 ${containerClassName ?? ""}`}>
      {label && (
        <Text className="text-[13px] font-medium text-ink mb-1.5">
          {label}
        </Text>
      )}
      <TouchableOpacity
        onPress={open}
        activeOpacity={0.7}
        className={`h-11 px-3 rounded-md border bg-white flex-row items-center justify-between ${borderClass}`}
      >
        <Text
          className={`text-[14px] ${
            displayValue ? "text-ink" : "text-[#94A3B8]"
          }`}
        >
          {displayValue || placeholder}
        </Text>
        <Feather name="calendar" size={16} color="#64748B" />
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
                value={initialPickerDate}
                mode="date"
                display="spinner"
                maximumDate={maximumDate}
                minimumDate={minimumDate}
                onChange={(_event, selectedDate) => {
                  if (selectedDate) onChange(toISODate(selectedDate));
                }}
              />
            </View>
          </View>
        </Modal>
      )}
    </View>
  );
}
