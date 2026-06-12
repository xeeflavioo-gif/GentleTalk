import { Feather } from "@expo/vector-icons";
import { Text, View } from "react-native";
import { Avatar } from "../ui/avatar";

interface ChatBubbleProps {
  text: string;
  mine: boolean;
  timestamp: string;
  read?: boolean;
  avatarInitials?: string;
}

// A single message bubble. Mine = right-aligned brand bubble with a read
// receipt; theirs = left-aligned tinted bubble preceded by the sender avatar.
export function ChatBubble({
  text,
  mine,
  timestamp,
  read,
  avatarInitials,
}: ChatBubbleProps) {
  if (mine) {
    return (
      <View className="items-end mb-4">
        <View className="max-w-[78%] bg-brand rounded-2xl rounded-tr-md px-4 py-2.5">
          <Text className="text-[14px] leading-[20px] text-white">{text}</Text>
        </View>
        <View className="flex-row items-center mt-1">
          <Text className="text-[11px] text-ink-muted">{timestamp}</Text>
          {/* Double-check read receipt */}
          <View className="flex-row items-center ml-1">
            <Feather
              name="check"
              size={13}
              color={read ? "#2563EB" : "#94A3B8"}
              style={{ marginRight: -7 }}
            />
            <Feather
              name="check"
              size={13}
              color={read ? "#2563EB" : "#94A3B8"}
            />
          </View>
        </View>
      </View>
    );
  }

  return (
    <View className="flex-row items-end mb-4">
      <Avatar size={28} initials={avatarInitials} />
      <View className="ml-2 max-w-[78%]">
        <View className="bg-brand/5 rounded-2xl rounded-tl-md px-4 py-2.5">
          <Text className="text-[14px] leading-[20px] text-ink">{text}</Text>
        </View>
        <Text className="text-[11px] text-ink-muted mt-1">{timestamp}</Text>
      </View>
    </View>
  );
}

// "…" typing indicator shown while the other participant is composing.
export function TypingBubble({
  avatarInitials,
}: {
  avatarInitials?: string;
}) {
  return (
    <View className="flex-row items-end mb-4">
      <Avatar size={28} initials={avatarInitials} />
      <View className="ml-2 bg-brand/5 rounded-2xl rounded-tl-md px-4 py-3.5 flex-row items-center">
        <View className="w-2 h-2 rounded-full bg-ink-muted/40 mr-1.5" />
        <View className="w-2 h-2 rounded-full bg-ink-muted/40 mr-1.5" />
        <View className="w-2 h-2 rounded-full bg-ink-muted/40" />
      </View>
    </View>
  );
}
