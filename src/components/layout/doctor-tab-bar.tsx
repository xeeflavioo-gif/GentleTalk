import { Feather } from "@expo/vector-icons";
import type { BottomTabBarProps } from "@react-navigation/bottom-tabs";
import { View } from "react-native";
import { useSafeAreaInsets } from "react-native-safe-area-context";
import { AnimatedTab } from "./animated-tab";

interface TabItem {
  routeName: string;
  label: string;
  icon: keyof typeof Feather.glyphMap;
}

const TABS: TabItem[] = [
  { routeName: "dashboard", label: "Dashboard", icon: "home" },
  { routeName: "appointments", label: "Appointments", icon: "calendar" },
  { routeName: "patients", label: "Patients", icon: "users" },
  { routeName: "messages", label: "Messages", icon: "message-square" },
  { routeName: "more", label: "More", icon: "more-horizontal" },
];

export function DoctorTabBar({ state, navigation }: BottomTabBarProps) {
  const insets = useSafeAreaInsets();

  return (
    <View
      style={{ paddingBottom: Math.max(insets.bottom, 8) }}
      className="flex-row border-t border-hairline bg-white pt-2"
    >
      {TABS.map((tab) => {
        const routeIndex = state.routes.findIndex(
          (r) => r.name === tab.routeName,
        );
        if (routeIndex === -1) return null;

        const isActive = state.index === routeIndex;
        return (
          <AnimatedTab
            key={tab.routeName}
            label={tab.label}
            icon={tab.icon}
            isActive={isActive}
            filledActiveBox
            onPress={() => {
              const route = state.routes[routeIndex];
              const event = navigation.emit({
                type: "tabPress",
                target: route.key,
                canPreventDefault: true,
              });
              if (!isActive && !event.defaultPrevented) {
                navigation.navigate(route.name);
              }
            }}
          />
        );
      })}
    </View>
  );
}
