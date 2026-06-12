import { View } from "react-native";
import Svg, { Circle, G } from "react-native-svg";

interface DonutSlice {
  label: string;
  value: number;
  color: string;
}

interface DonutChartProps {
  slices: DonutSlice[];
  size?: number;
  thickness?: number;
}

// SVG donut: each slice is a partial circle drawn with stroke-dasharray.
// Slices are positioned by accumulating an offset (in circumference units).
export function DonutChart({
  slices,
  size = 140,
  thickness = 20,
}: DonutChartProps) {
  const radius = (size - thickness) / 2;
  const circumference = 2 * Math.PI * radius;
  const total = slices.reduce((sum, s) => sum + s.value, 0) || 1;

  let offset = 0;

  return (
    <View style={{ width: size, height: size }}>
      <Svg width={size} height={size} viewBox={`0 0 ${size} ${size}`}>
        {/* Rotate -90° so the first slice starts at 12 o'clock */}
        <G rotation={-90} origin={`${size / 2}, ${size / 2}`}>
          {slices.map((s) => {
            const portion = s.value / total;
            const dash = portion * circumference;
            const gap = circumference - dash;
            const node = (
              <Circle
                key={s.label}
                cx={size / 2}
                cy={size / 2}
                r={radius}
                fill="none"
                stroke={s.color}
                strokeWidth={thickness}
                strokeDasharray={`${dash} ${gap}`}
                strokeDashoffset={-offset}
              />
            );
            offset += dash;
            return node;
          })}
        </G>
      </Svg>
    </View>
  );
}
