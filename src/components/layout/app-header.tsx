import { Feather } from "@expo/vector-icons";
import { Text, TouchableOpacity, View } from "react-native";

interface AppHeaderProps {
  title: string;
  onMenuPress?: () => void;
  onNotificationsPress?: () => void;
  hasNotification?: boolean;
}

export function AppHeader({
  title,
  onMenuPress,
  onNotificationsPress,
  hasNotification = true,
}: AppHeaderProps) {
  return (
    // Top app bar: hamburger | title | bell
    <View className="flex-row items-center justify-between px-5 pt-2 pb-3 bg-white">
      <TouchableOpacity onPress={onMenuPress} hitSlop={12} className="p-1">
        <Feather name="menu" size={22} color="#0F172A" />
      </TouchableOpacity>

      <Text className="text-[18px] font-semibold text-ink">{title}</Text>

      <TouchableOpacity
        onPress={onNotificationsPress}
        hitSlop={12}
        className="p-1"
      >
        <View>
          <Feather name="bell" size={22} color="#0F172A" />
          {hasNotification && (
            <View className="absolute top-0 right-0 w-2 h-2 rounded-full bg-red-500" />
          )}
        </View>
      </TouchableOpacity>
    </View>
  );
}
