import { lazyScreen } from "../../features/_shared/lazyScreen";

export default lazyScreen(
  () => import("../../features/signup-patient/screens/AccountCreatedScreen"),
  "PatientAccountCreatedScreen",
);
