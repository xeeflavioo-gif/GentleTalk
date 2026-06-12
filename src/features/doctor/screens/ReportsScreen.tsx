import { Feather } from "@expo/vector-icons";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { goBack } from "../../_shared/navigation";
import { DonutChart } from "../../../components/ui/donut-chart";
import { MetricTile } from "../../../components/ui/metric-tile";
import { MiniLineChart } from "../../../components/ui/mini-line-chart";

const SESSIONS_DATA = [12, 14, 18, 22, 24, 28, 26];
const SESSIONS_XLABELS = ["1", "5", "10", "15", "20", "25", "30"];

const CONCERNS = [
  { label: "Anxiety", value: 40, color: "#2563EB" },
  { label: "Depression", value: 30, color: "#60A5FA" },
  { label: "Stress", value: 20, color: "#93C5FD" },
  { label: "Others", value: 10, color: "#BFDBFE" },
];

interface LegendItemProps {
  color: string;
  label: string;
  percent: number;
}

function LegendItem({ color, label, percent }: LegendItemProps) {
  return (
    <View className="flex-row items-center mb-2">
      <View
        className="w-2.5 h-2.5 rounded-full mr-2"
        style={{ backgroundColor: color }}
      />
      <Text className="flex-1 text-[13px] text-ink">{label}</Text>
      <Text className="text-[13px] font-semibold text-ink">{percent}%</Text>
    </View>
  );
}

export function DoctorReportsScreen() {
  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top"]}>
      {/* Custom header with period filter */}
      <View className="flex-row items-center justify-between px-5 pt-2 pb-3">
        <View className="flex-row items-center">
          <TouchableOpacity
            onPress={goBack}
            hitSlop={12}
            className="p-1 mr-1"
          >
            <Feather name="arrow-left" size={22} color="#0F172A" />
          </TouchableOpacity>
          <Text className="text-[18px] font-semibold text-ink">
            Reports & Insights
          </Text>
        </View>
        <TouchableOpacity
          activeOpacity={0.7}
          className="flex-row items-center h-9 px-3 rounded-lg border border-hairline bg-white"
        >
          <Text className="text-[13px] font-medium text-ink mr-1">
            This Month
          </Text>
          <Feather name="chevron-down" size={16} color="#64748B" />
        </TouchableOpacity>
      </View>

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-5 pt-3 pb-6"
        showsVerticalScrollIndicator={false}
      >
        {/* Metric tiles — row of 4 */}
        <View className="flex-row gap-2 mb-6">
          <MetricTile
            value={36}
            label="Total Sessions"
            trend={{ direction: "up", value: "12%" }}
          />
          <MetricTile
            value={24}
            label="Completed"
            trend={{ direction: "up", value: "8%" }}
          />
          <MetricTile
            value={8}
            label="Cancelled"
            trend={{ direction: "down", value: "4%" }}
          />
          <MetricTile value={4.8} label="Avg. Rating" rating />
        </View>

        {/* Sessions Overview */}
        <View className="mb-6">
          <View className="flex-row items-center justify-between mb-3">
            <Text className="text-[15px] font-semibold text-ink">
              Sessions Overview
            </Text>
            <View className="flex-row items-center">
              <View className="w-2 h-2 rounded-full bg-brand mr-1.5" />
              <Text className="text-[12px] text-ink-muted">Sessions</Text>
            </View>
          </View>
          <MiniLineChart
            data={SESSIONS_DATA}
            xLabels={SESSIONS_XLABELS}
            yTicks={[0, 10, 20, 30]}
            height={160}
          />
        </View>

        {/* Top Concerns */}
        <View>
          <Text className="text-[15px] font-semibold text-ink mb-3">
            Top Concerns
          </Text>
          <View className="flex-row items-center">
            <DonutChart slices={CONCERNS} size={130} thickness={22} />
            <View className="flex-1 ml-5">
              {CONCERNS.map((c) => (
                <LegendItem
                  key={c.label}
                  color={c.color}
                  label={c.label}
                  percent={c.value}
                />
              ))}
            </View>
          </View>
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
