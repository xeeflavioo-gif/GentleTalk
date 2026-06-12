import { router, useLocalSearchParams } from "expo-router";
import { useEffect, useState } from "react";
import { ScrollView, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { OtpInput } from "../../../components/forms/otp-input";
import { Stepper } from "../../../components/forms/stepper";
import { ScreenHeader } from "../../../components/layout/screen-header";
import { Button } from "../../../components/ui/button";
import { Callout } from "../../../components/ui/callout";
import { LinkText } from "../../../components/ui/link-text";
import { otpSchema } from "../schemas";

const STEPS = ["Personal Info", "Verification", "Complete"];
const RESEND_SECONDS = 45;

function formatCountdown(seconds: number) {
  const m = Math.floor(seconds / 60)
    .toString()
    .padStart(2, "0");
  const s = (seconds % 60).toString().padStart(2, "0");
  return `${m}:${s}`;
}

export function PatientVerifyEmailScreen() {
  const { email } = useLocalSearchParams<{ email?: string }>();
  const [code, setCode] = useState("");
  const [secondsLeft, setSecondsLeft] = useState(RESEND_SECONDS);

  useEffect(() => {
    if (secondsLeft <= 0) return;
    const id = setTimeout(() => setSecondsLeft((s) => s - 1), 1000);
    return () => clearTimeout(id);
  }, [secondsLeft]);

  const canResend = secondsLeft === 0;
  const parsed = otpSchema.safeParse({ code });

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader title="Sign Up as Patient" />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-6 pt-2 pb-6"
        showsVerticalScrollIndicator={false}
      >
        <Stepper steps={STEPS} currentStep={2} className="mb-8" />

        <Text className="text-[18px] font-semibold text-ink mb-2">
          Verify Your Email
        </Text>
        <Text className="text-[13px] text-ink-muted mb-1">
          We've sent a 6-digit verification code to
        </Text>
        <Text className="text-[14px] font-semibold text-ink mb-2">
          {email || "your email address"}
        </Text>
        <Text className="text-[13px] text-ink-muted mb-6">
          Please enter the code below to verify your email address.
        </Text>

        <OtpInput value={code} onChange={setCode} />

        <Text className="text-center text-[13px] text-ink-muted mt-4 mb-6">
          Resend code in{" "}
          <Text className="font-semibold text-ink">
            {formatCountdown(secondsLeft)}
          </Text>
        </Text>

        <Callout
          variant="neutral"
          icon="alert-circle"
          title="Didn't receive the code?"
        >
          <Text className="text-[13px] text-ink-muted mb-1">
            Check your spam or junk folder.
          </Text>
          {canResend ? (
            <LinkText onPress={() => setSecondsLeft(RESEND_SECONDS)}>
              Resend Code
            </LinkText>
          ) : (
            <Text className="text-brand/50 font-medium text-[13px]">
              Resend Code
            </Text>
          )}
        </Callout>
      </ScrollView>

      <View className="px-6 pb-6 pt-2">
        <Button
          label="Next"
          disabled={!parsed.success}
          onPress={() =>
            router.push("/signup-patient/account-created" as never)
          }
        />
      </View>
    </SafeAreaView>
  );
}
