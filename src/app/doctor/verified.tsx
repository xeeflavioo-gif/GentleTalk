import { router } from "expo-router";
import { useEffect } from "react";
import { Text } from "react-native";
import { SuccessLayout } from "../../components/layout/success-layout";
import { setVerificationStatus } from "../../features/doctor/verification-status";

export default function Verified() {
  // Reaching this screen means review passed — reflect it in the shared store
  // so the More tab's Verification Center shows "Verified".
  useEffect(() => {
    setVerificationStatus("verified");
  }, []);

  return (
    <SuccessLayout
      illustrationIcon="check-circle"
      illustrationTint="success"
      title="Account Verified!"
      description={
        <>
          Congratulations! Your account{"\n"}
          has been verified.{"\n"}
          You can <Text className="font-semibold text-ink">now start</Text> using{"\n"}
          GenteTalk.
        </>
      }
      primaryAction={{
        label: "Go to Dashboard",
        onPress: () => router.replace("/doctor/dashboard"),
      }}
    />
  );
}
