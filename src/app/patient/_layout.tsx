import { Tabs } from "expo-router";
import { PatientTabBar } from "../../components/layout/patient-tab-bar";

const NOT_A_TAB = {
  href: null,
  tabBarStyle: { display: "none" as const },
};

export default function PatientLayout() {
  return (
    <Tabs
      tabBar={(props) => <PatientTabBar {...props} />}
      screenOptions={{ headerShown: false }}
    >
      {/* Tabs */}
      <Tabs.Screen name="dashboard" />
      <Tabs.Screen name="discover" />
      <Tabs.Screen name="appointments" />
      <Tabs.Screen name="chat" />
      <Tabs.Screen name="profile" />

      {/* Detail / non-tab routes */}
      <Tabs.Screen name="conversation" options={NOT_A_TAB} />
      <Tabs.Screen name="find-doctor" options={NOT_A_TAB} />
      <Tabs.Screen name="book-appointment" options={NOT_A_TAB} />
      <Tabs.Screen name="appointment-confirmed" options={NOT_A_TAB} />
      <Tabs.Screen name="mood-tracker" options={NOT_A_TAB} />
      <Tabs.Screen name="meditation" options={NOT_A_TAB} />
      <Tabs.Screen name="meditation-session" options={NOT_A_TAB} />
      <Tabs.Screen name="terms" options={NOT_A_TAB} />
    </Tabs>
  );
}
