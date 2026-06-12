import { Text } from "react-native";

interface SectionTitleProps {
  children: React.ReactNode;
  className?: string;
}

export function SectionTitle({ children, className }: SectionTitleProps) {
  return (
    <Text
      className={`text-[15px] font-semibold text-ink mb-3 ${className ?? ""}`}
    >
      {children}
    </Text>
  );
}
