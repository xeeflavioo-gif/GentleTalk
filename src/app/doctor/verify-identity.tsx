import { router } from "expo-router";
import { useEffect, useState } from "react";
import { ScrollView, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import { Stepper } from "../../components/forms/stepper";
import { UploadRow } from "../../components/forms/upload-row";
import { ScreenHeader } from "../../components/layout/screen-header";
import { Button } from "../../components/ui/button";
import { Checkbox } from "../../components/ui/checkbox";
import { LinkText } from "../../components/ui/link-text";
import {
  setVerificationStatus,
  useVerificationStatus,
} from "../../features/doctor/verification-status";

const STEPS = ["Personal Info", "Verification", "Complete"];

// Where to send a doctor who has already moved past the upload step.
const SUBMITTED_ROUTE = {
  pending: "/doctor/verification-pending",
  verified: "/doctor/verified",
} as const;

interface DocState {
  prc: boolean;
  id: boolean;
  diploma: boolean;
  cv: boolean;
}

export default function VerifyIdentity() {
  const [docs, setDocs] = useState<DocState>({
    prc: false,
    id: false,
    diploma: false,
    cv: false,
  });
  const [agreed, setAgreed] = useState(false);
  const status = useVerificationStatus();

  // Once documents are submitted this upload step no longer exists — redirect
  // to the progress / verified screen instead of letting it linger in history.
  useEffect(() => {
    if (status !== "unverified") {
      router.replace(SUBMITTED_ROUTE[status]);
    }
  }, [status]);

  const update = (key: keyof DocState) => setDocs((d) => ({ ...d, [key]: true }));

  const allUploaded = docs.prc && docs.id && docs.diploma && docs.cv;
  const canSubmit = allUploaded && agreed;

  // Don't flash the form while the redirect above is in flight.
  if (status !== "unverified") return null;

  return (
    <SafeAreaView className="flex-1 bg-white" edges={["top", "bottom"]}>
      <ScreenHeader title="Sign Up as Doctor" />

      <ScrollView
        className="flex-1"
        contentContainerClassName="px-6 pt-2 pb-6"
        showsVerticalScrollIndicator={false}
      >
        <Stepper steps={STEPS} currentStep={2} className="mb-6" />

        <Text className="text-[18px] font-semibold text-ink mb-1">
          Verify Your Identity
        </Text>
        <Text className="text-[13px] text-ink-muted mb-5">
          Please upload the required documents for verification.
        </Text>

        <UploadRow
          icon="credit-card"
          title="PRC ID"
          subtitle="Upload front or back"
          uploaded={docs.prc}
          onUpload={() => update("prc")}
        />
        <UploadRow
          icon="user-check"
          title="Valid Government ID"
          subtitle="e.g. Passport, Driver's License"
          uploaded={docs.id}
          onUpload={() => update("id")}
        />
        <UploadRow
          icon="award"
          title="Diploma / Certificate"
          subtitle="Your medical diploma"
          uploaded={docs.diploma}
          onUpload={() => update("diploma")}
        />
        <UploadRow
          icon="file-text"
          title="Curriculum Vitae (CV)"
          subtitle="Your updated CV"
          uploaded={docs.cv}
          onUpload={() => update("cv")}
        />

        <Checkbox checked={agreed} onChange={setAgreed} className="mt-3 mb-1">
          <Text className="text-[13px] leading-[20px] text-ink">
            I agree to the{" "}
            <LinkText url="https://example.com/terms">Terms of Service</LinkText>{" "}
            and{" "}
            <LinkText url="https://example.com/privacy">Privacy Policy</LinkText>
          </Text>
        </Checkbox>
      </ScrollView>

      <View className="px-6 pb-6 pt-2">
        {!allUploaded && (
          <Text className="text-[12px] text-ink-muted text-center mb-2">
            Please upload all 4 required documents to continue.
          </Text>
        )}
        <Button
          label="Submit for Verification"
          disabled={!canSubmit}
          onPress={() => setVerificationStatus("pending")}
        />
      </View>
    </SafeAreaView>
  );
}
