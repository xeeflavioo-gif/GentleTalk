import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { LogoutButton } from "../../../components/auth/logout-button";
import { VerificationCenterCard } from "../../../components/domain/verification-center-card";
import { goBack } from "../../_shared/navigation";
import { useVerificationStatus } from "../verification-status";

// Status → the screen the Verification Center card should open.
const VERIFICATION_ROUTE = {
  unverified: "/doctor/verify-identity",
  pending: "/doctor/verification-pending",
  verified: "/doctor/verified",
} as const;

interface ResourceItemProps {
  icon: keyof typeof Feather.glyphMap;
  iconTint: "blue" | "green" | "purple" | "amber" | "rose";
  title: string;
  description: string;
  onPress?: () => void;
}

const tintStyles = {
  blue: { bg: "bg-brand/10", color: "#2563EB" },
  green: { bg: "bg-emerald-100", color: "#10B981" },
  purple: { bg: "bg-violet-100", color: "#7C3AED" },
  amber: { bg: "bg-amber-100", color: "#F59E0B" },
  rose: { bg: "bg-rose-100", color: "#E11D48" },
};

function ResourceItem({
  icon,
  iconTint,
  title,
  description,
  onPress,
}: ResourceItemProps) {
  const tint = tintStyles[iconTint];
  return (
    <TouchableOpacity
      onPress={onPress}
      activeOpacity={0.7}
      className="flex-row items-center p-4 rounded-2xl border border-hairline bg-white mb-3"
    >
      <View
        className={`w-11 h-11 rounded-xl items-center justify-center ${tint.bg}`}
      >
        <Feather name={icon} size={20} color={tint.color} />
      </View>
      <View className="flex-1 ml-3">
        <Text className="text-[15px] font-semibold text-ink">{title}</Text>
        <Text className="text-[12px] text-ink-muted mt-0.5">{description}</Text>
      </View>
      <Feather name="chevron-right" size={20} color="#94A3B8" />
    </TouchableOpacity>
  );
}

export function DoctorMoreScreen() {
  const verification = useVerificationStatus();

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top"]}>
      {/* Header */}
      <View className="flex-row items-center px-5 pt-2 pb-3">
        <TouchableOpacity
          onPress={goBack}
          hitSlop={12}
          className="p-1 mr-2"
        >
          <Feather name="arrow-left" size={22} color="#0F172A" />
        </TouchableOpacity>
        <Text className="text-[18px] font-semibold text-ink">
          Tools & Resources
        </Text>
      </View>

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-5 pt-3 pb-6"
        showsVerticalScrollIndicator={false}
      >
        {/* Verification Center — reflects the doctor's current status */}
        <VerificationCenterCard
          status={verification}
          onPress={() =>
            router.push(VERIFICATION_ROUTE[verification] as never)
          }
        />

        <Text className="text-[13px] font-semibold text-ink-muted mb-3">
          RESOURCES
        </Text>
        <ResourceItem
          icon="clipboard"
          iconTint="blue"
          title="Assessments"
          description="Psychological tests & forms"
        />
        <ResourceItem
          icon="check-square"
          iconTint="green"
          title="Treatment Plans"
          description="Create & manage plans"
        />
        <ResourceItem
          icon="edit-3"
          iconTint="purple"
          title="Therapy Notes"
          description="SOAP notes & templates"
        />
        <ResourceItem
          icon="book-open"
          iconTint="amber"
          title="Guides & Resources"
          description="Articles & references"
        />
        <ResourceItem
          icon="zap"
          iconTint="rose"
          title="Mindful Tools"
          description="Exercises for therapy"
        />
        <ResourceItem
          icon="folder"
          iconTint="green"
          title="Activity Library"
          description="Worksheets & activities"
          onPress={() => router.push("/doctor/reports" as never)}
        />

        {/* Account */}
        <Text className="text-[13px] font-semibold text-ink-muted mt-4 mb-3">
          ACCOUNT
        </Text>
        <LogoutButton />
      </ScrollView>
    </SafeAreaView>
  );
}
