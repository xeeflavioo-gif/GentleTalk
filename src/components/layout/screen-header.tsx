import { Feather } from "@expo/vector-icons";
import { Text, TouchableOpacity, View } from "react-native";
import { goBack } from "../../features/_shared/navigation";

interface ScreenHeaderProps {
  title: string;
  onBack?: () => void;
  iconColor?: string;
  titleClassName?: string;
}

export function ScreenHeader({
  title,
  onBack,
  iconColor = "#0F172A",
  titleClassName = "text-ink",
}: ScreenHeaderProps) {
  return (
    <View className="flex-row items-center px-5 pt-2 pb-4">
      <TouchableOpacity
        onPress={onBack ?? goBack}
        hitSlop={12}
        activeOpacity={0.6}
        className="w-10 h-10 items-center justify-center -ml-1"
      >
        <Feather name="arrow-left" size={22} color={iconColor} />
      </TouchableOpacity>
      <Text
        className={`flex-1 text-center text-[17px] font-semibold -ml-8 ${titleClassName}`}
      >
        {title}
      </Text>
    </View>
  );
}
