import { Text, View } from "react-native";
import Svg, { Circle, Line, Polyline } from "react-native-svg";

interface MiniLineChartProps {
  data: number[];
  xLabels?: string[];
  yTicks?: number[];
  height?: number;
}

// SVG line chart with grid lines, polyline, and data point dots. Sized to
// fill its container width; height is fixed so the layout doesn't reflow on
// rotation. Designed for compact dashboard / report use.
export function MiniLineChart({
  data,
  xLabels,
  yTicks = [0, 10, 20, 30],
  height = 160,
}: MiniLineChartProps) {
  const yAxisWidth = 28;
  const chartWidth = 280; // viewBox units, scales to container via SVG width="100%"
  const padding = { top: 8, right: 8, bottom: 8, left: yAxisWidth };
  const innerW = chartWidth - padding.left - padding.right;
  const innerH = height - padding.top - padding.bottom;

  const yMax = Math.max(...yTicks, ...data);
  const yMin = Math.min(...yTicks, 0);

  const xFor = (i: number) =>
    padding.left + (i / Math.max(data.length - 1, 1)) * innerW;
  const yFor = (v: number) =>
    padding.top + (1 - (v - yMin) / Math.max(yMax - yMin, 1)) * innerH;

  const polyPoints = data.map((v, i) => `${xFor(i)},${yFor(v)}`).join(" ");

  return (
    <View style={{ height: height + 20 }} className="w-full">
      <Svg
        width="100%"
        height={height}
        viewBox={`0 0 ${chartWidth} ${height}`}
        preserveAspectRatio="none"
      >
        {/* Grid lines + Y tick labels */}
        {yTicks.map((t) => (
          <Line
            key={`grid-${t}`}
            x1={padding.left}
            x2={chartWidth - padding.right}
            y1={yFor(t)}
            y2={yFor(t)}
            stroke="#E5E7EB"
            strokeWidth={1}
          />
        ))}

        {/* Y axis */}
        <Line
          x1={padding.left}
          x2={padding.left}
          y1={padding.top}
          y2={height - padding.bottom}
          stroke="#E5E7EB"
          strokeWidth={1}
        />

        {/* The actual line */}
        <Polyline
          points={polyPoints}
          fill="none"
          stroke="#2563EB"
          strokeWidth={2}
          strokeLinejoin="round"
          strokeLinecap="round"
        />

        {/* Dots */}
        {data.map((v, i) => (
          <Circle
            key={`dot-${i}`}
            cx={xFor(i)}
            cy={yFor(v)}
            r={3}
            fill="#2563EB"
            stroke="#FFFFFF"
            strokeWidth={1.5}
          />
        ))}
      </Svg>

      {/* Y tick labels (rendered as RN Text since SVG <Text> can be quirky) */}
      <View
        className="absolute left-0 top-0"
        style={{ width: yAxisWidth, height }}
      >
        {yTicks.map((t) => (
          <Text
            key={t}
            className="absolute text-[10px] text-ink-muted"
            style={{
              top: yFor(t) * (height / height) - 6,
              right: 4,
            }}
          >
            {t}
          </Text>
        ))}
      </View>

      {/* X labels */}
      <View
        className="flex-row justify-between mt-1"
        style={{ marginLeft: yAxisWidth }}
      >
        {(xLabels ?? data.map((_, i) => String(i + 1))).map((l) => (
          <Text key={l} className="text-[10px] text-ink-muted">
            {l}
          </Text>
        ))}
      </View>
    </View>
  );
}
