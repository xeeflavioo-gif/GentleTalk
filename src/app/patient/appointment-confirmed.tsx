import { lazyScreen } from "../../features/_shared/lazyScreen";

export default lazyScreen(
  () => import("../../features/patient/screens/AppointmentConfirmedScreen"),
  "PatientAppointmentConfirmedScreen",
);