import { Feather } from "@expo/vector-icons";
import { Text, TouchableOpacity, View } from "react-native";
import { Avatar } from "../ui/avatar";

interface PatientCardProps {
  name: string;
  age: number;
  gender: "Male" | "Female" | "Other";
  sessionType: string;
  date: string;
  avatarSource?: { uri: string };
  avatarInitials?: string;
  onPress?: () => void;
}

interface MetaRowProps {
  icon: keyof typeof Feather.glyphMap;
  text: string;
}

function MetaRow({ icon, text }: MetaRowProps) {
  return (
    <View className="flex-row items-center mt-1">
      <Feather name={icon} size={12} color="#64748B" />
      <Text className="text-[12px] text-ink-muted ml-1.5">{text}</Text>
    </View>
  );
}

export function PatientCard({
  name,
  age,
  gender,
  sessionType,
  date,
  avatarSource,
  avatarInitials,
  onPress,
}: PatientCardProps) {
  return (
    <TouchableOpacity
      onPress={onPress}
      activeOpacity={0.7}
      className="flex-row items-center p-4 rounded-2xl border border-hairline bg-white mb-3"
    >
      <Avatar size={56} source={avatarSource} initials={avatarInitials} />

      <View className="flex-1 ml-3">
        <Text className="text-[15px] font-semibold text-ink">{name}</Text>
        <MetaRow icon="user" text={`${age} years old  ·  ${gender}`} />
        <MetaRow icon="clipboard" text={sessionType} />
        <MetaRow icon="calendar" text={date} />
      </View>

      <Feather name="chevron-right" size={20} color="#94A3B8" />
    </TouchableOpacity>
  );
}
