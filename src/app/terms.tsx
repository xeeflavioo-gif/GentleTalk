import { router, useLocalSearchParams } from "expo-router";
import { useState } from "react";
import { ScrollView, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { ScreenHeader } from "../components/layout/screen-header";
import { Button } from "../components/ui/button";
import { Checkbox } from "../components/ui/checkbox";
import { LinkText } from "../components/ui/link-text";

interface SectionProps {
  number: number;
  title: string;
  children: React.ReactNode;
}

// Numbered section block
function Section({ number, title, children }: SectionProps) {
  return (
    <View className="mb-6">
      <Text className="text-[15px] font-semibold text-ink mb-2">
        {number}. {title}
      </Text>
      <Text className="text-[14px] leading-[22px] text-ink-muted">
        {children}
      </Text>
    </View>
  );
}

export default function Terms() {
  const { role } = useLocalSearchParams<{ role?: string }>();
  const [agreed, setAgreed] = useState(false);

  // Role-aware redirect: doctor signup flow goes to doctor welcome,
  // patient signup flow drops back to sign-in until the patient area exists.
  const continueDestination =
    role === "patient" ? "/sign-in" : "/doctor/welcome";

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader
        title="Terms and Conditions"
        iconColor="#2563EB"
        titleClassName="text-[#161A6f]"
      />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-6 pt-4 pb-6"
        showsVerticalScrollIndicator={false}
      >
        <Section number={1} title="Acceptance of Terms">
          By using GenteTalk, you agree to these Terms and Conditions and our{" "}
          <LinkText url="https://example.com/privacy">Privacy Policy</LinkText>.
          If you do not agree, please do not use our services.
        </Section>

        <Section number={2} title="Use of Services">
          You agree to use GenteTalk for lawful purposes only and in accordance
          with these terms.
        </Section>

        <Section number={3} title="User Accounts">
          You are responsible for maintaining the confidentiality of your
          account and for all activities under your account.
        </Section>

        <Section number={4} title="Privacy">
          Your use of our services is also governed by our{" "}
          <LinkText url="https://example.com/privacy">Privacy Policy</LinkText>.
        </Section>

        <Checkbox checked={agreed} onChange={setAgreed} className="mt-4">
          <Text className="text-[14px] leading-[20px] text-ink-muted">
            I agree to the{" "}
            <LinkText url="https://example.com/terms">
              Terms of Service
            </LinkText>{" "}
            and{" "}
            <LinkText url="https://example.com/privacy">
              Privacy Policy
            </LinkText>
          </Text>
        </Checkbox>
      </ScrollView>

      <View className="px-6 pb-6 pt-2">
        <Button
          label="Agree and Continue"
          disabled={!agreed}
          onPress={() => router.replace(continueDestination as never)}
        />
      </View>
    </SafeAreaView>
  );
}
