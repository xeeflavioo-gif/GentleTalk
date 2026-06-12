import { Feather } from "@expo/vector-icons";
import { Text, TouchableOpacity, View } from "react-native";

interface UploadRowProps {
  title: string;
  subtitle?: string;
  icon?: keyof typeof Feather.glyphMap;
  uploaded?: boolean;
  onUpload?: () => void;
}

export function UploadRow({
  title,
  subtitle,
  icon = "file-text",
  uploaded = false,
  onUpload,
}: UploadRowProps) {
  return (
    <View className="flex-row items-center p-3 rounded-xl border border-hairline bg-white mb-3">
      <View className="w-10 h-10 rounded-lg bg-brand/10 items-center justify-center mr-3">
        <Feather name={icon} size={20} color="#2563EB" />
      </View>
      <View className="flex-1">
        <Text className="text-[14px] font-semibold text-ink">{title}</Text>
        {subtitle && (
          <Text className="text-[12px] text-ink-muted mt-0.5">{subtitle}</Text>
        )}
      </View>
      <TouchableOpacity
        onPress={onUpload}
        activeOpacity={0.7}
        className={`px-3 py-1.5 rounded-md ${
          uploaded ? "bg-emerald-50" : "bg-brand/10"
        }`}
      >
        <Text
          className={`text-[12px] font-semibold ${
            uploaded ? "text-emerald-600" : "text-brand"
          }`}
        >
          {uploaded ? "Uploaded" : "Upload"}
        </Text>
      </TouchableOpacity>
    </View>
  );
}
