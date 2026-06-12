import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { UpcomingAppointmentCard } from "../../../components/domain/upcoming-appointment-card";
import { AppHeader } from "../../../components/layout/app-header";
import { Button } from "../../../components/ui/button";
import { QuickActionTile } from "../../../components/ui/quick-action-tile";
import { formatLongDate, useAppointments } from "../appointments";

// Hero illustration placeholder. Stands in for a real self-care illustration
// — composed from a brand-tinted circle, a heart icon, and a couple of
// decorative leaf/dot accents to approximate the Figma art.
function CheckInIllustration() {
  return (
    <View className="w-[120px] h-[120px] items-center justify-center">
      {/* Decorative leaves + dots */}
      <View className="absolute -top-1 right-2 w-3 h-6 rounded-full bg-emerald-200 -rotate-12" />
      <View className="absolute bottom-2 -right-1 w-3 h-7 rounded-full bg-emerald-300 rotate-12" />
      <View className="absolute -bottom-1 right-6 w-2 h-5 rounded-full bg-emerald-200" />
      <View className="absolute top-2 right-1 w-1.5 h-1.5 rounded-full bg-brand/30" />
      <View className="absolute top-6 right-8 w-1 h-1 rounded-full bg-brand/40" />

      {/* Figure: brand-tinted bust silhouette with heart overlay */}
      <View className="w-[88px] h-[88px] rounded-full bg-brand/20 items-center justify-center">
        <Feather name="user" size={44} color="#1D4ED8" />
      </View>
      <View className="absolute -bottom-1 left-2 w-8 h-8 rounded-full bg-white items-center justify-center">
        <Feather name="heart" size={18} color="#2563EB" />
      </View>
    </View>
  );
}

export function PatientDashboardScreen() {
  const appointments = useAppointments();
  const nextAppointment = appointments.find((a) => a.status === "upcoming");

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top"]}>
      <AppHeader title="" />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-5 pt-1 pb-6"
        showsVerticalScrollIndicator={false}
      >
        {/* Greeting */}
        <Text className="text-[24px] font-bold text-ink">
          Hello, Jenna 👋
        </Text>
        <Text className="text-[13px] text-ink-muted mt-1 mb-5">
          How are you feeling today?
        </Text>

        {/* Hero "Check in" card */}
        <View className="flex-row items-center p-4 rounded-2xl bg-brand/10 mb-6">
          <View className="flex-1 pr-2">
            <Text className="text-[15px] font-semibold text-ink leading-[22px]">
              Take care of your mind like you take{"\n"}care of your heart.
            </Text>
            <View className="mt-3 self-start">
              <Button label="Check in" size="sm" fullWidth={false} />
            </View>
          </View>
          <CheckInIllustration />
        </View>

        {/* Upcoming Appointment */}
        <Text className="text-[16px] font-semibold text-ink mb-3">
          Upcoming Appointment
        </Text>
        {nextAppointment ? (
          <UpcomingAppointmentCard
            doctorName={nextAppointment.doctorName}
            doctorRole={nextAppointment.doctorSpecialty}
            dateTime={`${formatLongDate(nextAppointment.date)}  ·  ${nextAppointment.time}`}
            avatarInitials={nextAppointment.doctorInitials}
            onViewDetails={() =>
              router.push({
                pathname: "/patient/appointment-confirmed",
                params: { id: nextAppointment.id, mode: "details" },
              })
            }
          />
        ) : (
          <TouchableOpacity
            activeOpacity={0.7}
            onPress={() => router.push("/patient/find-doctor")}
            className="flex-row items-center p-4 rounded-2xl border border-hairline bg-white"
          >
            <View className="w-11 h-11 rounded-xl bg-brand/10 items-center justify-center">
              <Feather name="calendar" size={20} color="#2563EB" />
            </View>
            <View className="flex-1 ml-3">
              <Text className="text-[14px] font-semibold text-ink">
                No upcoming appointments
              </Text>
              <Text className="text-[12px] text-ink-muted mt-0.5">
                Book a session with a provider.
              </Text>
            </View>
            <Feather name="chevron-right" size={20} color="#94A3B8" />
          </TouchableOpacity>
        )}

        {/* Quick Actions */}
        <Text className="text-[16px] font-semibold text-ink mt-6 mb-3">
          Quick Actions
        </Text>
        <View className="flex-row gap-3 mb-6">
          <QuickActionTile
            icon="calendar"
            label={"Book\nAppointment"}
            onPress={() => router.push("/patient/find-doctor")}
          />
          <QuickActionTile
            icon="sun"
            label={"Meditate"}
            onPress={() => router.push("/patient/meditation" as never)}
          />
          <QuickActionTile
            icon="check-circle"
            label={"Mood\nTracker"}
            onPress={() => router.push("/patient/mood-tracker" as never)}
          />
          <QuickActionTile
            icon="message-circle"
            label={"Gentle Talk\n(Chat)"}
            onPress={() => router.push("/patient/chat" as never)}
          />
        </View>

        {/* Recommended For You */}
        <View className="flex-row items-center justify-between mb-3">
          <Text className="text-[16px] font-semibold text-ink">
            Recommended For You
          </Text>
          <TouchableOpacity hitSlop={6}>
            <Text className="text-[13px] font-medium text-brand">View All</Text>
          </TouchableOpacity>
        </View>
        <View className="py-3" />
      </ScrollView>
    </SafeAreaView>
  );
}
