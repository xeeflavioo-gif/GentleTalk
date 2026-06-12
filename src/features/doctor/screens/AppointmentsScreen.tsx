import { Feather } from "@expo/vector-icons";
import { useState } from "react";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { AppointmentCard } from "../../../components/domain/appointment-card";
import { AppHeader } from "../../../components/layout/app-header";
import { SegmentedControl } from "../../../components/ui/segmented-control";

type ViewMode = "day" | "week" | "month";

type DateCellProps = {
  date: number;
  label: string;
  selected: boolean;
  isToday: boolean;
  onPress: () => void;
};

const DAY_LABELS = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"] as const;

const monthYearFormatter = new Intl.DateTimeFormat("en-US", {
  month: "long",
  year: "numeric",
});

function startOfWeek(d: Date): Date {
  const result = new Date(d.getFullYear(), d.getMonth(), d.getDate());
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

function DateCell({ date, label, selected, isToday, onPress }: DateCellProps) {
  // Today gets a brand-coloured ring when it isn't the active selection, so
  // the current day stays visible after the user picks another date.
  const circleClass = selected
    ? "bg-brand"
    : isToday
      ? "border border-brand"
      : "";

  return (
    <TouchableOpacity
      onPress={onPress}
      activeOpacity={0.7}
      className="items-center flex-1"
    >
      <Text
        className={`text-[12px] mb-1.5 ${
          selected ? "text-brand font-medium" : "text-ink-muted"
        }`}
      >
        {label}
      </Text>
      <View
        style={{ width: 36, height: 36, borderRadius: 18 }}
        className={`items-center justify-center ${circleClass}`}
      >
        <Text
          className={`text-[14px] font-semibold ${
            selected
              ? "text-white"
              : isToday
                ? "text-brand rounded-full"
                : "text-ink"
          }`}
        >
          {date}
        </Text>
      </View>
    </TouchableOpacity>
  );
}

export function DoctorAppointmentsScreen() {
  const today = new Date();
  const [weekStart, setWeekStart] = useState(() => startOfWeek(today));
  const [selectedDate, setSelectedDate] = useState<Date>(() => today);
  const [view, setView] = useState<ViewMode>("day");

  const weekDays = Array.from({ length: 7 }, (_, i) => addDays(weekStart, i));
  // Label off the midweek day so a week spanning two months shows the
  // dominant one rather than always the Sunday's month.
  const monthLabel = monthYearFormatter.format(weekDays[3]);

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top"]}>
      <AppHeader title="Appointments" />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-5 pt-3 pb-6"
        showsVerticalScrollIndicator={false}
      >
        {/* Month nav */}
        <View className="flex-row items-center justify-between mb-3">
          <TouchableOpacity
            hitSlop={8}
            className="p-1"
            onPress={() => setWeekStart((w) => addDays(w, -7))}
          >
            <Feather name="chevron-left" size={20} color="#0F172A" />
          </TouchableOpacity>
          <Text className="text-[15px] font-semibold text-ink">
            {monthLabel}
          </Text>
          <View className="flex-row items-center">
            <TouchableOpacity
              hitSlop={8}
              className="p-1"
              onPress={() => setWeekStart((w) => addDays(w, 7))}
            >
              <Feather name="chevron-right" size={20} color="#0F172A" />
            </TouchableOpacity>
            <TouchableOpacity hitSlop={8} className="p-1 ml-1">
              <Feather name="settings" size={18} color="#0F172A" />
            </TouchableOpacity>
          </View>
        </View>

        {/* Day strip */}
        <View className="flex-row mb-5">
          {weekDays.map((d) => (
            <DateCell
              key={d.toISOString()}
              date={d.getDate()}
              label={DAY_LABELS[d.getDay()]}
              selected={isSameDay(d, selectedDate)}
              isToday={isSameDay(d, today)}
              onPress={() => setSelectedDate(d)}
            />
          ))}
        </View>

        {/* View toggle + New Appointment */}
        <View className="flex-row items-center mb-5">
          <View className="flex-1 mr-3">
            <SegmentedControl<ViewMode>
              options={[
                { value: "day", label: "Day" },
                { value: "week", label: "Week" },
                { value: "month", label: "Month" },
              ]}
              value={view}
              onChange={setView}
            />
          </View>
          <TouchableOpacity
            activeOpacity={0.85}
            className="flex-row items-center bg-brand h-10 px-4 rounded-full"
          >
            <Feather name="plus" size={16} color="#FFFFFF" />
            <Text className="text-white text-[13px] font-semibold ml-1">
              New Appointment
            </Text>
          </TouchableOpacity>
        </View>

        {/* Appointment list */}
        <AppointmentCard
          time="09:00 AM"
          duration="45 min"
          patientName="John Dela Cruz"
          sessionType="Initial Consultation"
          status="confirmed"
          avatarInitials="JD"
        />
        <AppointmentCard
          time="10:30 AM"
          duration="30 min"
          patientName="Maria Garcia"
          sessionType="Follow-up Session"
          status="confirmed"
          avatarInitials="MG"
        />
        <AppointmentCard
          time="01:00 PM"
          duration="60 min"
          patientName="Kevin Reyes"
          sessionType="Therapy Session"
          status="pending"
          avatarInitials="KR"
        />
        <AppointmentCard
          time="03:30 PM"
          duration="45 min"
          patientName="Michelle Tan"
          sessionType="Counseling"
          status="confirmed"
          avatarInitials="MT"
        />
      </ScrollView>
    </SafeAreaView>
  );
}
