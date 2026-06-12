import { Text, TouchableOpacity, View } from "react-native";
import { Avatar } from "../ui/avatar";
import { Badge } from "../ui/badge";

type AppointmentStatus = "confirmed" | "pending" | "cancelled";

interface AppointmentCardProps {
  time: string;
  duration: string;
  patientName: string;
  sessionType: string;
  status: AppointmentStatus;
  avatarSource?: { uri: string };
  avatarInitials?: string;
  onPress?: () => void;
  variant?: "compact" | "full";
}

const statusLabel: Record<AppointmentStatus, string> = {
  confirmed: "Confirmed",
  pending: "Pending",
  cancelled: "Cancelled",
};

const accentColor: Record<AppointmentStatus, string> = {
  confirmed: "bg-emerald-500",
  pending: "bg-amber-500",
  cancelled: "bg-red-500",
};

export function AppointmentCard({
  time,
  duration,
  patientName,
  sessionType,
  status,
  avatarSource,
  avatarInitials,
  onPress,
  variant = "full",
}: AppointmentCardProps) {
  if (variant === "compact") {
    // Compact: used on the Dashboard "Today's Schedule" — narrow row with
    // status accent on the left edge.
    return (
      <TouchableOpacity
        onPress={onPress}
        activeOpacity={onPress ? 0.7 : 1}
        disabled={!onPress}
        className="flex-row items-center rounded-xl border border-hairline bg-white mb-3 overflow-hidden"
      >
        <View className={`w-1 self-stretch ${accentColor[status]}`} />
        <View className="flex-row items-center flex-1 p-3">
          <View className="w-[60px]">
            <Text className="text-[12px] font-semibold text-brand">{time}</Text>
            <Text className="text-[10px] text-ink-muted mt-0.5">{duration}</Text>
          </View>
          <Avatar size={32} source={avatarSource} initials={avatarInitials} />
          <View className="flex-1 ml-3">
            <Text className="text-[13px] font-semibold text-ink">
              {patientName}
            </Text>
            <Text className="text-[11px] text-ink-muted mt-0.5">
              {sessionType}
            </Text>
          </View>
          <Badge label={statusLabel[status]} variant={status} />
        </View>
      </TouchableOpacity>
    );
  }

  // Full: used on the Appointments tab — larger card with the time block in
  // a brand-tinted column.
  return (
    <TouchableOpacity
      onPress={onPress}
      activeOpacity={onPress ? 0.7 : 1}
      disabled={!onPress}
      className="flex-row items-stretch rounded-xl border border-hairline bg-white mb-3 overflow-hidden"
    >
      {/* Time column */}
      <View className="w-[82px] bg-brand/5 px-3 py-3 justify-center">
        <Text className="text-[13px] font-semibold text-brand">{time}</Text>
        <Text className="text-[11px] text-ink-muted mt-0.5">{duration}</Text>
      </View>

      {/* Body */}
      <View className="flex-row items-center flex-1 p-3">
        <Avatar size={40} source={avatarSource} initials={avatarInitials} />
        <View className="flex-1 ml-3">
          <Text className="text-[14px] font-semibold text-ink">
            {patientName}
          </Text>
          <Text className="text-[12px] text-ink-muted mt-0.5">
            {sessionType}
          </Text>
          <Text className="text-[11px] text-ink-muted mt-0.5">{duration}</Text>
        </View>
        <Badge label={statusLabel[status]} variant={status} />
      </View>
    </TouchableOpacity>
  );
}
