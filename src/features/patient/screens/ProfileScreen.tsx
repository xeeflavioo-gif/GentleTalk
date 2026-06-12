import { Feather } from "@expo/vector-icons";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { LogoutButton } from "../../../components/auth/logout-button";
import { AppHeader } from "../../../components/layout/app-header";
import { Avatar } from "../../../components/ui/avatar";

interface ProfileRowProps {
  icon: keyof typeof Feather.glyphMap;
  title: string;
  description: string;
  onPress?: () => void;
}

function ProfileRow({ icon, title, description, onPress }: ProfileRowProps) {
  return (
    <TouchableOpacity
      onPress={onPress}
      activeOpacity={0.7}
      className="flex-row items-center p-4 rounded-2xl border border-hairline bg-white mb-3"
    >
      <View className="w-11 h-11 rounded-xl items-center justify-center bg-brand/10">
        <Feather name={icon} size={20} color="#2563EB" />
      </View>
      <View className="flex-1 ml-3">
        <Text className="text-[15px] font-semibold text-ink">{title}</Text>
        <Text className="text-[12px] text-ink-muted mt-0.5">{description}</Text>
      </View>
      <Feather name="chevron-right" size={20} color="#94A3B8" />
    </TouchableOpacity>
  );
}

export function PatientProfileScreen() {
  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top"]}>
      <AppHeader title="Profile" />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-5 pt-3 pb-6"
        showsVerticalScrollIndicator={false}
      >
        {/* Identity */}
        <View className="items-center mb-6">
          <Avatar size={84} initials="JE" />
          <Text className="mt-3 text-[18px] font-semibold text-ink">
            Jenna Espinosa
          </Text>
          <Text className="text-[13px] text-ink-muted mt-0.5">
            jenna@example.com
          </Text>
        </View>

        {/* Account section */}
        <Text className="text-[13px] font-semibold text-ink-muted mb-3">
          ACCOUNT
        </Text>
        <ProfileRow
          icon="user"
          title="Personal Information"
          description="Name, contact, and address"
        />
        <ProfileRow
          icon="heart"
          title="Health Background"
          description="Conditions, allergies, medications"
        />
        <ProfileRow
          icon="bell"
          title="Notifications"
          description="Reminders and updates"
        />

        {/* Support section */}
        <Text className="text-[13px] font-semibold text-ink-muted mt-4 mb-3">
          SUPPORT
        </Text>
        <ProfileRow
          icon="shield"
          title="Privacy & Security"
          description="Password, sessions, data"
        />
        <ProfileRow
          icon="help-circle"
          title="Help & Support"
          description="FAQs and contact"
        />

        {/* Logout */}
        <View className="mt-4">
          <LogoutButton />
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
