import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { Avatar } from "../../components/ui/avatar";
import { BulletList } from "../../components/ui/bullet-list";
import { Button } from "../../components/ui/button";
import { useVerificationStatus } from "../../features/doctor/verification-status";

// Once documents are in, the verification entry should lead to the progress /
// result screen rather than back into the upload form.
const VERIFICATION_ROUTE = {
  unverified: "/doctor/verify-identity",
  pending: "/doctor/verification-pending",
  verified: "/doctor/verified",
} as const;

interface QuickActionProps {
  icon: keyof typeof Feather.glyphMap;
  label: string;
  onPress?: () => void;
}

function QuickAction({ icon, label, onPress }: QuickActionProps) {
  return (
    <TouchableOpacity
      onPress={onPress}
      activeOpacity={0.7}
      className="flex-1 items-center p-3 rounded-xl border border-hairline bg-white"
    >
      <View className="w-10 h-10 rounded-full bg-brand/10 items-center justify-center mb-1.5">
        <Feather name={icon} size={18} color="#2563EB" />
      </View>
      <Text className="text-[11px] text-center text-ink font-medium">{label}</Text>
    </TouchableOpacity>
  );
}

export default function DoctorWelcome() {
  const status = useVerificationStatus();
  const submitted = status !== "unverified";

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top"]}>
      <ScrollView
        className="flex-1"
        contentContainerClassName="px-5 pt-3 pb-6"
        showsVerticalScrollIndicator={false}
      >
        {/* Welcome header */}
        <View className="flex-row items-center mb-5">
          <Avatar size={48} initials="JD" />
          <View className="ml-3 flex-1">
            <Text className="text-[18px] font-semibold text-ink">
              Welcome, Dr. Juan!
            </Text>
            <Text className="text-[12px] text-ink-muted">
              Let's get your profile verified and start helping patients.
            </Text>
          </View>
        </View>

        {/* Verify Doctor Account callout */}
        <View className="p-4 rounded-xl border border-brand/20 bg-brand/5 mb-5">
          <View className="flex-row items-center mb-2">
            <View className="w-7 h-7 rounded-full bg-brand items-center justify-center mr-2">
              <Feather name="shield" size={14} color="#FFFFFF" />
            </View>
            <Text className="text-[15px] font-semibold text-ink">
              Verify Your Doctor Account
            </Text>
          </View>
          <Text className="text-[13px] leading-[20px] text-ink-muted mb-3">
            To provide a safe and trusted experience, please complete the
            following requirements.
          </Text>
          <Text className="text-[13px] font-semibold text-ink mb-2">
            Here's what you need to get verified:
          </Text>
          <BulletList
            items={["PRC ID", "Selfie (Documented ID)", "Specialty Certificate", "Certificate of Training"]}
            icon="check-circle"
            iconColor="#10B981"
            className="mb-3"
          />
          <Text className="text-[12px] leading-[18px] text-ink-muted mb-3">
            Our team will review your documents and notify you within 24-48
            hours via email once your account is fully verified and ready.
          </Text>
          <Button
            label={
              submitted ? "View Verification Progress" : "Go to Verification Center"
            }
            size="md"
            onPress={() => router.push(VERIFICATION_ROUTE[status])}
          />
        </View>

        {/* Quick Actions */}
        <Text className="text-[14px] font-semibold text-ink mb-3">
          Quick Actions
        </Text>
        <View className="flex-row gap-2">
          <QuickAction icon="calendar" label="My Schedule" />
          <QuickAction icon="clipboard" label="Appointments" />
          <QuickAction icon="users" label="Patients" />
          <QuickAction icon="message-square" label="Messages" />
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
