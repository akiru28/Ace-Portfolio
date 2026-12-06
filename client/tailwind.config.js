/** @type {import('tailwindcss').Config} */
export default {
  darkMode: "class",
  content: [
    "./index.html",
    "./src/**/*.{js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        bg: "var(--bg)",
        panel: "var(--panel)",
        panel2: "var(--panel-2)",
        line: "var(--line)",
        purple: {
          DEFAULT: "#7c3aed",
          200: "#ede9fe",
          300: "#ddd6fe",
          400: "#a78bfa",
          500: "#7c3aed",
          600: "#6d28d9",
        },
        cyan: {
          DEFAULT: "#0ea5e9",
          100: "#e0f2fe",
          200: "#bae6fd",
          300: "#7dd3fc",
          400: "#38bdf8",
          500: "#0284c7",
          950: "#0c4a6e",
        },
        pink: {
          DEFAULT: "#ec4899",
          500: "#ec4899",
        },
        muted: "var(--muted)",
        soft: "var(--soft)",
      },
      fontFamily: {
        mono: ["'DM Mono'", "monospace"],
        display: ["'Space Grotesk'", "sans-serif"],
        body: ["'Sora'", "sans-serif"],
      },
      animation: {
        blink: "blink 1s steps(2) infinite",
        growbar: "growbar 1.2s ease both",
        float: "float 6s ease-in-out infinite",
        "pulse-slow": "pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite",
      },
      keyframes: {
        blink: {
          "50%": { opacity: "0" },
        },
        growbar: {
          from: { transform: "scaleX(0)" },
          to: { transform: "scaleX(1)" },
        },
        float: {
          "0%, 100%": { transform: "translateY(0)" },
          "50%": { transform: "translateY(-20px)" },
        },
      },
      backdropBlur: {
        xs: "2px",
      },
    },
  },
  plugins: [],
}
