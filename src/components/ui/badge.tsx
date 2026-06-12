import { Text, View } from "react-native";

type BadgeVariant = "confirmed" | "pending" | "cancelled" | "info" | "neutral";

interface BadgeProps {
  label: string;
  variant?: BadgeVariant;
  className?: string;
}

const variantStyles: Record<BadgeVariant, string> = {
  confirmed: "bg-emerald-100 text-emerald-700",
  pending: "bg-amber-100 text-amber-700",
  cancelled: "bg-red-100 text-red-700",
  info: "bg-brand/10 text-brand",
  neutral: "bg-surface text-ink-muted",
};

export function Badge({ label, variant = "neutral", className }: BadgeProps) {
  const [bg, text] = variantStyles[variant].split(" ");
  return (
    <View className={`px-2.5 py-1 rounded-full ${bg} ${className ?? ""}`}>
      <Text className={`text-[11px] font-semibold ${text}`}>{label}</Text>
    </View>
  );
}
