import { Tabs } from "expo-router";
import { DoctorTabBar } from "../../components/layout/doctor-tab-bar";

// Removes a route from the tab bar entirely and hides the bar while the
// route is showing — used for detail screens that push over the tabs.
const NOT_A_TAB = {
  href: null,
  tabBarStyle: { display: "none" as const },
};

export default function DoctorLayout() {
  return (
    <Tabs
      tabBar={(props) => <DoctorTabBar {...props} />}
      screenOptions={{ headerShown: false }}
    >
      {/* Tabs */}
      <Tabs.Screen name="dashboard" />
      <Tabs.Screen name="appointments" />
      <Tabs.Screen name="patients" />
      <Tabs.Screen name="messages" />
      <Tabs.Screen name="more" />

      {/* Detail / non-tab routes */}
      <Tabs.Screen name="patient-profile" options={NOT_A_TAB} />
      <Tabs.Screen name="conversation" options={NOT_A_TAB} />
      <Tabs.Screen name="reports" options={NOT_A_TAB} />
      <Tabs.Screen name="welcome" options={NOT_A_TAB} />
      <Tabs.Screen name="verify-identity" options={NOT_A_TAB} />
      <Tabs.Screen name="verification-pending" options={NOT_A_TAB} />
      <Tabs.Screen name="verification-email-sent" options={NOT_A_TAB} />
      <Tabs.Screen name="verified" options={NOT_A_TAB} />
    </Tabs>
  );
}
