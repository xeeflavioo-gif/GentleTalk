import {
  ActivityIndicator,
  Text,
  TouchableOpacity,
  TouchableOpacityProps,
} from "react-native";

type ButtonVariant = "primary" | "secondary" | "outline";
type ButtonSize = "sm" | "md" | "lg";

interface ButtonProps extends Omit<TouchableOpacityProps, "children"> {
  label: string;
  variant?: ButtonVariant;
  size?: ButtonSize;
  loading?: boolean;
  fullWidth?: boolean;
}

const containerVariant: Record<ButtonVariant, string> = {
  primary: "bg-brand",
  secondary: "bg-surface",
  outline: "bg-white border border-brand",
};

const containerDisabled: Record<ButtonVariant, string> = {
  primary: "bg-brand/50",
  secondary: "bg-surface opacity-60",
  outline: "bg-white border border-brand/50",
};

const containerSize: Record<ButtonSize, string> = {
  sm: "h-10 px-4 rounded-md",
  md: "h-12 px-5 rounded-lg",
  lg: "h-[52px] px-6 rounded-lg",
};

const labelVariant: Record<ButtonVariant, string> = {
  primary: "text-white",
  secondary: "text-ink",
  outline: "text-brand",
};

const labelSize: Record<ButtonSize, string> = {
  sm: "text-[14px] font-medium",
  md: "text-[15px] font-semibold",
  lg: "text-[16px] font-semibold",
};

export function Button({
  label,
  variant = "primary",
  size = "lg",
  loading = false,
  fullWidth = true,
  disabled,
  className,
  ...rest
}: ButtonProps) {
  const isDisabled = disabled || loading;

  return (
    <TouchableOpacity
      activeOpacity={0.85}
      disabled={isDisabled}
      className={`items-center justify-center ${fullWidth ? "w-full" : ""} ${
        containerSize[size]
      } ${isDisabled ? containerDisabled[variant] : containerVariant[variant]} ${
        className ?? ""
      }`}
      {...rest}
    >
      {loading ? (
        <ActivityIndicator
          color={variant === "primary" ? "#FFFFFF" : "#2563EB"}
        />
      ) : (
        <Text className={`${labelVariant[variant]} ${labelSize[size]}`}>
          {label}
        </Text>
      )}
    </TouchableOpacity>
  );
}
