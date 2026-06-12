import { Feather } from "@expo/vector-icons";
import { router, useLocalSearchParams } from "expo-router";
import { Alert, ScrollView, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { ScreenHeader } from "../../../components/layout/screen-header";
import { Avatar } from "../../../components/ui/avatar";
import { Button } from "../../../components/ui/button";
import {
  formatLongDate,
  getAppointment,
  SESSION_LABEL,
} from "../appointments";

// Brand-tinted calendar illustration with a success check, standing in for
// the Figma confirmation art.
function ConfirmIllustration() {
  return (
    <View className="w-28 h-28 items-center justify-center">
      <View className="w-24 h-24 rounded-2xl bg-brand/10 items-center justify-center">
        <Feather name="calendar" size={52} color="#2563EB" />
      </View>
      <View className="absolute -bottom-1 -right-1 w-9 h-9 rounded-full bg-white items-center justify-center">
        <View className="w-8 h-8 rounded-full bg-brand items-center justify-center">
          <Feather name="check" size={18} color="#FFFFFF" />
        </View>
      </View>
    </View>
  );
}

interface DetailRowProps {
  icon: keyof typeof Feather.glyphMap;
  text: string;
}

function DetailRow({ icon, text }: DetailRowProps) {
  return (
    <View className="flex-row items-center mt-2">
      <Feather name={icon} size={15} color="#64748B" />
      <Text className="text-[13px] text-ink ml-2">{text}</Text>
    </View>
  );
}

export function PatientAppointmentConfirmedScreen() {
  const params = useLocalSearchParams<{ id?: string; mode?: string }>();
  const appt = getAppointment(params.id);
  const mode = params.mode;
  const isDetails = mode === "details";

  const heading = isDetails
    ? "Your Appointment"
    : mode === "rescheduled"
      ? "Appointment Rescheduled!"
      : "Appointment Confirmed!";
  const subtitle = isDetails
    ? "Here are your session details."
    : "You're all set. We'll remind you\nbefore your session.";

  if (!appt) {
    return (
      <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
        <ScreenHeader title="Appointment Details" />
        <View className="flex-1 items-center justify-center px-8">
          <Text className="text-[14px] text-ink-muted text-center">
            This appointment is no longer available.
          </Text>
        </View>
      </SafeAreaView>
    );
  }

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader title="Appointment Details" />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-6 pt-4 pb-6 items-center"
        showsVerticalScrollIndicator={false}
      >
        <ConfirmIllustration />

        <Text className="mt-6 text-[20px] font-semibold text-ink text-center">
          {heading}
        </Text>
        <Text className="mt-2 text-[14px] leading-[22px] text-ink-muted text-center">
          {subtitle}
        </Text>

        {/* Summary card */}
        <View className="w-full mt-6 p-4 rounded-2xl bg-brand/5">
          <View className="flex-row items-center">
            <Avatar size={48} initials={appt.doctorInitials} />
            <View className="ml-3">
              <Text className="text-[15px] font-semibold text-ink">
                {appt.doctorName}
              </Text>
              <Text className="text-[12px] text-ink-muted mt-0.5">
                {appt.doctorSpecialty}
              </Text>
            </View>
          </View>
          <View className="mt-3 pt-3 border-t border-brand/10">
            <DetailRow icon="calendar" text={formatLongDate(appt.date)} />
            <DetailRow icon="clock" text={appt.time} />
            <DetailRow icon="video" text={SESSION_LABEL[appt.sessionType]} />
          </View>
        </View>
      </ScrollView>

      <View className="px-6 pb-4 pt-2">
        <Button
          label="Add to Calendar"
          variant="outline"
          onPress={() =>
            Alert.alert(
              "Add to Calendar",
              "Calendar sync will be available once accounts are connected.",
            )
          }
        />
        <View className="mt-3">
          <Button
            label="View My Appointments"
            onPress={() => router.replace("/patient/appointments")}
          />
        </View>
      </View>
    </SafeAreaView>
  );
}