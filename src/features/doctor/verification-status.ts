import { useSyncExternalStore } from "react";

// Doctor account verification lifecycle. Lives in a tiny module-level store so
// the More tab, the verification flow, and any future gating can share one
// source of truth without a provider. Swap the backing store for a real
// session/query value once auth lands.
export type VerificationStatus = "unverified" | "pending" | "verified";

let status: VerificationStatus = "unverified";
const listeners = new Set<() => void>();

function emit() {
  listeners.forEach((listener) => listener());
}

export function setVerificationStatus(next: VerificationStatus) {
  if (next === status) return;
  status = next;
  emit();
}

function subscribe(listener: () => void) {
  listeners.add(listener);
  return () => {
    listeners.delete(listener);
  };
}

function getSnapshot() {
  return status;
}

export function useVerificationStatus(): VerificationStatus {
  return useSyncExternalStore(subscribe, getSnapshot, getSnapshot);
}