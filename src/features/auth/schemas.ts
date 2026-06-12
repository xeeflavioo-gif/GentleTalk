import { z } from "zod";

export const ROLE_VALUES = ["patient", "doctor"] as const;
export type Role = (typeof ROLE_VALUES)[number];

export const signInSchema = z.object({
  role: z.enum(ROLE_VALUES),
  email: z
    .string()
    .trim()
    .min(1, "Email is required.")
    .max(254, "Email is too long.")
    .email("Enter a valid email address."),
  password: z
    .string()
    .min(8, "Password must be at least 8 characters.")
    .max(128, "Password is too long."),
});

export type SignInForm = z.input<typeof signInSchema>;
export type SignInData = z.output<typeof signInSchema>;
