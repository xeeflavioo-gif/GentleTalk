import { Feather } from "@expo/vector-icons";
import { useState } from "react";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { goBack } from "../../_shared/navigation";
import { Avatar } from "../../../components/ui/avatar";
import { Badge } from "../../../components/ui/badge";
import { SegmentedControl } from "../../../components/ui/segmented-control";

type ProfileTab = "overview" | "sessions" | "notes" | "files";

interface ContactRowProps {
  icon: keyof typeof Feather.glyphMap;
  text: string;
}

function ContactRow({ icon, text }: ContactRowProps) {
  return (
    <View className="flex-row items-center mb-2">
      <Feather name={icon} size={14} color="#64748B" />
      <Text className="text-[13px] text-ink-muted ml-2">{text}</Text>
    </View>
  );
}

interface SectionCardProps {
  title: string;
  trailing?: React.ReactNode;
  children: React.ReactNode;
}

function SectionCard({ title, trailing, children }: SectionCardProps) {
  return (
    <View className="p-4 rounded-2xl border border-hairline bg-white mb-3">
      <View className="flex-row items-center justify-between mb-2">
        <Text className="text-[14px] font-semibold text-ink">{title}</Text>
        {trailing}
      </View>
      {children}
    </View>
  );
}

interface DetailRowProps {
  icon: keyof typeof Feather.glyphMap;
  text: string;
}

function DetailRow({ icon, text }: DetailRowProps) {
  return (
    <View className="flex-row items-center mt-1">
      <Feather name={icon} size={12} color="#64748B" />
      <Text className="text-[12px] text-ink-muted ml-1.5">{text}</Text>
    </View>
  );
}

export function DoctorPatientProfileScreen() {
  const [tab, setTab] = useState<ProfileTab>("overview");

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top"]}>
      {/* Header */}
      <View className="flex-row items-center justify-between px-5 pt-2 pb-3">
        <TouchableOpacity
          onPress={goBack}
          hitSlop={12}
          className="p-1"
        >
          <Feather name="arrow-left" size={22} color="#0F172A" />
        </TouchableOpacity>
        <Text className="text-[18px] font-semibold text-ink">
          Patient Profile
        </Text>
        <TouchableOpacity hitSlop={12} className="p-1">
          <Feather name="more-vertical" size={20} color="#0F172A" />
        </TouchableOpacity>
      </View>

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-5 pt-1 pb-6"
        showsVerticalScrollIndicator={false}
      >
        {/* Identity */}
        <View className="flex-row items-center mb-5">
          <Avatar size={64} initials="JD" />
          <View className="flex-1 ml-3">
            <Text className="text-[18px] font-semibold text-ink">
              John Dela Cruz
            </Text>
            <Text className="text-[12px] text-ink-muted mt-0.5">
              24 years old  ·  Male
            </Text>
            <View className="flex-row items-center mt-1">
              <View className="w-2 h-2 rounded-full bg-emerald-500 mr-1.5" />
              <Text className="text-[12px] text-ink-muted">PH</Text>
            </View>
          </View>
          <Badge label="Active" variant="info" />
        </View>

        {/* Contact info */}
        <View className="mb-5">
          <ContactRow icon="phone" text="0917 123 4567" />
          <ContactRow icon="mail" text="john.delacruz@email.com" />
          <ContactRow icon="map-pin" text="Manila, Philippines" />
        </View>

        {/* Tabs */}
        <View className="mb-4">
          <SegmentedControl<ProfileTab>
            variant="pill"
            options={[
              { value: "overview", label: "Overview" },
              { value: "sessions", label: "Sessions" },
              { value: "notes", label: "Notes" },
              { value: "files", label: "Files" },
            ]}
            value={tab}
            onChange={setTab}
          />
        </View>

        {tab === "overview" && (
          <>
            <SectionCard
              title="Summary"
              trailing={
                <TouchableOpacity hitSlop={6}>
                  <Text className="text-[12px] font-medium text-brand">
                    View More
                  </Text>
                </TouchableOpacity>
              }
            >
              <Text className="text-[13px] leading-[20px] text-ink-muted">
                Experiencing anxiety and stress related to work and personal
                life.
              </Text>
            </SectionCard>

            <SectionCard title="Last Session">
              <DetailRow icon="calendar" text="May 14, 2025  ·  09:00 AM" />
              <DetailRow icon="clipboard" text="Follow-up Session" />
              <DetailRow icon="user" text="Dr. Maria Santos" />
            </SectionCard>

            <SectionCard
              title="Next Appointment"
              trailing={<Badge label="Confirmed" variant="confirmed" />}
            >
              <DetailRow icon="calendar" text="May 21, 2025  ·  09:00 AM" />
              <DetailRow icon="clipboard" text="Therapy Session" />
            </SectionCard>
          </>
        )}

        {tab === "sessions" && (
          <SectionCard title="Sessions">
            <Text className="text-[13px] text-ink-muted">
              Session history will appear here.
            </Text>
          </SectionCard>
        )}
        {tab === "notes" && (
          <SectionCard title="Notes">
            <Text className="text-[13px] text-ink-muted">
              SOAP notes and templates will appear here.
            </Text>
          </SectionCard>
        )}
        {tab === "files" && (
          <SectionCard title="Files">
            <Text className="text-[13px] text-ink-muted">
              Uploaded files and documents will appear here.
            </Text>
          </SectionCard>
        )}
      </ScrollView>
    </SafeAreaView>
  );
}
