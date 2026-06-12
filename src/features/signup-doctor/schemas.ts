import { z } from "zod";

export const DOCTOR_LIMITS = {
  email: 254,
  name: 100,
  address: 120,
  city: 80,
  province: 80,
  postal: 10,
  license: 32,
  clinic: 120,
} as const;

export const DOCTOR_ROLES = [
  "Psychiatrist",
  "Therapist",
  "Counselor",
  "Clinical Psychologist",
  "Mental Health Coach",
  "Other",
] as const;

export const SERVICE_TYPES = ["online", "in-person", "both"] as const;
export type DoctorRole = (typeof DOCTOR_ROLES)[number];
export type ServiceType = (typeof SERVICE_TYPES)[number];

const nameRegex = /^[\p{L}][\p{L}\s'\-.]*[\p{L}.]$/u;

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

// Step 1 — Professional info + home address
export const doctorPersonalInfoSchema = z.object({
  email: cleanString.pipe(
    z
      .string()
      .min(1, "Email is required.")
      .max(DOCTOR_LIMITS.email, "Email is too long.")
      .email("Enter a valid email address."),
  ),
  fullName: cleanString.pipe(
    z
      .string()
      .min(2, "Enter your full name.")
      .max(DOCTOR_LIMITS.name, "Name is too long.")
      .regex(nameRegex, "Use letters only (2-100 chars)."),
  ),
  specialization: cleanString.pipe(
    z.string().min(1, "Specialization is required."),
  ),
  license: cleanString.pipe(
    z
      .string()
      .min(4, "License number looks too short.")
      .max(DOCTOR_LIMITS.license, "License number is too long.")
      .regex(/^[A-Za-z0-9\-]+$/, "Use letters, digits, or dashes only."),
  ),
  yearsExperience: cleanString.pipe(
    z.string().min(1, "Years of experience is required."),
  ),
  street: cleanString.pipe(
    z.string().min(1, "Required.").max(DOCTOR_LIMITS.address),
  ),
  tower: cleanString.pipe(
    z.string().min(1, "Required.").max(DOCTOR_LIMITS.address),
  ),
  subdivision: optionalCleanString(DOCTOR_LIMITS.address),
  barangay: cleanString.pipe(
    z.string().min(1, "Required.").max(DOCTOR_LIMITS.city),
  ),
  city: cleanString.pipe(
    z.string().min(1, "Required.").max(DOCTOR_LIMITS.city),
  ),
  province: cleanString.pipe(
    z.string().min(1, "Required.").max(DOCTOR_LIMITS.province),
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

export type DoctorPersonalInfoForm = z.input<typeof doctorPersonalInfoSchema>;
export type DoctorPersonalInfoData = z.output<typeof doctorPersonalInfoSchema>;

// Step 2 — Practice / work info. Clinic block is optional via hasClinic flag,
// but when the toggle is on the address pieces are required.
export const doctorWorkInfoSchema = z
  .object({
    role: z.enum(DOCTOR_ROLES, {
      message: "Choose your role.",
    }),
    service: z.enum(SERVICE_TYPES, {
      message: "Pick how you offer services.",
    }),
    hasClinic: z.boolean(),
    clinicName: z.string().optional().default(""),
    unit: z.string().optional().default(""),
    street: z.string().optional().default(""),
    subdivision: z.string().optional().default(""),
    barangay: z.string().optional().default(""),
    city: z.string().optional().default(""),
    province: z.string().optional().default(""),
    country: z.string().optional().default("Philippines"),
    postal: z.string().optional().default(""),
  })
  .superRefine((val, ctx) => {
    if (!val.hasClinic) return;
    const required: [keyof typeof val, string][] = [
      ["clinicName", "Clinic / Hospital name is required."],
      ["street", "Street is required."],
      ["barangay", "Barangay is required."],
      ["city", "City is required."],
      ["province", "Province is required."],
    ];
    for (const [key, msg] of required) {
      const v = String(val[key] ?? "").trim();
      if (!v) {
        ctx.addIssue({
          code: "custom",
          path: [key],
          message: msg,
        });
      }
    }
    if (val.postal && !/^\d{4,10}$/.test(val.postal.trim())) {
      ctx.addIssue({
        code: "custom",
        path: ["postal"],
        message: "Enter a valid postal code.",
      });
    }
  });

export type DoctorWorkInfoForm = z.input<typeof doctorWorkInfoSchema>;
export type DoctorWorkInfoData = z.output<typeof doctorWorkInfoSchema>;

// Step 2 — Availability sub-step
export const DAYS = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"] as const;
export type Day = (typeof DAYS)[number];

// Timezone options for the availability picker. Asia/Manila is the default
// (first listed); the rest cover common APAC/US offsets doctors may use.
export const TIMEZONES = [
  "(GMT+08:00) Asia/Manila",
  "(GMT+08:00) Asia/Singapore",
  "(GMT+08:00) Asia/Hong_Kong",
  "(GMT+09:00) Asia/Tokyo",
  "(GMT+07:00) Asia/Bangkok",
  "(GMT+05:30) Asia/Kolkata",
  "(GMT+04:00) Asia/Dubai",
  "(GMT+00:00) UTC",
  "(GMT+01:00) Europe/London",
  "(GMT-05:00) America/New_York",
  "(GMT-08:00) America/Los_Angeles",
] as const;
export type Timezone = (typeof TIMEZONES)[number];

const TIME_REGEX = /^(0?[1-9]|1[0-2]):[0-5][0-9]\s?(AM|PM)$/i;

export const doctorAvailabilitySchema = z
  .object({
    selectedDays: z.array(z.enum(DAYS)).min(1, "Select at least one day."),
    sameTimeEveryDay: z.boolean(),
    startTime: z.string().regex(TIME_REGEX, "Use HH:MM AM/PM."),
    endTime: z.string().regex(TIME_REGEX, "Use HH:MM AM/PM."),
    timezone: z.string().min(1, "Timezone is required."),
    breakStart: z.string().optional().default(""),
    breakEnd: z.string().optional().default(""),
  })
  .superRefine((val, ctx) => {
    // Only validate break window format when one half is filled.
    const hasBreak = val.breakStart || val.breakEnd;
    if (hasBreak) {
      if (val.breakStart && !TIME_REGEX.test(val.breakStart)) {
        ctx.addIssue({
          code: "custom",
          path: ["breakStart"],
          message: "Use HH:MM AM/PM.",
        });
      }
      if (val.breakEnd && !TIME_REGEX.test(val.breakEnd)) {
        ctx.addIssue({
          code: "custom",
          path: ["breakEnd"],
          message: "Use HH:MM AM/PM.",
        });
      }
    }
  });

export type DoctorAvailabilityForm = z.input<typeof doctorAvailabilitySchema>;
export type DoctorAvailabilityData = z.output<typeof doctorAvailabilitySchema>;

export const doctorTermsSchema = z.object({
  termsAccepted: z.literal(true, {
    message: "You must agree to continue.",
  }),
});

export type DoctorTermsForm = z.input<typeof doctorTermsSchema>;
