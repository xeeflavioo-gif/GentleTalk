import { router } from "expo-router";
import { useState } from "react";
import { ScrollView, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { Stepper } from "../../../components/forms/stepper";
import { ScreenHeader } from "../../../components/layout/screen-header";
import { Button } from "../../../components/ui/button";
import { Checkbox } from "../../../components/ui/checkbox";
import { Chip } from "../../../components/ui/chip";
import { Select } from "../../../components/ui/select";
import { TimeField } from "../../../components/ui/time-field";
import { Toggle } from "../../../components/ui/toggle";
import { useZodForm } from "../../_shared/useZodForm";
import { DAYS, Day, TIMEZONES, doctorAvailabilitySchema } from "../schemas";

const STEPS = ["Professional Info", "Work Information", "Verify Email"];

// Defaults restored when the break/lunch toggle is switched back on.
const DEFAULT_BREAK_START = "01:00 PM";
const DEFAULT_BREAK_END = "02:00 PM";

const INITIAL = {
  selectedDays: ["Fri"] as Day[],
  sameTimeEveryDay: false,
  startTime: "09:00 AM",
  endTime: "06:00 PM",
  timezone: "(GMT+08:00) Asia/Manila",
  breakStart: DEFAULT_BREAK_START,
  breakEnd: DEFAULT_BREAK_END,
};

export function DoctorAvailabilityScreen() {
  const form = useZodForm(doctorAvailabilitySchema, INITIAL);
  const [breakEnabled, setBreakEnabled] = useState(true);

  const toggleDay = (day: Day) => {
    const next = form.values.selectedDays.includes(day)
      ? form.values.selectedDays.filter((d) => d !== day)
      : [...form.values.selectedDays, day];
    form.setField("selectedDays")(next);
  };

  // Toggling break off clears the times (schema treats empty as "no break");
  // toggling back on restores sensible defaults.
  const toggleBreak = (next: boolean) => {
    setBreakEnabled(next);
    if (next) {
      form.setField("breakStart")(DEFAULT_BREAK_START);
      form.setField("breakEnd")(DEFAULT_BREAK_END);
    } else {
      form.setField("breakStart")("");
      form.setField("breakEnd")("");
    }
  };

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader title="Sign Up as Doctor" />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-6 pt-2 pb-6"
        showsVerticalScrollIndicator={false}
      >
        <Stepper steps={STEPS} currentStep={2} className="mb-6" />

        <Text className="text-[18px] font-semibold text-brand mb-3">
          Availability
        </Text>

        <Text className="text-[14px] text-ink mb-2">
          When are you usually available?
        </Text>
        <Text className="text-[13px] font-medium text-ink mb-2">
          Select days
        </Text>
        <View className="flex-row flex-wrap gap-2 mb-3">
          {DAYS.map((day) => (
            <Chip
              key={day}
              label={day}
              size="sm"
              selected={form.values.selectedDays.includes(day)}
              onPress={() => toggleDay(day)}
            />
          ))}
        </View>
        {form.errorFor("selectedDays") && (
          <Text className="text-[12px] text-red-500 mb-2">
            {form.errorFor("selectedDays")}
          </Text>
        )}

        <Checkbox
          checked={form.values.sameTimeEveryDay}
          onChange={form.setField("sameTimeEveryDay")}
          className="mb-4 items-center"
        >
          <Text className="text-[14px] text-ink">Same time every day</Text>
        </Checkbox>

        <View className="flex-row gap-3">
          <TimeField
            label="Start Time"
            value={form.values.startTime}
            onChange={form.setField("startTime")}
            onBlur={() => form.touch("startTime")}
            error={form.errorFor("startTime")}
            containerClassName="flex-1"
          />
          <TimeField
            label="End Time"
            value={form.values.endTime}
            onChange={form.setField("endTime")}
            onBlur={() => form.touch("endTime")}
            error={form.errorFor("endTime")}
            containerClassName="flex-1"
          />
        </View>

        <Select
          label="Time Zone"
          value={form.values.timezone}
          options={TIMEZONES}
          onChange={form.setField("timezone")}
        />

        {/* Break / Lunch — optional, gated behind a toggle */}
        <View className="flex-row items-center justify-between mt-2 mb-3">
          <Text className="text-[15px] font-semibold text-ink">
            <Text className="text-brand">Break / Lunch</Text>{" "}
            <Text className="text-[13px] font-normal text-ink-muted">
              (Optional)
            </Text>
          </Text>
          <Toggle value={breakEnabled} onChange={toggleBreak} />
        </View>

        {breakEnabled && (
          <View className="flex-row gap-3">
            <TimeField
              label="Start Time"
              value={form.values.breakStart ?? ""}
              onChange={form.setField("breakStart")}
              onBlur={() => form.touch("breakStart")}
              error={form.errorFor("breakStart")}
              containerClassName="flex-1"
            />
            <TimeField
              label="End Time"
              value={form.values.breakEnd ?? ""}
              onChange={form.setField("breakEnd")}
              onBlur={() => form.touch("breakEnd")}
              error={form.errorFor("breakEnd")}
              containerClassName="flex-1"
            />
          </View>
        )}

        <Button
          label="Next"
          disabled={!form.isValid}
          onPress={() =>
            form.submit(() =>
              router.push("/signup-doctor/verify-email" as never),
            )
          }
        />
      </ScrollView>
    </SafeAreaView>
  );
}
