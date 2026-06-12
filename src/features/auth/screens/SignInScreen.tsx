import { router } from "expo-router";
import { ScrollView, Text, TouchableOpacity, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { Button } from "../../../components/ui/button";
import { SegmentedControl } from "../../../components/ui/segmented-control";
import { TextField } from "../../../components/ui/text-field";
import { useZodForm } from "../../_shared/useZodForm";
import { BrandLogo } from "../components/BrandLogo";
import { SocialButton } from "../components/SocialButton";
import { Role, signInSchema } from "../schemas";
import { useState } from "react";

const INITIAL = {
  role: "patient" as Role,
  email: "",
  password: "",
};

export function SignInScreen() {
  const form = useZodForm(signInSchema, INITIAL);
  const [showPassword, setShowPassword] = useState(false);

  const handleSignIn = () => {
    form.submit((data) => {
      if (data.role === "doctor") {
        router.replace("/doctor/dashboard" as never);
      } else {
        router.replace("/patient/dashboard" as never);
      }
    });
  };

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScrollView
        className="flex-1"
        contentContainerClassName="px-6 pt-6 pb-6"
        showsVerticalScrollIndicator={false}
        keyboardShouldPersistTaps="handled"
      >
        {/* Brand */}
        <View className="items-center mb-6">
          <BrandLogo size="md" />
          <Text className="mt-5 text-[24px] font-semibold text-ink">
            Welcome Back!
          </Text>
          <Text className="text-[13px] text-ink-muted mt-1">
            Sign in to continue
          </Text>
        </View>

        {/* Role toggle */}
        <View className="flex-row justify-center mb-6">
          <SegmentedControl<Role>
            variant="pill"
            options={[
              { value: "patient", label: "Patient/Client" },
              { value: "doctor", label: "Provider/Doctor" },
            ]}
            value={form.values.role}
            onChange={form.setField("role")}
          />
        </View>

        {/* Email */}
        <TextField
          label="Email Address"
          placeholder="Enter your email"
          leftIcon="mail"
          value={form.values.email}
          onChangeText={form.setField("email")}
          onBlur={() => form.touch("email")}
          keyboardType="email-address"
          autoCapitalize="none"
          autoComplete="email"
          textContentType="emailAddress"
          error={form.errorFor("email")}
        />

        {/* Password */}
        <TextField
          label="Password"
          placeholder="Enter your password"
          leftIcon="lock"
          rightIcon={showPassword ? "eye-off" : "eye"}
          onRightIconPress={() => setShowPassword((v) => !v)}
          secureTextEntry={!showPassword}
          value={form.values.password}
          onChangeText={form.setField("password")}
          onBlur={() => form.touch("password")}
          autoCapitalize="none"
          autoComplete="password"
          textContentType="password"
          error={form.errorFor("password")}
        />

        {/* Forgot password */}
        <TouchableOpacity className="self-end mb-5">
          <Text className="text-[13px] font-semibold text-brand">
            Forgot Password?
          </Text>
        </TouchableOpacity>

        {/* Sign In */}
        <Button label="Sign In" onPress={handleSignIn} />

        {/* or divider */}
        <View className="flex-row items-center my-5">
          <View className="flex-1 h-px bg-hairline" />
          <Text className="mx-3 text-[12px] text-ink-muted">or</Text>
          <View className="flex-1 h-px bg-hairline" />
        </View>

        {/* Social */}
        <SocialButton provider="google" label="Continue with Google" />
        <SocialButton provider="apple" label="Continue with Apple" />

        {/* Sign up link */}
        <View className="flex-row justify-center mt-4">
          <Text className="text-[13px] text-ink-muted">
            Don't have an account?{" "}
          </Text>
          <TouchableOpacity
            onPress={() => router.push("/choose-account" as never)}
          >
            <Text className="text-[13px] font-semibold text-brand">Sign Up</Text>
          </TouchableOpacity>
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
