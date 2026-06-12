import { Feather } from "@expo/vector-icons";
import { ScrollView, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { Button } from "../ui/button";

interface SuccessLayoutProps {
  illustrationIcon?: keyof typeof Feather.glyphMap;
  illustrationTint?: "brand" | "success";
  illustration?: React.ReactNode;
  header?: React.ReactNode;
  title: string;
  description?: React.ReactNode;
  children?: React.ReactNode;
  primaryAction?: {
    label: string;
    onPress: () => void;
    loading?: boolean;
  };
  secondaryAction?: {
    label: string;
    onPress: () => void;
  };
}

const tintStyles = {
  brand: { bg: "bg-brand/10", color: "#2563EB" },
  success: { bg: "bg-emerald-50", color: "#10B981" },
};

export function SuccessLayout({
  illustrationIcon = "check-circle",
  illustrationTint = "brand",
  illustration,
  header,
  title,
  description,
  children,
  primaryAction,
  secondaryAction,
}: SuccessLayoutProps) {
  const tint = tintStyles[illustrationTint];

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      {header}
      <ScrollView
        className="flex-1"
        contentContainerClassName="flex-grow px-6 pt-6 pb-6 items-center justify-center"
        showsVerticalScrollIndicator={false}
      >
        {illustration ?? (
          <View
            className={`w-32 h-32 rounded-full items-center justify-center ${tint.bg}`}
          >
            <Feather name={illustrationIcon} size={64} color={tint.color} />
          </View>
        )}
        <Text className="mt-6 text-[20px] font-semibold text-ink text-center">
          {title}
        </Text>
        {description && (
          <Text className="mt-2 text-[14px] leading-[22px] text-ink-muted text-center">
            {description}
          </Text>
        )}
        {children && <View className="mt-6 w-full">{children}</View>}
      </ScrollView>
      {(primaryAction || secondaryAction) && (
        <View className="px-6 pb-6 pt-2">
          {primaryAction && (
            <Button
              label={primaryAction.label}
              onPress={primaryAction.onPress}
              loading={primaryAction.loading}
            />
          )}
          {secondaryAction && (
            <View className="mt-3">
              <Button
                label={secondaryAction.label}
                variant="outline"
                onPress={secondaryAction.onPress}
              />
            </View>
          )}
        </View>
      )}
    </SafeAreaView>
  );
}
