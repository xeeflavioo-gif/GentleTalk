import { Linking, Text } from "react-native";

interface LinkTextProps {
  children: React.ReactNode;
  url?: string;
  onPress?: () => void;
}

export function LinkText({ children, url, onPress }: LinkTextProps) {
  return (
    <Text
      className="text-brand font-medium"
      onPress={() => {
        if (onPress) return onPress();
        if (url) Linking.openURL(url);
      }}
    >
      {children}
    </Text>
  );
}
