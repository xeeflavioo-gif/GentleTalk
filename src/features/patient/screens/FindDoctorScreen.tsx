import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { useMemo, useState } from "react";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { ScreenHeader } from "../../../components/layout/screen-header";
import { Avatar } from "../../../components/ui/avatar";
import { SearchInput } from "../../../components/ui/search-input";
import { DOCTORS } from "../doctors";

export function PatientFindDoctorScreen() {
  const [search, setSearch] = useState("");

  const filtered = useMemo(() => {
    const q = search.trim().toLowerCase();
    if (!q) return DOCTORS;
    return DOCTORS.filter(
      (d) =>
        d.name.toLowerCase().includes(q) ||
        d.specialty.toLowerCase().includes(q),
    );
  }, [search]);

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader title="Find a Doctor" />

      <View className="px-5 pb-3">
        <SearchInput
          placeholder="Search by name or specialty..."
          value={search}
          onChangeText={setSearch}
        />
      </View>

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-5 pb-6"
        showsVerticalScrollIndicator={false}
      >
        {filtered.map((d) => (
          <TouchableOpacity
            key={d.id}
            activeOpacity={0.7}
            onPress={() =>
              router.push({
                pathname: "/patient/book-appointment",
                params: { doctorId: d.id },
              })
            }
            className="flex-row items-center p-4 rounded-2xl border border-hairline bg-white mb-3"
          >
            <Avatar size={52} initials={d.initials} />
            <View className="flex-1 ml-3">
              <Text className="text-[15px] font-semibold text-ink">
                {d.name}
              </Text>
              <Text className="text-[12px] text-ink-muted mt-0.5">
                {d.specialty}
              </Text>
              <View className="flex-row items-center mt-1">
                <Feather name="star" size={12} color="#F59E0B" />
                <Text className="text-[12px] text-ink ml-1">
                  {d.rating.toFixed(1)}
                </Text>
                <Text className="text-[12px] text-ink-muted ml-1">
                  ({d.reviews} reviews)
                </Text>
                <Text className="text-[12px] text-ink-muted ml-2">
                  · {d.experienceYears} yrs
                </Text>
              </View>
            </View>
            <Feather name="chevron-right" size={20} color="#94A3B8" />
          </TouchableOpacity>
        ))}

        {filtered.length === 0 && (
          <Text className="text-[13px] text-ink-muted text-center mt-8">
            No doctors match "{search}".
          </Text>
        )}
      </ScrollView>
    </SafeAreaView>
  );
}