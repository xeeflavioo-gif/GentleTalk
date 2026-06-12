import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { AppointmentCard } from "../../../components/domain/appointment-card";
import { AppHeader } from "../../../components/layout/app-header";
import { StatCard } from "../../../components/ui/stat-card";

// Hero illustration placeholder. Replace with real artwork (expo-image)
// when assets are available. The shape + colors approximate the Figma art.
function HeroIllustration() {
  return (
    <View className="w-[120px] h-[110px] items-center justify-center">
      <View className="absolute -top-1 right-2 w-6 h-6 rounded-full bg-amber-200" />
      <View className="absolute -left-1 top-6 w-2 h-2 rounded-full bg-brand/30" />
      <View className="absolute right-3 bottom-4 w-1.5 h-1.5 rounded-full bg-brand/30" />
      <View className="flex-row items-end">
        <View className="w-14 h-20 rounded-t-3xl bg-brand/30 items-center justify-center mr-1">
          <Feather name="user" size={28} color="#1D4ED8" />
        </View>
        <View className="w-14 h-24 rounded-t-3xl bg-brand items-center justify-center">
          <Feather name="user" size={30} color="#FFFFFF" />
        </View>
      </View>
    </View>
  );
}

export function DoctorDashboardScreen() {
  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top"]}>
      <AppHeader title="Dashboard" />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-5 pt-2 pb-6"
        showsVerticalScrollIndicator={false}
      >
        {/* Greeting + illustration */}
        <View className="flex-row items-center mb-6">
          <View className="flex-1 pr-3">
            <Text className="text-[13px] text-ink-muted">Good morning,</Text>
            <Text className="text-[22px] font-bold text-ink mt-0.5">
              Dr. Maria Santos 👋
            </Text>
            <Text className="text-[12px] text-ink-muted mt-1.5">
              Have a productive day!
            </Text>
          </View>
          <HeroIllustration />
        </View>

        {/* Stats grid 2x2 */}
        <View className="flex-row gap-3 mb-3">
          <StatCard
            value={12}
            label={"Today's\nAppointments"}
            icon="calendar"
            tint="blue"
          />
          <StatCard
            value={8}
            label={"New\nPatients"}
            icon="user"
            tint="orange"
          />
        </View>
        <View className="flex-row gap-3 mb-7">
          <StatCard
            value={3}
            label={"Follow\nUps"}
            icon="user-plus"
            tint="green"
          />
          <StatCard
            value={5}
            label={"Unread\nMessages"}
            icon="mail"
            tint="red"
          />
        </View>

        {/* Today's Schedule */}
        <View className="flex-row items-center justify-between mb-3">
          <Text className="text-[16px] font-semibold text-ink">
            Today's Schedule
          </Text>
          <TouchableOpacity
            onPress={() => router.push("/doctor/appointments" as never)}
            hitSlop={8}
          >
            <Text className="text-[13px] font-medium text-brand">View All</Text>
          </TouchableOpacity>
        </View>

        <AppointmentCard
          variant="compact"
          time="09:00 AM"
          duration="30 min"
          patientName="John Dela Cruz"
          sessionType="Initial Consultation"
          status="confirmed"
          avatarInitials="JD"
        />
        <AppointmentCard
          variant="compact"
          time="10:30 AM"
          duration="30 min"
          patientName="Maria Garcia"
          sessionType="Follow-up Session"
          status="confirmed"
          avatarInitials="MG"
        />
        <AppointmentCard
          variant="compact"
          time="01:00 PM"
          duration="30 min"
          patientName="Kevin Reyes"
          sessionType="Therapy Session"
          status="pending"
          avatarInitials="KR"
        />
      </ScrollView>
    </SafeAreaView>
  );
}
