import { useCallback, useMemo, useState } from "react";
import type { z, ZodTypeAny } from "zod";

interface UseZodFormResult<T extends ZodTypeAny> {
  values: z.input<T>;
  setValues: React.Dispatch<React.SetStateAction<z.input<T>>>;
  setField: <K extends keyof z.input<T>>(key: K) => (value: z.input<T>[K]) => void;
  touch: (key: keyof z.input<T>) => void;
  isValid: boolean;
  data: z.output<T> | null;
  errorFor: (key: keyof z.input<T>) => string | null;
  submit: (cb: (data: z.output<T>) => void) => boolean;
  reset: (next?: z.input<T>) => void;
}

// Lightweight form helper around a Zod schema: tracks values, per-field touched
// state, and exposes errors only after a field is blurred or a submit attempt
// is made. Avoids pulling in react-hook-form for a few screens.
export function useZodForm<T extends ZodTypeAny>(
  schema: T,
  initial: z.input<T>,
): UseZodFormResult<T> {
  const [values, setValues] = useState<z.input<T>>(initial);
  const [touched, setTouched] = useState<Record<string, boolean>>({});
  const [submitAttempted, setSubmitAttempted] = useState(false);

  const result = useMemo(() => schema.safeParse(values), [values, schema]);

  const setField = useCallback(
    <K extends keyof z.input<T>>(key: K) =>
      (value: z.input<T>[K]) =>
        setValues(
          (s) =>
            ({
              ...(s as Record<string, unknown>),
              [key]: value,
            }) as z.input<T>,
        ),
    [],
  );

  const touch = useCallback(
    (key: keyof z.input<T>) =>
      setTouched((t) => ({ ...t, [String(key)]: true })),
    [],
  );

  const errorFor = useCallback(
    (key: keyof z.input<T>) => {
      const shouldShow = touched[String(key)] || submitAttempted;
      if (!shouldShow || result.success) return null;
      const issue = result.error.issues.find((i) => i.path[0] === key);
      return issue?.message ?? null;
    },
    [touched, submitAttempted, result],
  );

  const submit = useCallback(
    (cb: (data: z.output<T>) => void): boolean => {
      setSubmitAttempted(true);
      if (result.success) {
        cb(result.data);
        return true;
      }
      return false;
    },
    [result],
  );

  const reset = useCallback((next?: z.input<T>) => {
    if (next) setValues(next);
    setTouched({});
    setSubmitAttempted(false);
  }, []);

  return {
    values,
    setValues,
    setField,
    touch,
    isValid: result.success,
    data: result.success ? result.data : null,
    errorFor,
    submit,
    reset,
  };
}
