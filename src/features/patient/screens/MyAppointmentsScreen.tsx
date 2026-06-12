import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { useState } from "react";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { Avatar } from "../../../components/ui/avatar";
import { Badge } from "../../../components/ui/badge";
import { Button } from "../../../components/ui/button";
import {
  Appointment,
  formatLongDate,
  SESSION_LABEL,
  useAppointments,
} from "../appointments";

type Tab = "upcoming" | "past";

function AppointmentListCard({ appt }: { appt: Appointment }) {
  const isUpcoming = appt.status === "upcoming";
  const sessionIcon = appt.sessionType === "online" ? "video" : "map-pin";

  return (
    <TouchableOpacity
      activeOpacity={0.7}
      onPress={() =>
        router.push({
          pathname: "/patient/appointment-confirmed",
          params: { id: appt.id, mode: "details" },
        })
      }
      className="p-4 rounded-2xl border border-hairline bg-white mb-3"
    >
      {/* Header */}
      <View className="flex-row items-center">
        <Avatar size={52} initials={appt.doctorInitials} />
        <View className="flex-1 ml-3">
          <Text className="text-[15px] font-semibold text-ink">
            {appt.doctorName}
          </Text>
          <Text className="text-[12px] text-ink-muted mt-0.5">
            {appt.doctorSpecialty}
          </Text>
        </View>
        <Badge
          label={isUpcoming ? "Upcoming" : appt.status === "cancelled" ? "Cancelled" : "Completed"}
          variant={isUpcoming ? "info" : appt.status === "cancelled" ? "cancelled" : "neutral"}
        />
      </View>

      {/* Details */}
      <View className="mt-3">
        <View className="flex-row items-center">
          <Feather name="calendar" size={14} color="#64748B" />
          <Text className="text-[13px] text-ink ml-2">
            {formatLongDate(appt.date)} · {appt.time}
          </Text>
        </View>
        <View className="flex-row items-center mt-1.5">
          <Feather name={sessionIcon} size={14} color="#64748B" />
          <Text className="text-[13px] text-ink ml-2">
            {SESSION_LABEL[appt.sessionType]}
          </Text>
        </View>
      </View>

      {/* Action */}
      <View className="flex-row justify-end mt-3">
        {isUpcoming ? (
          <Button
            label="Reschedule"
            size="sm"
            fullWidth={false}
            onPress={() =>
              router.push({
                pathname: "/patient/book-appointment",
                params: { appointmentId: appt.id, doctorId: appt.doctorId },
              })
            }
          />
        ) : (
          <Button
            label="Book Again"
            size="sm"
            variant="outline"
            fullWidth={false}
            onPress={() =>
              router.push({
                pathname: "/patient/book-appointment",
                params: { doctorId: appt.doctorId },
              })
            }
          />
        )}
      </View>
    </TouchableOpacity>
  );
}

function SupportCard() {
  return (
    <View className="flex-row items-center p-4 rounded-2xl bg-brand/10 mt-2">
      <View className="flex-1 pr-2">
        <Text className="text-[14px] font-semibold text-ink">Need help?</Text>
        <Text className="text-[12px] text-ink-muted mt-0.5 mb-3">
          Contact our support team.
        </Text>
        <Button label="Contact Support" size="sm" fullWidth={false} />
      </View>
      <View className="w-14 h-14 rounded-full bg-white items-center justify-center">
        <Feather name="headphones" size={26} color="#2563EB" />
      </View>
    </View>
  );
}

export function PatientMyAppointmentsScreen() {
  const appointments = useAppointments();
  const [tab, setTab] = useState<Tab>("upcoming");

  const visible = appointments.filter((a) =>
    tab === "upcoming" ? a.status === "upcoming" : a.status !== "upcoming",
  );

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top"]}>
      {/* Header */}
      <View className="flex-row items-center justify-between px-5 pt-2 pb-3">
        <Text className="text-[18px] font-semibold text-ink">
          My Appointments
        </Text>
        <TouchableOpacity
          activeOpacity={0.85}
          onPress={() => router.push("/patient/find-doctor")}
          className="flex-row items-center bg-brand h-9 px-3 rounded-full"
        >
          <Feather name="plus" size={16} color="#FFFFFF" />
          <Text className="text-white text-[13px] font-semibold ml-1">Book</Text>
        </TouchableOpacity>
      </View>

      {/* Upcoming / Past toggle */}
      <View className="px-5 pb-3">
        <View className="flex-row p-1 rounded-full bg-surface">
          {(["upcoming", "past"] as Tab[]).map((t) => {
            const active = t === tab;
            return (
              <TouchableOpacity
                key={t}
                activeOpacity={0.7}
                onPress={() => setTab(t)}
                className={`flex-1 py-2 rounded-full items-center ${
                  active ? "bg-brand" : ""
                }`}
              >
                <Text
                  className={`text-[13px] font-semibold ${
                    active ? "text-white" : "text-ink-muted"
                  }`}
                >
                  {t === "upcoming" ? "Upcoming" : "Past"}
                </Text>
              </TouchableOpacity>
            );
          })}
        </View>
      </View>

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-5 pb-6"
        showsVerticalScrollIndicator={false}
      >
        {visible.length === 0 ? (
          <View className="items-center py-12">
            <View className="w-16 h-16 rounded-2xl bg-brand/10 items-center justify-center mb-4">
              <Feather name="calendar" size={30} color="#2563EB" />
            </View>
            <Text className="text-[14px] text-ink-muted text-center">
              {tab === "upcoming"
                ? "No upcoming appointments. Book one to get started."
                : "No past appointments yet."}
            </Text>
          </View>
        ) : (
          visible.map((a) => <AppointmentListCard key={a.id} appt={a} />)
        )}

        <SupportCard />
      </ScrollView>
    </SafeAreaView>
  );
}