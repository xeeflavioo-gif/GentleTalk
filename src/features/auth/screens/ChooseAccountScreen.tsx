import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { useState } from "react";
import { Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { ScreenHeader } from "../../../components/layout/screen-header";
import { OptionCard } from "../../../components/ui/option-card";
import { Role } from "../schemas";

interface RoleIconProps {
  variant: "patient" | "doctor";
}

// Stand-in avatar art per role until illustrations land.
function RoleIcon({ variant }: RoleIconProps) {
  const cfg =
    variant === "patient"
      ? { bg: "bg-brand/10", color: "#2563EB", icon: "user" as const }
      : { bg: "bg-brand/10", color: "#2563EB", icon: "activity" as const };

  return (
    <View
      className={`w-14 h-14 rounded-full items-center justify-center ${cfg.bg}`}
    >
      <Feather name={cfg.icon} size={28} color={cfg.color} />
    </View>
  );
}

export function ChooseAccountScreen() {
  const [role, setRole] = useState<Role | null>(null);

  const handleSelect = (next: Role) => {
    setRole(next);
    // Navigate immediately on select — matches the Figma's "tap to enter
    // flow" behavior rather than requiring a separate Continue button.
    if (next === "doctor") {
      router.push("/signup-doctor/personal-info" as never);
    } else {
      router.push("/signup-patient/personal-info" as never);
    }
  };

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader title="" />

      <View className="flex-1 px-6">
        <Text className="text-center text-[24px] font-semibold text-ink mt-2">
          Create an Account
        </Text>
        <Text className="text-center text-[14px] text-ink-muted mt-1 mb-8">
          Choose your account type
        </Text>

        <View className="gap-4">
          <OptionCard
            title="I'm a Patient"
            description={
              "Book appointments, consult with doctors, and\nmanage your mental health."
            }
            icon={<RoleIcon variant="patient" />}
            selected={role === "patient"}
            onPress={() => handleSelect("patient")}
          />

          <OptionCard
            title="I'm a Psychiatrist / Doctor"
            description={
              "Provide care, manage patients,\nand grow your practice."
            }
            icon={<RoleIcon variant="doctor" />}
            selected={role === "doctor"}
            onPress={() => handleSelect("doctor")}
          />
        </View>

        <View className="flex-1" />

        {/* Already have an account */}
        <View className="flex-row justify-center pb-6">
          <Text className="text-[13px] text-ink-muted">
            Already have an account?{" "}
          </Text>
          <TouchableOpacity onPress={() => router.push("/sign-in" as never)}>
            <Text className="text-[13px] font-semibold text-brand">Sign In</Text>
          </TouchableOpacity>
        </View>
      </View>
    </SafeAreaView>
  );
}
