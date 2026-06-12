import { Feather } from "@expo/vector-icons";
import { Image } from "expo-image";
import { Text, View } from "react-native";

interface AvatarProps {
  size?: number;
  source?: { uri: string } | number;
  initials?: string;
  className?: string;
}

export function Avatar({ size = 48, source, initials, className }: AvatarProps) {
  const radius = size / 2;

  if (source) {
    return (
      <Image
        source={source}
        style={{ width: size, height: size, borderRadius: radius }}
        className={className}
        contentFit="cover"
      />
    );
  }

  return (
    <View
      style={{ width: size, height: size, borderRadius: radius }}
      className={`bg-brand/10 items-center justify-center ${className ?? ""}`}
    >
      {initials ? (
        <Text
          className="text-brand font-semibold"
          style={{ fontSize: size * 0.36 }}
        >
          {initials}
        </Text>
      ) : (
        <Feather name="user" size={size * 0.5} color="#2563EB" />
      )}
    </View>
  );
}
