import { z } from "zod";

export const PATIENT_LIMITS = {
  email: 254,
  name: 100,
  address: 120,
  city: 80,
  province: 80,
  postal: 10,
} as const;

// Pragmatic name rule: letters (Unicode-aware), spaces, apostrophes, hyphens,
// periods. Rejects digits and symbols that signal junk input.
const nameRegex = /^[\p{L}][\p{L}\s'\-.]*[\p{L}.]$/u;

// Strips ASCII control characters and trims/collapses whitespace before
// validation so users can't sneak control codes in via paste.
const cleanText = (raw: string) =>
  raw
    .replace(/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/g, "")
    .replace(/[<>]/g, "")
    .replace(/\s+/g, " ")
    .trim();

const cleanString = z.string().transform(cleanText);

// For optional address pieces — accepts undefined or any (post-clean) string
// up to its length cap. Pass the field's max as the argument.
const optionalCleanString = (max: number) =>
  cleanString.pipe(z.string().max(max)).optional();

export const personalInfoSchema = z.object({
  email: cleanString
    .pipe(
      z
        .string()
        .min(1, "Email is required.")
        .max(PATIENT_LIMITS.email, "Email is too long.")
        .email("Enter a valid email address."),
    ),
  fullName: cleanString.pipe(
    z
      .string()
      .min(2, "Enter your full name.")
      .max(PATIENT_LIMITS.name, "Name is too long.")
      .regex(nameRegex, "Use letters only (2-100 chars)."),
  ),
  dob: cleanString.pipe(
    z
      .string()
      .min(1, "Date of birth is required.")
      .refine((v) => {
        const d = new Date(v);
        if (Number.isNaN(d.getTime())) return false;
        const now = new Date();
        if (d > now) return false;
        const age =
          now.getFullYear() -
          d.getFullYear() -
          (now < new Date(now.getFullYear(), d.getMonth(), d.getDate()) ? 1 : 0);
        return age >= 13 && age <= 120;
      }, "Enter a valid date of birth (13+ years old)."),
  ),
  unit: cleanString.pipe(
    z.string().min(1, "Required.").max(PATIENT_LIMITS.address),
  ),
  street: cleanString.pipe(
    z.string().min(1, "Required.").max(PATIENT_LIMITS.address),
  ),
  subdivision: optionalCleanString(PATIENT_LIMITS.address),
  barangay: cleanString.pipe(
    z.string().min(1, "Required.").max(PATIENT_LIMITS.city),
  ),
  city: cleanString.pipe(
    z.string().min(1, "Required.").max(PATIENT_LIMITS.city),
  ),
  province: cleanString.pipe(
    z.string().min(1, "Required.").max(PATIENT_LIMITS.province),
  ),
  country: cleanString.pipe(z.string().min(1, "Required.")),
  postal: z
    .string()
    .trim()
    .regex(/^\d{4,10}$/, "Enter a valid postal code."),
  termsAccepted: z.literal(true, {
    message: "You must agree to the Terms and Privacy Policy.",
  }),
});

export type PatientPersonalInfoForm = z.input<typeof personalInfoSchema>;
export type PatientPersonalInfoData = z.output<typeof personalInfoSchema>;

export const otpSchema = z.object({
  code: z
    .string()
    .regex(/^\d{6}$/, "Enter the 6-digit code we sent you."),
});

export type OtpForm = z.input<typeof otpSchema>;

export const patientTermsSchema = z.object({
  termsAccepted: z.literal(true, {
    message: "You must agree to continue.",
  }),
});

export type PatientTermsForm = z.input<typeof patientTermsSchema>;
