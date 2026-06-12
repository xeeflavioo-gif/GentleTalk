import { router } from "expo-router";
import { useMemo, useState } from "react";
import { ScrollView, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { ConversationRow } from "../../../components/domain/conversation-row";
import { AppHeader } from "../../../components/layout/app-header";
import { SearchInput } from "../../../components/ui/search-input";

interface Conversation {
  id: string;
  name: string;
  preview: string;
  timestamp: string;
  unreadCount?: number;
  isTyping?: boolean;
  initials: string;
}

// The patient's care team — providers and the GenteTalk assistant.
const CONVERSATIONS: Conversation[] = [
  {
    id: "1",
    name: "Ganda Talk",
    preview: "Would you like to talk more about it?",
    timestamp: "10:34 AM",
    isTyping: true,
    initials: "GT",
  },
  {
    id: "2",
    name: "Dr. Juan Dela Cruz",
    preview: "Let's continue on our next session.",
    timestamp: "Yesterday",
    unreadCount: 1,
    initials: "JD",
  },
  {
    id: "3",
    name: "Dr. Maria Garcia",
    preview: "Take care and rest well.",
    timestamp: "May 20",
    initials: "MG",
  },
];

export function PatientMessagesScreen() {
  const [search, setSearch] = useState("");

  const filtered = useMemo(
    () =>
      CONVERSATIONS.filter((c) =>
        c.name.toLowerCase().includes(search.toLowerCase()),
      ),
    [search],
  );

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top"]}>
      <AppHeader title="Messages" />

      <View className="px-5 pt-1 pb-3">
        <SearchInput
          placeholder="Search conversations..."
          value={search}
          onChangeText={setSearch}
        />
      </View>

      <ScrollView className="flex-1" showsVerticalScrollIndicator={false}>
        {filtered.map((c) => (
          <ConversationRow
            key={c.id}
            name={c.name}
            preview={c.preview}
            timestamp={c.timestamp}
            unreadCount={c.unreadCount}
            isTyping={c.isTyping}
            avatarInitials={c.initials}
            onPress={() =>
              router.push({
                pathname: "/patient/conversation",
                params: { name: c.name, initials: c.initials },
              })
            }
          />
        ))}
      </ScrollView>
    </SafeAreaView>
  );
}
