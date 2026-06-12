import { router } from "expo-router";
import { ScrollView, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { Stepper } from "../../../components/forms/stepper";
import { ScreenHeader } from "../../../components/layout/screen-header";
import { SectionTitle } from "../../../components/layout/section-title";
import { Button } from "../../../components/ui/button";
import { Checkbox } from "../../../components/ui/checkbox";
import { DateField } from "../../../components/ui/date-field";
import { LinkText } from "../../../components/ui/link-text";
import { Select } from "../../../components/ui/select";
import { TextField } from "../../../components/ui/text-field";
import { useZodForm } from "../../_shared/useZodForm";
import { PATIENT_LIMITS, personalInfoSchema } from "../schemas";

const STEPS = ["Personal Info", "Verification", "Complete"];

const NOW = new Date();
const DOB_MAX = NOW;
const DOB_MIN = new Date(
  NOW.getFullYear() - 120,
  NOW.getMonth(),
  NOW.getDate(),
);

const INITIAL = {
  email: "",
  fullName: "",
  dob: "",
  unit: "",
  street: "",
  subdivision: "",
  barangay: "",
  city: "",
  province: "",
  country: "Philippines",
  postal: "",
  termsAccepted: false as const as true,
};

// Strip non-digits and clamp to a max length so numeric fields can't carry
// arbitrary paste payloads.
const digitsOnly = (v: string, max: number) =>
  v.replace(/\D/g, "").slice(0, max);

export function PatientPersonalInfoScreen() {
  const form = useZodForm(personalInfoSchema, INITIAL);

  const handleNext = () => {
    form.submit((data) => {
      router.push({
        pathname: "/signup-patient/verify-email" as never,
        params: { email: data.email },
      } as never);
    });
  };

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader title="Sign Up as Patient" />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-6 pt-2 pb-6"
        showsVerticalScrollIndicator={false}
        keyboardShouldPersistTaps="handled"
      >
        <Stepper steps={STEPS} currentStep={1} className="mb-6" />

        <SectionTitle>Personal Information</SectionTitle>

        <TextField
          label="Full Name"
          placeholder="Maria Santos"
          value={form.values.fullName}
          onChangeText={form.setField("fullName")}
          onBlur={() => form.touch("fullName")}
          autoCapitalize="words"
          autoComplete="name"
          textContentType="name"
          maxLength={PATIENT_LIMITS.name}
          error={form.errorFor("fullName")}
        />

        <TextField
          label="Email Address"
          placeholder="maria.santos@email.com"
          value={form.values.email}
          onChangeText={form.setField("email")}
          onBlur={() => form.touch("email")}
          keyboardType="email-address"
          autoCapitalize="none"
          autoComplete="email"
          textContentType="emailAddress"
          maxLength={PATIENT_LIMITS.email}
          error={form.errorFor("email")}
        />

        <DateField
          label="Date of Birth"
          placeholder="May 21, 2001"
          value={form.values.dob}
          onChange={form.setField("dob")}
          onBlur={() => form.touch("dob")}
          maximumDate={DOB_MAX}
          minimumDate={DOB_MIN}
          error={form.errorFor("dob")}
        />

        <SectionTitle className="mt-2">Home Address</SectionTitle>

        <TextField
          label="Unit / Building / Floor"
          placeholder="Unit 5B"
          value={form.values.unit}
          onChangeText={form.setField("unit")}
          onBlur={() => form.touch("unit")}
          maxLength={PATIENT_LIMITS.address}
          error={form.errorFor("unit")}
        />

        <TextField
          label="Street / Phase / Block"
          placeholder="Phase 2, Block 8, Lot 12"
          value={form.values.street}
          onChangeText={form.setField("street")}
          onBlur={() => form.touch("street")}
          maxLength={PATIENT_LIMITS.address}
          error={form.errorFor("street")}
        />

        <TextField
          label="Residential Subdivision (Optional)"
          placeholder="Harmonia"
          value={form.values.subdivision ?? ""}
          onChangeText={form.setField("subdivision")}
          onBlur={() => form.touch("subdivision")}
          maxLength={PATIENT_LIMITS.address}
          error={form.errorFor("subdivision")}
        />

        <TextField
          label="Barangay"
          placeholder="San Isidro"
          value={form.values.barangay}
          onChangeText={form.setField("barangay")}
          onBlur={() => form.touch("barangay")}
          maxLength={PATIENT_LIMITS.city}
          error={form.errorFor("barangay")}
        />

        {/* City + Province */}
        <View className="flex-row gap-3">
          <TextField
            label="City / Municipality"
            placeholder="Dasmariñas City"
            value={form.values.city}
            onChangeText={form.setField("city")}
            onBlur={() => form.touch("city")}
            maxLength={PATIENT_LIMITS.city}
            containerClassName="flex-1"
            error={form.errorFor("city")}
          />
          <TextField
            label="Province"
            placeholder="Cavite"
            value={form.values.province}
            onChangeText={form.setField("province")}
            onBlur={() => form.touch("province")}
            maxLength={PATIENT_LIMITS.province}
            containerClassName="flex-1"
            error={form.errorFor("province")}
          />
        </View>

        {/* Country + Postal */}
        <View className="flex-row gap-3">
          <Select
            label="Choose dial for"
            value={form.values.country}
            containerClassName="flex-1"
          />
          <TextField
            label="Postal Code"
            placeholder="8000"
            value={form.values.postal}
            onChangeText={(v) =>
              form.setField("postal")(digitsOnly(v, PATIENT_LIMITS.postal))
            }
            onBlur={() => form.touch("postal")}
            keyboardType="numeric"
            maxLength={PATIENT_LIMITS.postal}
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
