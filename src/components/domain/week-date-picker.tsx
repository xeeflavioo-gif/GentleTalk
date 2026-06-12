import { Feather } from "@expo/vector-icons";
import { Text, TouchableOpacity, View } from "react-native";

interface WeekDatePickerProps {
  selected: Date;
  onSelect: (date: Date) => void;
  // Dates strictly before this are disabled (e.g. today, so no past booking).
  minDate?: Date;
}

const DAY_LABELS = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"] as const;

const monthYearFormatter = new Intl.DateTimeFormat("en-US", {
  month: "long",
  year: "numeric",
});

function startOfDay(d: Date): Date {
  return new Date(d.getFullYear(), d.getMonth(), d.getDate());
}

function startOfWeek(d: Date): Date {
  const result = startOfDay(d);
  result.setDate(result.getDate() - result.getDay());
  return result;
}

function addDays(d: Date, days: number): Date {
  const result = new Date(d);
  result.setDate(result.getDate() + days);
  return result;
}

function isSameDay(a: Date, b: Date): boolean {
  return (
    a.getFullYear() === b.getFullYear() &&
    a.getMonth() === b.getMonth() &&
    a.getDate() === b.getDate()
  );
}

// Week-at-a-time date strip with month navigation. Mirrors the Figma "Select
// Date" control: chevrons step a week, the selected day is a filled circle.
export function WeekDatePicker({
  selected,
  onSelect,
  minDate,
}: WeekDatePickerProps) {
  const weekStart = startOfWeek(selected);
  const weekDays = Array.from({ length: 7 }, (_, i) => addDays(weekStart, i));
  const monthLabel = monthYearFormatter.format(weekDays[3]);
  const min = minDate ? startOfDay(minDate) : undefined;

  const shiftWeek = (delta: number) => onSelect(addDays(selected, delta * 7));

  return (
    <View>
      {/* Month nav */}
      <View className="flex-row items-center justify-between mb-3">
        <TouchableOpacity
          hitSlop={8}
          className="p-1"
          onPress={() => shiftWeek(-1)}
        >
          <Feather name="chevron-left" size={20} color="#0F172A" />
        </TouchableOpacity>
        <Text className="text-[15px] font-semibold text-ink">{monthLabel}</Text>
        <TouchableOpacity
          hitSlop={8}
          className="p-1"
          onPress={() => shiftWeek(1)}
        >
          <Feather name="chevron-right" size={20} color="#0F172A" />
        </TouchableOpacity>
      </View>

      {/* Day strip */}
      <View className="flex-row">
        {weekDays.map((d) => {
          const isSelected = isSameDay(d, selected);
          const isDisabled = !!min && d < min;
          return (
            <View key={d.toISOString()} className="items-center flex-1">
              <Text className="text-[12px] text-ink-muted mb-1.5">
                {DAY_LABELS[d.getDay()]}
              </Text>
              <TouchableOpacity
                disabled={isDisabled}
                activeOpacity={0.7}
                onPress={() => onSelect(d)}
                style={{ width: 40, height: 40, borderRadius: 20 }}
                className={`items-center justify-center ${
                  isSelected ? "bg-brand" : ""
                }`}
              >
                <Text
                  className={`text-[14px] font-semibold ${
                    isSelected
                      ? "text-white"
                      : isDisabled
                        ? "text-ink-muted/40"
                        : "text-ink"
                  }`}
                >
                  {d.getDate()}
                </Text>
              </TouchableOpacity>
            </View>
          );
        })}
      </View>
    </View>
  );
}