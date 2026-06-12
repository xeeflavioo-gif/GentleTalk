// Input validation + sanitization for user-supplied form data.
// Goals: reject malformed input client-side, cap lengths to prevent DoS via
// huge payloads, and strip control characters / disallow injection-prone
// markup before it reaches the backend. Server MUST re-validate.

export const LIMITS = {
  email: 254,
  name: 100,
  address: 120,
  city: 80,
  province: 80,
  postal: 10,
} as const;

// Strips ASCII control chars (except \t, \n) and zero-width / bidi unicode
// often used in homograph attacks. Also trims and collapses internal runs of
// whitespace to a single space.
export function sanitize(input: string): string {
  if (typeof input !== "string") return "";
  return input
    .replace(/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/g, "")
    .replace(/[​-‏‪-‮﻿]/g, "")
    .replace(/\s+/g, " ")
    .trim();
}

// For free-text fields where < and > would never legitimately appear and could
// hint at HTML/script injection attempts. We drop them rather than escape so
// the displayed value matches what the server will store.
export function sanitizeStrict(input: string): string {
  return sanitize(input).replace(/[<>]/g, "");
}

export function isEmail(raw: string): boolean {
  const v = raw.trim();
  if (!v || v.length > LIMITS.email) return false;
  // Pragmatic RFC 5322 subset: local@domain.tld, no spaces, single @.
  return /^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/.test(v);
}

// Allows letters (incl. accented), spaces, hyphens, apostrophes, periods.
// Rejects digits and symbols that signal junk input.
export function isFullName(raw: string): boolean {
  const v = sanitize(raw);
  if (v.length < 2 || v.length > LIMITS.name) return false;
  return /^[\p{L}][\p{L}\s'\-.]*[\p{L}.]$/u.test(v);
}

// Accepts "May 21, 2001", "2001-05-21", or "05/21/2001". Returns Date or null.
export function parseDate(raw: string): Date | null {
  const v = raw.trim();
  if (!v) return null;
  const d = new Date(v);
  return isNaN(d.getTime()) ? null : d;
}

export function isValidDOB(raw: string): boolean {
  const d = parseDate(raw);
  if (!d) return false;
  const now = new Date();
  if (d > now) return false;
  const age = now.getFullYear() - d.getFullYear() -
    (now < new Date(now.getFullYear(), d.getMonth(), d.getDate()) ? 1 : 0);
  return age >= 13 && age <= 120;
}

// Required free-text field — at least 1 non-whitespace char, within length cap.
export function isRequiredText(raw: string, max: number = LIMITS.address): boolean {
  const v = sanitize(raw);
  return v.length >= 1 && v.length <= max;
}

// PH postal codes are 4 digits. Accept 4–10 to be permissive for future i18n.
export function isPostalCode(raw: string): boolean {
  const v = raw.trim();
  return /^\d{4,10}$/.test(v);
}

export type FieldError = string | null;

export interface PatientPersonalInfo {
  email: string;
  fullName: string;
  dob: string;
  unit: string;
  street: string;
  subdivision: string;
  barangay: string;
  city: string;
  province: string;
  postal: string;
}

export type PatientPersonalInfoErrors = Record<
  keyof PatientPersonalInfo,
  FieldError
>;

export function validatePatientPersonalInfo(
  v: PatientPersonalInfo,
): PatientPersonalInfoErrors {
  return {
    email: isEmail(v.email) ? null : "Enter a valid email address.",
    fullName: isFullName(v.fullName)
      ? null
      : "Enter your full name (letters only, 2-100 chars).",
    dob: isValidDOB(v.dob)
      ? null
      : "Enter a valid date of birth (13+ years old).",
    unit: isRequiredText(v.unit) ? null : "Required.",
    street: isRequiredText(v.street) ? null : "Required.",
    subdivision: isRequiredText(v.subdivision) ? null : "Required.",
    barangay: isRequiredText(v.barangay, LIMITS.city) ? null : "Required.",
    city: isRequiredText(v.city, LIMITS.city) ? null : "Required.",
    province: isRequiredText(v.province, LIMITS.province) ? null : "Required.",
    postal: isPostalCode(v.postal) ? null : "Enter a valid postal code.",
  };
}

export function hasErrors(errors: Record<string, FieldError>): boolean {
  return Object.values(errors).some((e) => e !== null);
}
