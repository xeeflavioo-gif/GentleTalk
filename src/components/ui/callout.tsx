import { Feather } from "@expo/vector-icons";
import { Text, View } from "react-native";

type CalloutVariant = "info" | "success" | "warning" | "neutral";

interface CalloutProps {
  title?: string;
  children?: React.ReactNode;
  variant?: CalloutVariant;
  icon?: keyof typeof Feather.glyphMap | null;
  className?: string;
}

const variantStyles: Record<
  CalloutVariant,
  { container: string; iconColor: string; titleColor: string }
> = {
  info: {
    container: "bg-brand/5 border-brand/20",
    iconColor: "#2563EB",
    titleColor: "text-ink",
  },
  success: {
    container: "bg-emerald-50 border-emerald-200",
    iconColor: "#10B981",
    titleColor: "text-ink",
  },
  warning: {
    container: "bg-amber-50 border-amber-200",
    iconColor: "#F59E0B",
    titleColor: "text-ink",
  },
  neutral: {
    container: "bg-surface border-hairline",
    iconColor: "#64748B",
    titleColor: "text-ink",
  },
};

export function Callout({
  title,
  children,
  variant = "info",
  icon = "shield",
  className,
}: CalloutProps) {
  const styles = variantStyles[variant];

  return (
    <View
      className={`flex-row items-start p-4 rounded-xl border ${styles.container} ${className ?? ""}`}
    >
      {icon && (
        <View className="mr-3 mt-0.5">
          <Feather name={icon} size={18} color={styles.iconColor} />
        </View>
      )}
      <View className="flex-1">
        {title && (
          <Text className={`text-[14px] font-semibold mb-1 ${styles.titleColor}`}>
            {title}
          </Text>
        )}
        {children}
      </View>
    </View>
  );
}
