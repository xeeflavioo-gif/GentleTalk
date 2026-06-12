import { useSyncExternalStore } from "react";

// In-memory appointments store — same pattern as the verification store. When
// a backend lands, back these reads/writes with the API + query cache.
export type SessionType = "online" | "in-person";
export type AppointmentStatus = "upcoming" | "completed" | "cancelled";

export interface Appointment {
  id: string;
  doctorId: string;
  doctorName: string;
  doctorSpecialty: string;
  doctorInitials: string;
  date: string; // ISO yyyy-mm-dd
  time: string; // "10:00 AM"
  sessionType: SessionType;
  status: AppointmentStatus;
}

let appointments: Appointment[] = [
  {
    id: "appt-1",
    doctorId: "maria-santos",
    doctorName: "Dr. Maria Santos",
    doctorSpecialty: "Psychiatrist",
    doctorInitials: "MS",
    date: "2026-06-26",
    time: "10:00 AM",
    sessionType: "online",
    status: "upcoming",
  },
  {
    id: "appt-2",
    doctorId: "kyle-ramos",
    doctorName: "Dr. Kyle Ramos",
    doctorSpecialty: "Psychologist",
    doctorInitials: "KR",
    date: "2026-07-10",
    time: "02:00 PM",
    sessionType: "in-person",
    status: "upcoming",
  },
  {
    id: "appt-3",
    doctorId: "juan-dela-cruz",
    doctorName: "Dr. Juan Dela Cruz",
    doctorSpecialty: "Counselor",
    doctorInitials: "JD",
    date: "2026-05-12",
    time: "09:00 AM",
    sessionType: "online",
    status: "completed",
  },
];

const listeners = new Set<() => void>();

function emit() {
  // New array identity so useSyncExternalStore detects the change.
  appointments = [...appointments];
  listeners.forEach((l) => l());
}

function subscribe(listener: () => void) {
  listeners.add(listener);
  return () => {
    listeners.delete(listener);
  };
}

function getSnapshot() {
  return appointments;
}

export function useAppointments(): Appointment[] {
  return useSyncExternalStore(subscribe, getSnapshot, getSnapshot);
}

export function getAppointment(id: string | undefined): Appointment | undefined {
  return appointments.find((a) => a.id === id);
}

export function addAppointment(data: Omit<Appointment, "id" | "status">): string {
  const id = `appt-${Date.now()}`;
  appointments.push({ ...data, id, status: "upcoming" });
  emit();
  return id;
}

export function rescheduleAppointment(
  id: string,
  patch: Pick<Appointment, "date" | "time" | "sessionType">,
) {
  appointments = appointments.map((a) => (a.id === id ? { ...a, ...patch } : a));
  emit();
}

export function cancelAppointment(id: string) {
  appointments = appointments.map((a) =>
    a.id === id ? { ...a, status: "cancelled" } : a,
  );
  emit();
}

// ---- date helpers (shared by the booking + list screens) ----

const longDateFormatter = new Intl.DateTimeFormat("en-US", {
  month: "long",
  day: "numeric",
  year: "numeric",
});

export function toISODate(d: Date): string {
  const y = d.getFullYear().toString().padStart(4, "0");
  const m = (d.getMonth() + 1).toString().padStart(2, "0");
  const day = d.getDate().toString().padStart(2, "0");
  return `${y}-${m}-${day}`;
}

export function parseISODate(iso: string): Date {
  const [y, m, d] = iso.split("-").map(Number);
  return new Date(y, m - 1, d);
}

export function formatLongDate(iso: string): string {
  return longDateFormatter.format(parseISODate(iso));
}

export const SESSION_LABEL: Record<SessionType, string> = {
  online: "Online Video Call",
  "in-person": "In-Person Visit",
};