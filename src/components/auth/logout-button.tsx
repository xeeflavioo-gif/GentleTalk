import { Feather } from "@expo/vector-icons";
import { router } from "expo-router";
import { Alert, Text, TouchableOpacity, View } from "react-native";

interface LogoutButtonProps {
  variant?: "list" | "filled";
  className?: string;
}

// Confirmed logout. Replaces history so the back button can't re-enter the
// authenticated area. When auth lands, hook real session cleanup into the
// confirmed branch (clear tokens, reset tanstack-query cache, etc.).
function performLogout() {
  // TODO when auth is wired:
  //   queryClient.clear();
  //   axios.defaults.headers.common.Authorization = undefined;
  //   await SecureStore.deleteItemAsync("token");
  router.replace("/sign-in" as never);
}

function confirm() {
  Alert.alert(
    "Log out?",
    "You'll need to sign in again to access your account.",
    [
      { text: "Cancel", style: "cancel" },
      { text: "Log out", style: "destructive", onPress: performLogout },
    ],
  );
}

export function LogoutButton({
  variant = "list",
  className,
}: LogoutButtonProps) {
  if (variant === "filled") {
    return (
      <TouchableOpacity
        onPress={confirm}
        activeOpacity={0.85}
        className={`flex-row items-center justify-center h-[52px] rounded-lg bg-red-50 border border-red-100 ${className ?? ""}`}
      >
        <Feather name="log-out" size={18} color="#DC2626" />
        <Text className="text-[15px] font-semibold text-red-600 ml-2">
          Log Out
        </Text>
      </TouchableOpacity>
    );
  }

  // List variant — matches the row style used on More / Profile screens.
  return (
    <TouchableOpacity
      onPress={confirm}
      activeOpacity={0.7}
      className={`flex-row items-center p-4 rounded-2xl border border-hairline bg-white ${className ?? ""}`}
    >
      <View className="w-11 h-11 rounded-xl items-center justify-center bg-red-50">
        <Feather name="log-out" size={20} color="#DC2626" />
      </View>
      <View className="flex-1 ml-3">
        <Text className="text-[15px] font-semibold text-red-600">Log Out</Text>
        <Text className="text-[12px] text-ink-muted mt-0.5">
          Sign out of your account
        </Text>
      </View>
      <Feather name="chevron-right" size={20} color="#94A3B8" />
    </TouchableOpacity>
  );
}
