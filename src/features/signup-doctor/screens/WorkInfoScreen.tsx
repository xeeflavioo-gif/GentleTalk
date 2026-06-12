import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { ScrollView, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { Stepper } from "../../../components/forms/stepper";
import { ScreenHeader } from "../../../components/layout/screen-header";
import { SectionTitle } from "../../../components/layout/section-title";
import { Button } from "../../../components/ui/button";
import { Chip } from "../../../components/ui/chip";
import { OptionCard } from "../../../components/ui/option-card";
import { Select } from "../../../components/ui/select";
import { TextField } from "../../../components/ui/text-field";
import { Toggle } from "../../../components/ui/toggle";
import { useZodForm } from "../../_shared/useZodForm";
import {
  DOCTOR_ROLES,
  DoctorRole,
  ServiceType,
  doctorWorkInfoSchema,
} from "../schemas";

const STEPS = ["Professional Info", "Work Information", "Verify Email"];
const ROLES_PRIMARY = DOCTOR_ROLES.slice(0, 3);
const ROLES_SECONDARY = DOCTOR_ROLES.slice(3);

const INITIAL = {
  role: "Psychiatrist" as DoctorRole,
  service: "both" as ServiceType,
  hasClinic: true,
  clinicName: "",
  unit: "",
  street: "",
  subdivision: "",
  barangay: "",
  city: "",
  province: "",
  country: "Philippines",
  postal: "",
};

interface ServiceOption {
  value: ServiceType;
  title: string;
  icon: keyof typeof Feather.glyphMap;
}

const SERVICE_OPTIONS: ServiceOption[] = [
  { value: "online", title: "Online (Teleconsultation)", icon: "monitor" },
  { value: "in-person", title: "In-Person (Clinic / Hospital)", icon: "home" },
  { value: "both", title: "Both Online and In-Person", icon: "refresh-cw" },
];

export function DoctorWorkInfoScreen() {
  const form = useZodForm(doctorWorkInfoSchema, INITIAL);

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader title="Sign Up as Doctor" />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-6 pt-2 pb-6"
        showsVerticalScrollIndicator={false}
        keyboardShouldPersistTaps="handled"
      >
        <Stepper steps={STEPS} currentStep={2} className="mb-6" />

        <SectionTitle>Practice Information</SectionTitle>

        {/* Role */}
        <Text className="text-[13px] font-medium text-ink mb-1.5">
          What is your role?
        </Text>
        {/* <Select value={undefined} placeholder="Select your role" /> */}

        <View className="flex-row flex-wrap gap-2 mb-2">
          {ROLES_PRIMARY.map((r) => (
            <Chip
              key={r}
              label={r}
              selected={form.values.role === r}
              onPress={() => form.setField("role")(r)}
            />
          ))}
        </View>
        <View className="flex-row flex-wrap gap-2 mb-5">
          {ROLES_SECONDARY.map((r) => (
            <Chip
              key={r}
              label={r}
              selected={form.values.role === r}
              onPress={() => form.setField("role")(r)}
            />
          ))}
        </View>

        {/* Service offering */}
        <Text className="text-[14px] font-semibold text-ink mb-2">
          Where do you offer your services?
        </Text>
        <View className="gap-2 mb-5">
          {SERVICE_OPTIONS.map((opt) => (
            <OptionCard
              key={opt.value}
              title={opt.title}
              icon={
                <View className="w-8 h-8 rounded-md bg-brand/10 items-center justify-center">
                  <Feather name={opt.icon} size={16} color="#2563EB" />
                </View>
              }
              selected={form.values.service === opt.value}
              onPress={() => form.setField("service")(opt.value)}
              trailing={
                form.values.service === opt.value ? undefined : (
                  <View className="w-5 h-5 rounded-full border border-hairline" />
                )
              }
            />
          ))}
        </View>

        {/* Clinic block */}
        <View className="flex-row items-center justify-between mb-1">
          <Text className="text-[15px] font-semibold text-ink">
            Clinic / Hospital Information{" "}
            <Text className="text-[13px] font-normal text-ink-muted">
              (Optional)
            </Text>
          </Text>
        </View>

        <View className="flex-row items-center justify-between py-3 mb-2">
          <Text className="text-[14px] text-ink">
            I have a clinic or hospital
          </Text>
          <Toggle
            value={form.values.hasClinic}
            onChange={form.setField("hasClinic")}
          />
        </View>

        {form.values.hasClinic && (
          <>
            <TextField
              label="Clinic / Hospital Name"
              placeholder="MindMelt Clinic"
              value={form.values.clinicName ?? ""}
              onChangeText={form.setField("clinicName")}
              onBlur={() => form.touch("clinicName")}
              error={form.errorFor("clinicName")}
            />

            <Text className="text-[14px] font-semibold text-ink mb-2 mt-1">
              Address
            </Text>

            <TextField
              label="Unit / Building / Floor"
              placeholder="3rd Floor"
              value={form.values.unit ?? ""}
              onChangeText={form.setField("unit")}
              onBlur={() => form.touch("unit")}
              error={form.errorFor("unit")}
            />
            <TextField
              label="Street / Phase / Block"
              placeholder="Roxas Avenue, Corner Ma-a Road"
              value={form.values.street ?? ""}
              onChangeText={form.setField("street")}
              onBlur={() => form.touch("street")}
              error={form.errorFor("street")}
            />
            <TextField
              label="Subdivision / Village"
              placeholder="Ma-a"
              value={form.values.subdivision ?? ""}
              onChangeText={form.setField("subdivision")}
              onBlur={() => form.touch("subdivision")}
              error={form.errorFor("subdivision")}
            />
            <TextField
              label="Barangay"
              placeholder="Ma-a"
              value={form.values.barangay ?? ""}
              onChangeText={form.setField("barangay")}
              onBlur={() => form.touch("barangay")}
              error={form.errorFor("barangay")}
            />
            <TextField
              label="City / Municipality"
              placeholder="Davao City"
              value={form.values.city ?? ""}
              onChangeText={form.setField("city")}
              onBlur={() => form.touch("city")}
              error={form.errorFor("city")}
            />
            <View className="flex-row gap-3">
              <TextField
                label="Province"
                placeholder="Davao del Sur"
                value={form.values.province ?? ""}
                onChangeText={form.setField("province")}
                onBlur={() => form.touch("province")}
                containerClassName="flex-1"
                error={form.errorFor("province")}
              />
              <Select
                label="Country"
                value={form.values.country}
                containerClassName="flex-1"
              />
            </View>
            <TextField
              label="Postal Code"
              placeholder="8000"
              value={form.values.postal ?? ""}
              onChangeText={form.setField("postal")}
              onBlur={() => form.touch("postal")}
              keyboardType="numeric"
              maxLength={10}
              error={form.errorFor("postal")}
            />
          </>
        )}

        <Button
          label="Next"
          disabled={!form.isValid}
          onPress={() =>
            form.submit(() =>
              router.push("/signup-doctor/availability" as never),
            )
          }
        />
      </ScrollView>
    </SafeAreaView>
  );
}
