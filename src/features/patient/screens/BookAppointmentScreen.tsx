import { Feather } from "@expo/vector-icons";
import { router, useLocalSearchParams } from "expo-router";
import { useState } from "react";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { WeekDatePicker } from "../../../components/domain/week-date-picker";
import { ScreenHeader } from "../../../components/layout/screen-header";
import { Avatar } from "../../../components/ui/avatar";
import { Button } from "../../../components/ui/button";
import {
  addAppointment,
  getAppointment,
  parseISODate,
  rescheduleAppointment,
  SessionType,
  toISODate,
} from "../appointments";
import { getDoctor } from "../doctors";

const TIME_SLOTS = [
  "09:00 AM",
  "10:00 AM",
  "11:00 AM",
  "01:00 PM",
  "02:00 PM",
  "03:00 PM",
];

interface SessionOption {
  value: SessionType;
  title: string;
  subtitle: string;
  icon: keyof typeof Feather.glyphMap;
}

const SESSION_OPTIONS: SessionOption[] = [
  { value: "online", title: "Online", subtitle: "Video Call", icon: "video" },
  { value: "in-person", title: "In-Person", subtitle: "Clinic Visit", icon: "user" },
];

export function PatientBookAppointmentScreen() {
  const params = useLocalSearchParams<{
    doctorId?: string;
    appointmentId?: string;
  }>();

  const existing = getAppointment(params.appointmentId);
  const isReschedule = !!existing;
  const doctor = getDoctor(params.doctorId ?? existing?.doctorId);

  const [selectedDate, setSelectedDate] = useState<Date>(
    existing ? parseISODate(existing.date) : new Date(),
  );
  const [selectedTime, setSelectedTime] = useState<string | null>(
    existing?.time ?? null,
  );
  const [sessionType, setSessionType] = useState<SessionType>(
    existing?.sessionType ?? "online",
  );

  const canContinue = !!doctor && !!selectedTime;

  const handleContinue = () => {
    if (!doctor || !selectedTime) return;
    const date = toISODate(selectedDate);

    if (existing) {
      rescheduleAppointment(existing.id, {
        date,
        time: selectedTime,
        sessionType,
      });
      router.replace({
        pathname: "/patient/appointment-confirmed",
        params: { id: existing.id, mode: "rescheduled" },
      });
      return;
    }

    const id = addAppointment({
      doctorId: doctor.id,
      doctorName: doctor.name,
      doctorSpecialty: doctor.specialty,
      doctorInitials: doctor.initials,
      date,
      time: selectedTime,
      sessionType,
    });
    router.replace({
      pathname: "/patient/appointment-confirmed",
      params: { id },
    });
  };

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader title={isReschedule ? "Reschedule" : "Book Appointment"} />

      {!doctor ? (
        <View className="flex-1 items-center justify-center px-8">
          <Text className="text-[14px] text-ink-muted text-center">
            We couldn't find that doctor. Please go back and pick a provider.
          </Text>
        </View>
      ) : (
        <>
          <ScrollView
            className="flex-1"
            contentContainerClassName="px-5 pt-1 pb-6"
            showsVerticalScrollIndicator={false}
          >
            {/* Doctor card */}
            <View className="flex-row items-center p-4 rounded-2xl bg-brand/5 mb-5">
              <Avatar size={56} initials={doctor.initials} />
              <View className="flex-1 ml-3">
                <Text className="text-[15px] font-semibold text-ink">
                  {doctor.name}
                </Text>
                <Text className="text-[12px] text-ink-muted mt-0.5">
                  {doctor.specialty}
                </Text>
                <View className="flex-row items-center mt-1">
                  <Feather name="star" size={12} color="#F59E0B" />
                  <Text className="text-[12px] text-ink ml-1">
                    {doctor.rating.toFixed(1)} ({doctor.reviews} reviews)
                  </Text>
                </View>
                <Text className="text-[12px] text-ink-muted mt-0.5">
                  {doctor.experienceYears} years experience
                </Text>
              </View>
            </View>

            {/* Select Date */}
            <Text className="text-[15px] font-semibold text-ink mb-3">
              Select Date
            </Text>
            <View className="mb-6">
              <WeekDatePicker
                selected={selectedDate}
                onSelect={setSelectedDate}
                minDate={new Date()}
              />
            </View>

            {/* Select Time */}
            <Text className="text-[15px] font-semibold text-ink mb-3">
              Select Time
            </Text>
            <View className="flex-row flex-wrap -mx-1 mb-6">
              {TIME_SLOTS.map((slot) => {
                const active = slot === selectedTime;
                return (
                  <View key={slot} className="w-1/3 px-1 mb-2">
                    <TouchableOpacity
                      activeOpacity={0.7}
                      onPress={() => setSelectedTime(slot)}
                      className={`h-11 rounded-lg border items-center justify-center ${
                        active
                          ? "bg-brand border-brand"
                          : "bg-white border-hairline"
                      }`}
                    >
                      <Text
                        className={`text-[13px] font-medium ${
                          active ? "text-white" : "text-ink"
                        }`}
                      >
                        {slot}
                      </Text>
                    </TouchableOpacity>
                  </View>
                );
              })}
            </View>

            {/* Session Type */}
            <Text className="text-[15px] font-semibold text-ink mb-3">
              Session Type
            </Text>
            <View className="flex-row gap-3">
              {SESSION_OPTIONS.map((opt) => {
                const active = opt.value === sessionType;
                return (
                  <TouchableOpacity
                    key={opt.value}
                    activeOpacity={0.7}
                    onPress={() => setSessionType(opt.value)}
                    className={`flex-1 flex-row items-center p-3 rounded-xl border ${
                      active ? "border-brand bg-brand/5" : "border-hairline bg-white"
                    }`}
                  >
                    <View
                      className={`w-9 h-9 rounded-lg items-center justify-center ${
                        active ? "bg-brand" : "bg-surface"
                      }`}
                    >
                      <Feather
                        name={opt.icon}
                        size={18}
                        color={active ? "#FFFFFF" : "#64748B"}
                      />
                    </View>
                    <View className="ml-2.5">
                      <Text className="text-[13px] font-semibold text-ink">
                        {opt.title}
                      </Text>
                      <Text className="text-[11px] text-ink-muted">
                        {opt.subtitle}
                      </Text>
                    </View>
                  </TouchableOpacity>
                );
              })}
            </View>
          </ScrollView>

          <View className="px-5 pb-4 pt-2">
            <Button
              label={isReschedule ? "Confirm Reschedule" : "Continue"}
              disabled={!canContinue}
              onPress={handleContinue}
            />
          </View>
        </>
      )}
    </SafeAreaView>
  );
}