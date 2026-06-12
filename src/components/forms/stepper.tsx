import { Text, View } from "react-native";

interface StepperProps {
  steps: string[];
  currentStep: number; // 1-indexed
  className?: string;
}

interface StepProps {
  number: number;
  label: string;
  active: boolean;
}

function Step({ number, label, active }: StepProps) {
  return (
    <View className="items-center">
      <View
        className={`w-8 h-8 rounded-full items-center justify-center ${
          active ? "bg-brand" : "bg-white border border-hairline"
        }`}
      >
        <Text
          className={`text-[13px] font-semibold ${
            active ? "text-white" : "text-ink-muted"
          }`}
        >
          {number}
        </Text>
      </View>
      <Text
        className={`mt-1 text-[12px] ${
          active ? "text-brand font-medium" : "text-ink-muted"
        }`}
      >
        {label}
      </Text>
    </View>
  );
}

export function Stepper({ steps, currentStep, className }: StepperProps) {
  return (
    <View className={`flex-row items-start justify-between px-2 ${className ?? ""}`}>
      {steps.map((label, index) => {
        const stepNumber = index + 1;
        const isLast = index === steps.length - 1;
        return (
          <View key={label} className={isLast ? "" : "flex-row flex-1 items-start"}>
            <Step
              number={stepNumber}
              label={label}
              active={stepNumber === currentStep}
            />
            {!isLast && <View className="flex-1 h-px bg-hairline mt-4 mx-1" />}
          </View>
        );
      })}
    </View>
  );
}
