import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { useMemo, useState } from "react";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { ConversationRow } from "../../../components/domain/conversation-row";
import { SearchInput } from "../../../components/ui/search-input";
import { SegmentedControl } from "../../../components/ui/segmented-control";
import { goBack } from "../../_shared/navigation";

type MessageFilter = "all" | "patients" | "unread";

interface Conversation {
  id: string;
  name: string;
  preview: string;
  timestamp: string;
  unreadCount?: number;
  isTyping?: boolean;
  isGroup?: boolean;
  initials: string;
  kind: "patient";
}

const CONVERSATIONS: Conversation[] = [
  {
    id: "1",
    name: "John Dela Cruz",
    preview: "",
    timestamp: "09:41 AM",
    unreadCount: 2,
    isTyping: true,
    initials: "JD",
    kind: "patient",
  },
  {
    id: "2",
    name: "Maria Garcia",
    preview: "Thank you, Doctor!",
    timestamp: "Yesterday",
    initials: "MG",
    kind: "patient",
  },
  {
    id: "4",
    name: "Kevin Reyes",
    preview: "See you on our next session.",
    timestamp: "May 20",
    initials: "KR",
    kind: "patient",
  },
  {
    id: "5",
    name: "Michelle Tan",
    preview: "I'll send the files.",
    timestamp: "May 18",
    initials: "MT",
    kind: "patient",
  },
];

export function DoctorMessagesScreen() {
  const [search, setSearch] = useState("");
  const [filter, setFilter] = useState<MessageFilter>("all");

  const filtered = useMemo(
    () =>
      CONVERSATIONS.filter((c) => {
        const matchesQuery = c.name
          .toLowerCase()
          .includes(search.toLowerCase());
        if (!matchesQuery) return false;
        switch (filter) {
          case "all":
            return true;
          case "patients":
            return c.kind === "patient";
          case "unread":
            return (c.unreadCount ?? 0) > 0;
        }
      }),
    [search, filter],
  );

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top"]}>
      {/* Custom header for Messages — back arrow + settings on right */}
      <View className="flex-row items-center justify-between px-5 pt-2 pb-3">
        <TouchableOpacity
          onPress={goBack}
          hitSlop={12}
          className="p-1"
        >
          <Feather name="arrow-left" size={22} color="#0F172A" />
        </TouchableOpacity>
        <Text className="text-[18px] font-semibold text-ink">Messages</Text>
        <TouchableOpacity hitSlop={12} className="p-1">
          <Feather name="settings" size={20} color="#0F172A" />
        </TouchableOpacity>
      </View>

      <View className="px-5 pt-1">
        {/* Search + filter */}
        <View className="flex-row gap-2 mb-4">
          <SearchInput
            placeholder="Search conversations..."
            value={search}
            onChangeText={setSearch}
            containerClassName="flex-1"
          />
          <TouchableOpacity
            activeOpacity={0.7}
            className="w-11 h-11 rounded-lg border border-hairline bg-white items-center justify-center"
          >
            <Feather name="filter" size={18} color="#0F172A" />
          </TouchableOpacity>
        </View>

        {/* Filter tabs */}
        <SegmentedControl<MessageFilter>
          variant="pill"
          options={[
            { value: "all", label: "All" },
            { value: "patients", label: "Patients" },
            { value: "unread", label: "Unread" },
          ]}
          value={filter}
          onChange={setFilter}
          className="mb-2"
        />
      </View>

      {/* Conversation list */}
      <ScrollView className="flex-1" showsVerticalScrollIndicator={false}>
        {filtered.map((c) => (
          <ConversationRow
            key={c.id}
            name={c.name}
            preview={c.preview}
            timestamp={c.timestamp}
            unreadCount={c.unreadCount}
            isTyping={c.isTyping}
            isGroup={c.isGroup}
            avatarInitials={c.initials}
            onPress={() =>
              router.push({
                pathname: "/doctor/conversation",
                params: { name: c.name, initials: c.initials },
              })
            }
          />
        ))}
      </ScrollView>
    </SafeAreaView>
  );
}
