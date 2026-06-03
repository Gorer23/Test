tailwind.config = {
  theme: {
    extend: {
      colors: {
        "pixel-blue": "#2563EB",       // новый синий primary (bright blue)
        "pixel-blue-dark": "#1D4ED8",  // более тёмный синий для hover/active
        "pixel-blue-light": "#60A5FA", // светлый синий акцент

        "pixel-cream": "#1F2937",      // тёмный текст (почти чёрный для хорошей читаемости)
        "pixel-muted": "#6B7280",      // muted text (серый)
        "pixel-light": "#F3F4F6",      // светлые блоки / secondary bg
        "pixel-white": "#FFFFFF",      // основной светлый фон

        "discovery-red": "#2563EB",    // danger / красный для ошибок (оставил яркий красный)
      },

      backgroundImage: {
        "space-dots":
          "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64'%3E%3Cg fill='%23333' fill-opacity='0.15'%3E%3Ccircle cx='8' cy='8' r='1'/%3E%3Ccircle cx='40' cy='20' r='1'/%3E%3Ccircle cx='56' cy='12' r='1'/%3E%3Ccircle cx='28' cy='36' r='1'/%3E%3Ccircle cx='4' cy='44' r='1'/%3E%3Ccircle cx='52' cy='52' r='1'/%3E%3C/g%3E%3C/svg%3E\")",
      },

      borderRadius: {
        "2xl-plus": "1.25rem",
      },
    },

    fontFamily: {
      sans: ["Inter", "Poppins", "sans-serif"],
      display: ["DM Sans", "Montserrat", "sans-serif"],
      mono: ["JetBrains Mono", "monospace"],
    },
  },
};