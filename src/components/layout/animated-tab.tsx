import { Feather } from "@expo/vector-icons";
import { useEffect } from "react";
import { Pressable } from "react-native";
import Animated, {
  interpolateColor,
  useAnimatedStyle,
  useSharedValue,
  withTiming,
} from "react-native-reanimated";

interface AnimatedTabProps {
  label: string;
  icon: keyof typeof Feather.glyphMap;
  isActive: boolean;
  onPress: () => void;
  filledActiveBox?: boolean;
}

const DURATION = 220;

export function AnimatedTab({
  label,
  icon,
  isActive,
  onPress,
  filledActiveBox = false,
}: AnimatedTabProps) {
  const progress = useSharedValue(isActive ? 1 : 0);

  useEffect(() => {
    progress.value = withTiming(isActive ? 1 : 0, { duration: DURATION });
  }, [isActive, progress]);

  const inactiveIconStyle = useAnimatedStyle(() => ({
    opacity: 1 - progress.value,
  }));
  const activeIconStyle = useAnimatedStyle(() => ({
    opacity: progress.value,
  }));

  const labelStyle = useAnimatedStyle(() => ({
    color: interpolateColor(progress.value, [0, 1], ["#94A3B8", "#2563EB"]),
  }));

  const activeColor = "#2563EB";

  return (
    <Pressable
      onPress={onPress}
      android_ripple={{ color: "rgba(37, 99, 235, 0.1)", borderless: true }}
      className="flex-1 items-center py-1"
    >
      <Animated.View className="w-9 h-9 rounded-lg items-center justify-center">
        <Animated.View
          style={[
            inactiveIconStyle,
            {
              position: "absolute",
              alignItems: "center",
              justifyContent: "center",
            },
          ]}
        >
          <Feather name={icon} size={20} color="#94A3B8" />
        </Animated.View>
        <Animated.View
          style={[
            activeIconStyle,
            {
              position: "absolute",
              alignItems: "center",
              justifyContent: "center",
            },
          ]}
        >
          <Feather
            name={icon}
            size={filledActiveBox ? 18 : 22}
            color={activeColor}
          />
        </Animated.View>
      </Animated.View>
      <Animated.Text
        style={labelStyle}
        className={`text-[11px] mt-0.5 ${isActive ? "font-semibold" : ""}`}
      >
        {label}
      </Animated.Text>
    </Pressable>
  );
}
