/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./src/**/*.{js,jsx,ts,tsx}"],
  presets: [require("nativewind/preset")],
  theme: {
    extend: {
      colors: {
        brand: {
          DEFAULT: "#2563EB",
          ink: "#1D4ED8",
        },
        ink: {
          DEFAULT: "#0F172A",
          muted: "#475569",
        },
        surface: "#F7F8FA",
        hairline: "#E5E7EB",
      },
      fontFamily: {
        sans: ["System"],
      },
    },
  },
  plugins: [],
};
