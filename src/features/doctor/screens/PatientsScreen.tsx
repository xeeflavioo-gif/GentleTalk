import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { useMemo, useState } from "react";
import { ScrollView, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { PatientCard } from "../../../components/domain/patient-card";
import { AppHeader } from "../../../components/layout/app-header";
import { SearchInput } from "../../../components/ui/search-input";
import { SegmentedControl } from "../../../components/ui/segmented-control";

type PatientFilter = "all" | "active" | "follow-ups";

interface PatientRecord {
  id: string;
  name: string;
  age: number;
  gender: "Male" | "Female";
  sessionType: string;
  date: string;
  initials: string;
  status: Exclude<PatientFilter, "all">;
}

const PATIENTS: PatientRecord[] = [
  {
    id: "1",
    name: "John Dela Cruz",
    age: 28,
    gender: "Male",
    sessionType: "Initial Consultation",
    date: "May 21, 2025",
    initials: "JD",
    status: "active",
  },
  {
    id: "2",
    name: "Maria Garcia",
    age: 32,
    gender: "Female",
    sessionType: "Follow-up Session",
    date: "May 21, 2025",
    initials: "MG",
    status: "follow-ups",
  },
  {
    id: "3",
    name: "Kevin Reyes",
    age: 33,
    gender: "Male",
    sessionType: "Therapy Session",
    date: "May 21, 2025",
    initials: "KR",
    status: "active",
  },
  {
    id: "4",
    name: "Michelle Tan",
    age: 26,
    gender: "Female",
    sessionType: "Counseling",
    date: "May 21, 2025",
    initials: "MT",
    status: "follow-ups",
  },
];

export function DoctorPatientsScreen() {
  const [search, setSearch] = useState("");
  const [filter, setFilter] = useState<PatientFilter>("all");

  const filtered = useMemo(
    () =>
      PATIENTS.filter((p) => {
        const matchesQuery = p.name
          .toLowerCase()
          .includes(search.toLowerCase());
        const matchesFilter = filter === "all" || p.status === filter;
        return matchesQuery && matchesFilter;
      }),
    [search, filter],
  );

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top"]}>
      <AppHeader title="Patients" />

      <View className="px-5 pt-3">
        {/* Search + filter */}
        <View className="flex-row gap-2 mb-4">
          <SearchInput
            placeholder="Search patients..."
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
        <SegmentedControl<PatientFilter>
          variant="pill"
          options={[
            { value: "all", label: "All Patients" },
            { value: "active", label: "Active" },
            { value: "follow-ups", label: "Follow-ups" },
          ]}
          value={filter}
          onChange={setFilter}
          className="mb-4"
        />
      </View>

      {/* Patient list */}
      <ScrollView
        className="flex-1"
        contentContainerClassName="px-5 pb-6"
        showsVerticalScrollIndicator={false}
      >
        {filtered.map((p) => (
          <PatientCard
            key={p.id}
            name={p.name}
            age={p.age}
            gender={p.gender}
            sessionType={p.sessionType}
            date={p.date}
            avatarInitials={p.initials}
            onPress={() =>
              router.push({
                pathname: "/doctor/patient-profile",
                params: { id: p.id },
              } as never)
            }
          />
        ))}
      </ScrollView>
    </SafeAreaView>
  );
}
