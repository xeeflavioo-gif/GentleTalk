import { Text, TouchableOpacity, View } from "react-native";
import { Avatar } from "../ui/avatar";

interface ConversationRowProps {
  name: string;
  preview: string;
  timestamp: string;
  unreadCount?: number;
  isTyping?: boolean;
  isGroup?: boolean;
  avatarSource?: { uri: string };
  avatarInitials?: string;
  onPress?: () => void;
}

// Single conversation row in the messages list. Shows avatar, name, last
// message (or typing indicator), timestamp, and an unread count badge.
export function ConversationRow({
  name,
  preview,
  timestamp,
  unreadCount,
  isTyping,
  isGroup,
  avatarSource,
  avatarInitials,
  onPress,
}: ConversationRowProps) {
  const hasUnread = !!unreadCount && unreadCount > 0;
  return (
    <TouchableOpacity
      onPress={onPress}
      activeOpacity={0.7}
      className="flex-row items-center px-5 py-3"
    >
      {isGroup ? (
        <View className="w-12 h-12 rounded-full bg-brand/10 items-center justify-center">
          <Text className="text-brand font-semibold text-[16px]">
            {avatarInitials ?? name.charAt(0)}
          </Text>
        </View>
      ) : (
        <Avatar size={48} source={avatarSource} initials={avatarInitials} />
      )}

      <View className="flex-1 ml-3">
        <Text
          className={`text-[14px] ${
            hasUnread ? "font-semibold text-ink" : "font-semibold text-ink"
          }`}
        >
          {name}
        </Text>
        <Text
          className={`text-[12px] mt-0.5 ${
            isTyping
              ? "text-brand font-medium italic"
              : hasUnread
                ? "text-ink"
                : "text-ink-muted"
          }`}
          numberOfLines={1}
        >
          {isTyping ? "Typing..." : preview}
        </Text>
      </View>

      <View className="items-end ml-2">
        <Text
          className={`text-[11px] ${
            hasUnread ? "text-brand font-medium" : "text-ink-muted"
          }`}
        >
          {timestamp}
        </Text>
        {hasUnread && (
          <View className="mt-1 min-w-[20px] h-5 px-1.5 rounded-full bg-brand items-center justify-center">
            <Text className="text-white text-[10px] font-semibold">
              {unreadCount}
            </Text>
          </View>
        )}
      </View>
    </TouchableOpacity>
  );
}
