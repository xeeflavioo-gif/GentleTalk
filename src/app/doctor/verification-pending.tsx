import { router } from "expo-router";
import { Text } from "react-native";
import { SuccessLayout } from "../../components/layout/success-layout";

export default function VerificationPending() {
  return (
    <SuccessLayout
      illustrationIcon="clock"
      illustrationTint="brand"
      title="Verification in Progress"
      description={
        <>
          Thank you! Your documents have been received.{"\n"}
          Our team is now reviewing your information.{"\n\n"}
          You will receive an email within{" "}
          <Text className="font-semibold text-brand">3 business days</Text>{"\n"}
          once your account is verified.
        </>
      }
      primaryAction={{
        label: "Back to Dashboard",
        onPress: () => router.replace("/doctor/dashboard"),
      }}
      // DEMO: stands in for the backend flipping the account to "verified"
      // after the team's review. Remove once real verification is wired.
      secondaryAction={{
        label: "Simulate Approval (Demo)",
        onPress: () => router.replace("/doctor/verified"),
      }}
    />
  );
}
