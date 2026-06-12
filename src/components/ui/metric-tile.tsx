import { Feather } from "@expo/vector-icons";
import { Text, View } from "react-native";

interface MetricTileProps {
  value: string | number;
  label: string;
  trend?: { direction: "up" | "down"; value: string };
  rating?: boolean;
}

// Compact metric tile used on Reports & Insights. Optional trend chip shows
// delta vs. previous period; "rating" mode swaps the trend chip for stars.
export function MetricTile({ value, label, trend, rating }: MetricTileProps) {
  const trendColor =
    trend?.direction === "up" ? "text-emerald-500" : "text-red-500";

  return (
    <View className="flex-1 p-3 rounded-xl border border-hairline bg-white">
      <Text className="text-[22px] font-bold text-ink leading-7">{value}</Text>
      <Text className="text-[11px] text-ink-muted mt-0.5">{label}</Text>
      {rating ? (
        <View className="flex-row mt-1.5">
          {[0, 1, 2, 3, 4].map((i) => (
            <Feather
              key={i}
              name="star"
              size={11}
              color="#F59E0B"
              style={{ marginRight: 1 }}
            />
          ))}
        </View>
      ) : trend ? (
        <View className="flex-row items-center mt-1.5">
          <Feather
            name={trend.direction === "up" ? "trending-up" : "trending-down"}
            size={11}
            color={trend.direction === "up" ? "#10B981" : "#EF4444"}
          />
          <Text className={`text-[11px] font-semibold ml-1 ${trendColor}`}>
            {trend.value}
          </Text>
        </View>
      ) : null}
    </View>
  );
}
