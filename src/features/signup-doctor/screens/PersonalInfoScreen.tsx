import { router } from "expo-router";
import { ScrollView, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { Stepper } from "../../../components/forms/stepper";
import { ScreenHeader } from "../../../components/layout/screen-header";
import { SectionTitle } from "../../../components/layout/section-title";
import { Button } from "../../../components/ui/button";
import { Checkbox } from "../../../components/ui/checkbox";
import { LinkText } from "../../../components/ui/link-text";
import { Select } from "../../../components/ui/select";
import { TextField } from "../../../components/ui/text-field";
import { useZodForm } from "../../_shared/useZodForm";
import { DOCTOR_LIMITS, doctorPersonalInfoSchema } from "../schemas";

const STEPS = ["Personal Info", "Verification", "Complete"];
const SPECIALIZATIOON = ["Psychiatry", "Therapist"];

const INITIAL = {
  email: "",
  fullName: "",
  specialization: "Psychiatry",
  license: "",
  yearsExperience: "5 years",
  street: "",
  tower: "",
  subdivision: "",
  barangay: "",
  city: "",
  province: "",
  country: "Philippines",
  postal: "",
  termsAccepted: false as const as true,
};

const digitsOnly = (v: string, max: number) =>
  v.replace(/\D/g, "").slice(0, max);

export function DoctorPersonalInfoScreen() {
  const form = useZodForm(doctorPersonalInfoSchema, INITIAL);

  const handleNext = () => {
    form.submit(() => {
      router.push("/signup-doctor/work-info" as never);
    });
  };

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader title="Sign Up as Doctor" />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-6 pt-2 pb-6"
        showsVerticalScrollIndicator={false}
        keyboardShouldPersistTaps="handled"
      >
        <Stepper steps={STEPS} currentStep={1} className="mb-6" />

        <SectionTitle>Professional Information</SectionTitle>

        <TextField
          label="Full Name"
          placeholder="John Dela Cruz"
          value={form.values.fullName}
          onChangeText={form.setField("fullName")}
          onBlur={() => form.touch("fullName")}
          autoCapitalize="words"
          autoComplete="name"
          textContentType="name"
          maxLength={DOCTOR_LIMITS.name}
          error={form.errorFor("fullName")}
        />

        <TextField
          label="Email Address"
          placeholder="john.delacruz@email.com"
          value={form.values.email}
          onChangeText={form.setField("email")}
          onBlur={() => form.touch("email")}
          keyboardType="email-address"
          autoCapitalize="none"
          autoComplete="email"
          textContentType="emailAddress"
          maxLength={DOCTOR_LIMITS.email}
          error={form.errorFor("email")}
        />

        <Select label="Specialization" value={form.values.specialization} />

        <TextField
          label="License Number (PRC)"
          placeholder="1234567"
          value={form.values.license}
          onChangeText={form.setField("license")}
          onBlur={() => form.touch("license")}
          keyboardType="numeric"
          maxLength={DOCTOR_LIMITS.license}
          error={form.errorFor("license")}
        />

        <Select
          label="Years of Experience"
          value={form.values.yearsExperience}
        />

        <SectionTitle className="mt-2">Home Address</SectionTitle>

        <TextField
          label="Street / Building"
          placeholder="Unit 5B"
          value={form.values.street}
          onChangeText={form.setField("street")}
          onBlur={() => form.touch("street")}
          maxLength={DOCTOR_LIMITS.address}
          error={form.errorFor("street")}
        />

        <TextField
          label="Tower / Ave., Manila"
          placeholder="Phase 2, Block 8, Lot 12"
          value={form.values.tower}
          onChangeText={form.setField("tower")}
          onBlur={() => form.touch("tower")}
          maxLength={DOCTOR_LIMITS.address}
          error={form.errorFor("tower")}
        />

        <TextField
          label="Residential Subdivision (Optional)"
          placeholder="Greenfield Subdivision"
          value={form.values.subdivision ?? ""}
          onChangeText={form.setField("subdivision")}
          onBlur={() => form.touch("subdivision")}
          maxLength={DOCTOR_LIMITS.address}
          error={form.errorFor("subdivision")}
        />

        <TextField
          label="Barangay"
          placeholder="San Isidro"
          value={form.values.barangay}
          onChangeText={form.setField("barangay")}
          onBlur={() => form.touch("barangay")}
          maxLength={DOCTOR_LIMITS.city}
          error={form.errorFor("barangay")}
        />

        <View className="flex-row gap-3">
          <TextField
            label="City / Municipality"
            placeholder="Dasmariñas City"
            value={form.values.city}
            onChangeText={form.setField("city")}
            onBlur={() => form.touch("city")}
            maxLength={DOCTOR_LIMITS.city}
            containerClassName="flex-1"
            error={form.errorFor("city")}
          />
          <TextField
            label="Province"
            placeholder="Cavite"
            value={form.values.province}
            onChangeText={form.setField("province")}
            onBlur={() => form.touch("province")}
            maxLength={DOCTOR_LIMITS.province}
            containerClassName="flex-1"
            error={form.errorFor("province")}
          />
        </View>

        <View className="flex-row gap-3">
          <Select
            label="Country"
            value={form.values.country}
            containerClassName="flex-1"
          />
          <TextField
            label="Postal Code"
            placeholder="8000"
            value={form.values.postal}
            onChangeText={(v) =>
              form.setField("postal")(digitsOnly(v, DOCTOR_LIMITS.postal))
            }
            onBlur={() => form.touch("postal")}
            keyboardType="numeric"
            maxLength={DOCTOR_LIMITS.postal}
            containerClassName="flex-1"
            error={form.errorFor("postal")}
          />
        </View>

        <Checkbox
          checked={form.values.termsAccepted as unknown as boolean}
          onChange={(next) =>
            form.setField("termsAccepted")(next as unknown as true)
          }
          className="mt-2 mb-4"
        >
          <Text className="text-[13px] leading-[20px] text-ink">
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

        <Button label="Next" disabled={!form.isValid} onPress={handleNext} />
      </ScrollView>
    </SafeAreaView>
  );
}
