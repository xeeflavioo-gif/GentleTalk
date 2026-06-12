import { Stack } from "expo-router";
// @ts-ignore: side-effect import for global styles
import "../../global.css";

export default function RootLayout() {
  return (
    <Stack screenOptions={{ headerShown: false, animation: "slide_from_right" }}>
      <Stack.Screen name="index" />
      <Stack.Screen name="sign-in" />
      <Stack.Screen name="choose-account" />
      <Stack.Screen name="terms" />
      <Stack.Screen name="signup-patient" />
      <Stack.Screen name="signup-doctor" />
      <Stack.Screen name="doctor" />
      <Stack.Screen name="patient" />
    </Stack>
  );
}
