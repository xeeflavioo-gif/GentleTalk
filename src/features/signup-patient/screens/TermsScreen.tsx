import { router } from "expo-router";
import { ScrollView, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { ScreenHeader } from "../../../components/layout/screen-header";
import { Button } from "../../../components/ui/button";
import { Checkbox } from "../../../components/ui/checkbox";
import { LinkText } from "../../../components/ui/link-text";
import { useZodForm } from "../../_shared/useZodForm";
import { patientTermsSchema } from "../schemas";

interface SectionProps {
  number: number;
  title: string;
  children: React.ReactNode;
}

function Section({ number, title, children }: SectionProps) {
  return (
    <View className="mb-5">
      <Text className="text-[15px] font-semibold text-ink mb-2">
        {number}. {title}
      </Text>
      <Text className="text-[14px] leading-[22px] text-ink-muted">
        {children}
      </Text>
    </View>
  );
}

export function PatientTermsScreen() {
  const form = useZodForm(patientTermsSchema, {
    termsAccepted: false as const as true,
  });

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader
        title="Terms and Conditions"
        iconColor="#2563EB"
        titleClassName="text-ink"
      />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-6 pt-2 pb-6"
        showsVerticalScrollIndicator={false}
      >
        <Section number={1} title="Acceptance of Terms">
          By using GentleTalk, you agree to these Terms and Conditions and our{" "}
          <LinkText url="https://example.com/privacy">Privacy Policy</LinkText>.
          If you do not agree, please do not use our services.
        </Section>

        <Section number={2} title="Use of Services">
          You agree to use GentleTalk for lawful purposes only and in
          accordance with these terms.
        </Section>

        <Section number={3} title="User Accounts">
          You are responsible for maintaining the confidentiality of your
          account and for all activities under your account.
        </Section>

        <Section number={4} title="Privacy">
          Your use of our services is also governed by our{" "}
          <LinkText url="https://example.com/privacy">Privacy Policy</LinkText>.
        </Section>

        <Checkbox
          checked={form.values.termsAccepted as unknown as boolean}
          onChange={(next) =>
            form.setField("termsAccepted")(next as unknown as true)
          }
          className="mt-2"
        >
          <Text className="text-[14px] leading-[20px] text-ink-muted">
            I agree to the{" "}
            <LinkText url="https://example.com/terms">Terms of Service</LinkText>{" "}
            and{" "}
            <LinkText url="https://example.com/privacy">Privacy Policy</LinkText>
          </Text>
        </Checkbox>
      </ScrollView>

      <View className="px-6 pb-6 pt-2">
        <Button
          label="Agree and Continue"
          disabled={!form.isValid}
          onPress={() =>
            form.submit(() => router.replace("/patient/dashboard" as never))
          }
        />
      </View>
    </SafeAreaView>
  );
}
