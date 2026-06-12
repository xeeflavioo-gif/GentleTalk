import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { Text, View } from "react-native";
import { SuccessLayout } from "../../../components/layout/success-layout";
import { BulletList } from "../../../components/ui/bullet-list";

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

export function DoctorAccountCreatedScreen() {
  return (
    <SuccessLayout
      illustration={<CreatedIllustration />}
      title="Account Created"
      description={
        <>
          Welcome to <Text className="font-semibold text-ink">GentleTalk</Text>.{"\n"}
          Your account has been successfully created.
        </>
      }
      primaryAction={{
        label: "Continue",
        onPress: () => router.push("/signup-doctor/terms" as never),
      }}
    >
      <View className="p-4 rounded-xl border border-hairline bg-white">
        <Text className="text-[14px] font-semibold text-ink mb-3">
          What's Next?
        </Text>
        <BulletList
          items={[
            { label: "Complete your profile", icon: "user" },
            { label: "Set your availability", icon: "calendar" },
            { label: "Start helping more patients", icon: "heart" },
          ]}
        />
      </View>
    </SuccessLayout>
  );
}
