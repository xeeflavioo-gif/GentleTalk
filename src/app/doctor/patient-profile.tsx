import { lazyScreen } from "../../features/_shared/lazyScreen";

export default lazyScreen(
  () => import("../../features/doctor/screens/PatientProfileScreen"),
  "DoctorPatientProfileScreen",
);
