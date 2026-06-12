import { Feather } from "@expo/vector-icons";
import { Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { AppHeader } from "../../../components/layout/app-header";

interface PlaceholderProps {
  title: string;
  icon: keyof typeof Feather.glyphMap;
  message?: string;
}

// Generic placeholder used by the patient tabs that don't have a finished
// design yet. Renders a centered icon + headline + sub-copy. The patient
// tab bar is provided by the parent <Tabs> layout, so screens don't render
// it themselves.
export function PatientPlaceholderScreen({
  title,
  icon,
  message = "This area is coming soon.",
}: PlaceholderProps) {
  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top"]}>
      <AppHeader title={title} />
      <View className="flex-1 items-center justify-center px-8">
        <View className="w-20 h-20 rounded-2xl bg-brand/10 items-center justify-center">
          <Feather name={icon} size={36} color="#2563EB" />
        </View>
        <Text className="text-[18px] font-semibold text-ink mt-5">{title}</Text>
        <Text className="text-[13px] text-ink-muted text-center mt-2">
          {message}
        </Text>
      </View>
    </SafeAreaView>
  );
}

export function PatientDiscoverScreen() {
  return (
    <PatientPlaceholderScreen
      title="Discover"
      icon="shield"
      message="Find articles, videos, and wellness resources tailored to you."
    />
  );
}

export function PatientAppointmentsScreen() {
  return (
    <PatientPlaceholderScreen
      title="Appointments"
      icon="calendar"
      message="Your upcoming and past appointments will show up here."
    />
  );
}

export function PatientChatScreen() {
  return (
    <PatientPlaceholderScreen
      title="Chat"
      icon="message-circle"
      message="Securely message your providers and care team."
    />
  );
}
