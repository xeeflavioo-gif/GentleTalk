import { Feather } from "@expo/vector-icons";
import { useLocalSearchParams } from "expo-router";
import { useRef, useState } from "react";
import {
  KeyboardAvoidingView,
  Platform,
  ScrollView,
  Text,
  TextInput,
  TouchableOpacity,
  View,
} from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { ChatBubble, TypingBubble } from "../../components/domain/chat-bubble";
import { Avatar } from "../../components/ui/avatar";
import { goBack } from "./navigation";

interface Message {
  id: string;
  text: string;
  mine: boolean;
  timestamp: string;
  read?: boolean;
}

// Derive initials from a display name when the route doesn't pass them.
function initialsFrom(name: string): string {
  return name
    .split(" ")
    .map((w) => w[0])
    .filter(Boolean)
    .slice(0, 2)
    .join("")
    .toUpperCase();
}

function formatTime(d: Date): string {
  let hours = d.getHours();
  const minutes = d.getMinutes().toString().padStart(2, "0");
  const period = hours >= 12 ? "PM" : "AM";
  hours = hours % 12 || 12;
  return `${hours.toString().padStart(2, "0")}:${minutes} ${period}`;
}

const SEED: Message[] = [
  {
    id: "s1",
    text: "Hi, I'm Sam! I'm glad you're here. How are you feeling today?",
    mine: false,
    timestamp: "10:30 AM",
  },
  {
    id: "s2",
    text: "I've been feeling anxious lately and I can't seem to focus on anything.",
    mine: true,
    timestamp: "10:32 AM",
    read: true,
  },
  {
    id: "s3",
    text: "I'm sorry to hear that. It's okay to feel this way sometimes. Would you like to talk more about what's on your mind?",
    mine: false,
    timestamp: "10:34 AM",
  },
];

export function ChatConversationScreen() {
  const params = useLocalSearchParams<{
    name?: string;
    initials?: string;
    online?: string;
  }>();
  const name = params.name ?? "Ganda Talk";
  const initials = params.initials || initialsFrom(name);
  const online = params.online !== "false";

  const [messages, setMessages] = useState<Message[]>(SEED);
  const [draft, setDraft] = useState("");
  // The other participant is "typing" until the user sends something.
  const [showTyping, setShowTyping] = useState(true);
  const scrollRef = useRef<ScrollView>(null);

  const send = () => {
    const text = draft.trim();
    if (!text) return;
    setMessages((prev) => [
      ...prev,
      {
        id: `m${Date.now()}`,
        text,
        mine: true,
        timestamp: formatTime(new Date()),
        read: false,
      },
    ]);
    setDraft("");
    setShowTyping(false);
  };

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      {/* Header */}
      <View className="flex-row items-center px-4 pt-1 pb-3 border-b border-hairline">
        <TouchableOpacity
          onPress={goBack}
          hitSlop={12}
          className="p-1 mr-1"
        >
          <Feather name="arrow-left" size={22} color="#0F172A" />
        </TouchableOpacity>
        <Avatar size={38} initials={initials} />
        <View className="flex-1 ml-2.5">
          <Text className="text-[15px] font-semibold text-ink">{name}</Text>
          {online && (
            <View className="flex-row items-center mt-0.5">
              <View className="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5" />
              <Text className="text-[11px] text-ink-muted">Online</Text>
            </View>
          )}
        </View>
        <TouchableOpacity hitSlop={10} className="p-1.5">
          <Feather name="phone" size={20} color="#0F172A" />
        </TouchableOpacity>
        <TouchableOpacity hitSlop={10} className="p-1.5 ml-1">
          <Feather name="more-vertical" size={20} color="#0F172A" />
        </TouchableOpacity>
      </View>

      <KeyboardAvoidingView
        className="flex-1"
        behavior={Platform.OS === "ios" ? "padding" : undefined}
      >
        {/* Messages */}
        <ScrollView
          ref={scrollRef}
          className="flex-1"
          contentContainerClassName="px-4 py-4"
          showsVerticalScrollIndicator={false}
          onContentSizeChange={() =>
            scrollRef.current?.scrollToEnd({ animated: true })
          }
        >
          {messages.map((m) => (
            <ChatBubble
              key={m.id}
              text={m.text}
              mine={m.mine}
              timestamp={m.timestamp}
              read={m.read}
              avatarInitials={initials}
            />
          ))}
          {showTyping && <TypingBubble avatarInitials={initials} />}
        </ScrollView>

        {/* Composer */}
        <View className="flex-row items-center px-4 py-3 border-t border-hairline">
          <View className="flex-1 flex-row items-center h-11 px-4 rounded-full border border-hairline bg-white">
            <TextInput
              value={draft}
              onChangeText={setDraft}
              placeholder="Type a message..."
              placeholderTextColor="#94A3B8"
              className="flex-1 text-[14px] text-ink"
              returnKeyType="send"
              onSubmitEditing={send}
              blurOnSubmit={false}
            />
          </View>
          <TouchableOpacity
            onPress={send}
            activeOpacity={0.85}
            className="w-11 h-11 rounded-full bg-brand items-center justify-center ml-2"
          >
            <Feather name="send" size={18} color="#FFFFFF" />
          </TouchableOpacity>
        </View>
      </KeyboardAvoidingView>
    </SafeAreaView>
  );
}
