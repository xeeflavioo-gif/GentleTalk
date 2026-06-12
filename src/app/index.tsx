import { lazyScreen } from "../features/_shared/lazyScreen";

export default lazyScreen(
  () => import("../features/onboarding/screens/OnboardingScreen"),
  "OnboardingScreen",
);
