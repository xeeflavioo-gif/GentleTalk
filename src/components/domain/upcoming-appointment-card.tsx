import { Feather } from "@expo/vector-icons";
import { Text, TouchableOpacity, View } from "react-native";
import { Avatar } from "../ui/avatar";

interface UpcomingAppointmentCardProps {
  doctorName: string;
  doctorRole: string;
  dateTime: string;
  avatarSource?: { uri: string };
  avatarInitials?: string;
  onPress?: () => void;
  onViewDetails?: () => void;
}

// Patient home — next-up appointment summary in a brand-tinted card.
export function UpcomingAppointmentCard({
  doctorName,
  doctorRole,
  dateTime,
  avatarSource,
  avatarInitials,
  onPress,
  onViewDetails,
}: UpcomingAppointmentCardProps) {
  return (
    <View className="p-4 rounded-2xl bg-brand/10">
      <TouchableOpacity
        onPress={onPress}
        activeOpacity={onPress ? 0.85 : 1}
        disabled={!onPress}
        className="flex-row items-center"
      >
        <Avatar size={48} source={avatarSource} initials={avatarInitials} />
        <View className="flex-1 ml-3">
          <Text className="text-[15px] font-semibold text-ink">
            {doctorName}
          </Text>
          <Text className="text-[12px] text-ink-muted mt-0.5">
            {doctorRole}
          </Text>
          <Text className="text-[12px] text-ink-muted mt-0.5">{dateTime}</Text>
        </View>
        <Feather name="chevron-right" size={20} color="#2563EB" />
      </TouchableOpacity>

      {onViewDetails && (
        <TouchableOpacity
          onPress={onViewDetails}
          hitSlop={6}
          className="mt-2 self-start"
        >
          <Text className="text-[12px] font-semibold text-brand">
            View Details
          </Text>
        </TouchableOpacity>
      )}
    </View>
  );
}
