import { Feather } from "@expo/vector-icons";
import { Text, TouchableOpacity, View } from "react-native";
import type { VerificationStatus } from "../../features/doctor/verification-status";

interface VerificationCenterCardProps {
  status: VerificationStatus;
  onPress: () => void;
}

interface StatusConfig {
  icon: keyof typeof Feather.glyphMap;
  iconBg: string;
  iconColor: string;
  title: string;
  description: string;
  badgeLabel: string;
  badgeBg: string;
  badgeText: string;
  cta: string;
  // Step the progress tracker is currently on (1-indexed). 0 = no progress yet.
  progressStep: number;
}

const PROGRESS_STEPS = ["Submitted", "Under Review", "Verified"] as const;

const STATUS_CONFIG: Record<VerificationStatus, StatusConfig> = {
  unverified: {
    icon: "shield",
    iconBg: "bg-amber-100",
    iconColor: "#F59E0B",
    title: "Verification Center",
    description: "Verify your identity to start accepting patients.",
    badgeLabel: "Not Verified",
    badgeBg: "bg-amber-100",
    badgeText: "text-amber-700",
    cta: "Verify now",
    progressStep: 0,
  },
  pending: {
    icon: "clock",
    iconBg: "bg-brand/10",
    iconColor: "#2563EB",
    title: "Verification Center",
    description: "Your documents are under review. We'll notify you by email.",
    badgeLabel: "In Review",
    badgeBg: "bg-brand/10",
    badgeText: "text-brand",
    cta: "View progress",
    progressStep: 2,
  },
  verified: {
    icon: "shield",
    iconBg: "bg-emerald-100",
    iconColor: "#10B981",
    title: "Verification Center",
    description: "Your account is verified and active.",
    badgeLabel: "Verified",
    badgeBg: "bg-emerald-100",
    badgeText: "text-emerald-700",
    cta: "View details",
    progressStep: 3,
  },
};

// Horizontal 3-dot tracker: Submitted → Under Review → Verified. A dot is
// "done" once the current step passes it, and "active" on the current step.
function ProgressTracker({ currentStep }: { currentStep: number }) {
  return (
    <View className="flex-row items-start mt-4">
      {PROGRESS_STEPS.map((label, index) => {
        const stepNumber = index + 1;
        const done = currentStep > stepNumber;
        const active = currentStep === stepNumber;
        const isLast = index === PROGRESS_STEPS.length - 1;

        return (
          <View
            key={label}
            className={isLast ? "items-center" : "flex-1 flex-row items-start"}
          >
            <View className="items-center w-16">
              <View
                className={`w-6 h-6 rounded-full items-center justify-center ${
                  done || active ? "bg-brand" : "bg-hairline"
                }`}
              >
                {done ? (
                  <Feather name="check" size={13} color="#FFFFFF" />
                ) : (
                  <View
                    className={`w-2 h-2 rounded-full ${
                      active ? "bg-white" : "bg-ink-muted"
                    }`}
                  />
                )}
              </View>
              <Text
                className={`text-[10px] mt-1 text-center ${
                  done || active ? "text-brand font-medium" : "text-ink-muted"
                }`}
              >
                {label}
              </Text>
            </View>
            {!isLast && (
              <View
                className={`flex-1 h-px mt-3 -mx-2 ${
                  done ? "bg-brand" : "bg-hairline"
                }`}
              />
            )}
          </View>
        );
      })}
    </View>
  );
}

export function VerificationCenterCard({
  status,
  onPress,
}: VerificationCenterCardProps) {
  const config = STATUS_CONFIG[status];

  return (
    <TouchableOpacity
      onPress={onPress}
      activeOpacity={0.7}
      className="p-4 rounded-2xl border border-hairline bg-white mb-3"
    >
      {/* Header row */}
      <View className="flex-row items-center">
        <View
          className={`w-11 h-11 rounded-xl items-center justify-center ${config.iconBg}`}
        >
          <Feather name={config.icon} size={20} color={config.iconColor} />
        </View>
        <View className="flex-1 ml-3">
          <Text className="text-[15px] font-semibold text-ink">
            {config.title}
          </Text>
          <Text className="text-[12px] text-ink-muted mt-0.5">
            {config.description}
          </Text>
        </View>
        <View className={`px-2.5 py-1 rounded-full ${config.badgeBg}`}>
          <Text className={`text-[11px] font-semibold ${config.badgeText}`}>
            {config.badgeLabel}
          </Text>
        </View>
      </View>

      {/* Progress tracker — only once documents have been submitted */}
      {config.progressStep > 0 && (
        <ProgressTracker currentStep={config.progressStep} />
      )}

      {/* CTA row */}
      <View className="flex-row items-center justify-end mt-3">
        <Text className="text-[13px] font-semibold text-brand mr-1">
          {config.cta}
        </Text>
        <Feather name="chevron-right" size={16} color="#2563EB" />
      </View>
    </TouchableOpacity>
  );
}
