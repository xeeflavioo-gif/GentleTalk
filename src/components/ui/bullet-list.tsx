import { Feather } from "@expo/vector-icons";
import { Text, View } from "react-native";

interface BulletItem {
  label: string;
  icon?: keyof typeof Feather.glyphMap;
}

interface BulletListProps {
  items: (string | BulletItem)[];
  icon?: keyof typeof Feather.glyphMap;
  iconColor?: string;
  className?: string;
  itemClassName?: string;
}

export function BulletList({
  items,
  icon = "check-circle",
  iconColor = "#2563EB",
  className,
  itemClassName,
}: BulletListProps) {
  return (
    <View className={className}>
      {items.map((item, idx) => {
        const label = typeof item === "string" ? item : item.label;
        const itemIcon = typeof item === "string" ? icon : item.icon ?? icon;
        return (
          <View
            key={`${label}-${idx}`}
            className={`flex-row items-center mb-2 ${itemClassName ?? ""}`}
          >
            <Feather name={itemIcon} size={16} color={iconColor} />
            <Text className="ml-2 text-[14px] text-ink flex-1">{label}</Text>
          </View>
        );
      })}
    </View>
  );
}
