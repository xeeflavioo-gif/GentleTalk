import { lazyScreen } from "../features/_shared/lazyScreen";

export default lazyScreen(
  () => import("../features/auth/screens/ChooseAccountScreen"),
  "ChooseAccountScreen",
);
