import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { Text, View } from "react-native";
import { Stepper } from "../../../components/forms/stepper";
import { ScreenHeader } from "../../../components/layout/screen-header";
import { SuccessLayout } from "../../../components/layout/success-layout";
import { BulletList } from "../../../components/ui/bullet-list";

const STEPS = ["Personal Info", "Verification", "Complete"];

// Composite illustration: brand-tinted bubble with a small success check
// overlay — stand-in for the Figma success art.
function CreatedIllustration() {
  return (
    <View className="w-32 h-32 items-center justify-center">
      <View className="w-32 h-32 rounded-3xl bg-brand/10 items-center justify-center">
        <Feather name="message-circle" size={64} color="#2563EB" />
      </View>
      <View className="absolute -bottom-1 -right-1 w-10 h-10 rounded-full bg-white items-center justify-center">
        <View className="w-9 h-9 rounded-full bg-brand items-center justify-center">
          <Feather name="check" size={20} color="#FFFFFF" />
        </View>
      </View>
    </View>
  );
}

export function PatientAccountCreatedScreen() {
  return (
    <SuccessLayout
      header={
        <>
          <ScreenHeader title="Sign Up as Patient" />
          <Stepper steps={STEPS} currentStep={3} className="px-6 mb-2" />
        </>
      }
      illustration={<CreatedIllustration />}
      title="Account Created!"
      description={
        <>
          Welcome to <Text className="font-semibold text-ink">GentleTalk</Text>.{"\n"}
          Your account has been successfully created.
        </>
      }
      primaryAction={{
        label: "Go to Dashboard",
        onPress: () => router.push("/signup-patient/terms" as never),
      }}
    >
      <View className="p-4 rounded-xl border border-hairline bg-white">
        <Text className="text-[14px] font-semibold text-ink mb-3">
          What's Next?
        </Text>
        <BulletList
          items={[
            { label: "Complete your profile", icon: "user" },
            { label: "Book your first appointment", icon: "calendar" },
            { label: "Start your mental wellness journey", icon: "heart" },
          ]}
        />
      </View>
    </SuccessLayout>
  );
}
