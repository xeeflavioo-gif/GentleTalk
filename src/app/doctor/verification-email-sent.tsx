import { router } from "expo-router";
import { Text } from "react-native";
import { SuccessLayout } from "../../components/layout/success-layout";

export default function VerificationEmailSent() {
  return (
    <SuccessLayout
      illustrationIcon="mail"
      illustrationTint="success"
      title="Verification Email Sent"
      description={
        <>
          We will notify you at{"\n"}
          <Text className="font-semibold text-ink">juan.delacruz@gmail.com</Text>{"\n"}
          once your account has been verified.{"\n\n"}
          Please allow up to{" "}
          <Text className="font-semibold text-brand">3 business days</Text>{"\n"}
          for our team to review your documents.
        </>
      }
      primaryAction={{
        label: "Back to Dashboard",
        onPress: () => router.replace("/doctor/dashboard"),
      }}
    />
  );
}
