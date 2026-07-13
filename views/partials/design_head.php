<?php
/** Shared design-system head (desainui.md tokens). */
use App\Core\App;
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($title ?? 'SPK KIP Kuliah') ?> — UIGM</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<script>
tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        "surface-container": "#edeeef",
        "tertiary-container": "#87000a",
        "secondary": "#0058be",
        "inverse-primary": "#b6c4ff",
        "surface-tint": "#4059aa",
        "primary-fixed": "#dce1ff",
        "inverse-surface": "#2e3132",
        "surface": "#f8f9fa",
        "on-background": "#191c1d",
        "on-primary": "#ffffff",
        "surface-container-lowest": "#ffffff",
        "on-tertiary-container": "#ff8b80",
        "background": "#f8f9fa",
        "outline": "#757682",
        "surface-variant": "#e1e3e4",
        "surface-container-low": "#f3f4f5",
        "surface-container-high": "#e7e8e9",
        "on-primary-container": "#90a8ff",
        "secondary-container": "#2170e4",
        "tertiary-fixed": "#ffdad6",
        "primary": "#00236f",
        "on-secondary-fixed-variant": "#004395",
        "secondary-fixed": "#d8e2ff",
        "on-primary-fixed-variant": "#264191",
        "surface-dim": "#d9dadb",
        "error-container": "#ffdad6",
        "on-tertiary": "#ffffff",
        "surface-container-highest": "#e1e3e4",
        "on-surface": "#191c1d",
        "on-primary-fixed": "#00164e",
        "on-tertiary-fixed-variant": "#93000b",
        "inverse-on-surface": "#f0f1f2",
        "on-secondary-fixed": "#001a42",
        "on-surface-variant": "#444651",
        "outline-variant": "#c5c5d3",
        "error": "#ba1a1a",
        "on-error": "#ffffff",
        "secondary-fixed-dim": "#adc6ff",
        "tertiary-fixed-dim": "#ffb4ab",
        "on-tertiary-fixed": "#410002",
        "surface-bright": "#f8f9fa",
        "tertiary": "#5d0004",
        "primary-container": "#1e3a8a",
        "on-secondary": "#ffffff",
        "on-secondary-container": "#fefcff",
        "on-error-container": "#93000a",
        "primary-fixed-dim": "#b6c4ff"
      },
      borderRadius: {
        DEFAULT: "0.125rem",
        lg: "0.25rem",
        xl: "0.5rem",
        full: "0.75rem"
      },
      spacing: {
        xs: "4px",
        sm: "8px",
        md: "16px",
        lg: "24px",
        xl: "32px",
        "2xl": "48px",
        "3xl": "64px",
        gutter: "24px",
        "margin-mobile": "16px",
        "margin-desktop": "40px",
        base: "4px"
      },
      fontFamily: {
        sans: ["Inter", "sans-serif"]
      },
      fontSize: {
        "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }],
        "headline-md": ["24px", { lineHeight: "32px", fontWeight: "600" }],
        "section-label": ["12px", { lineHeight: "16px", letterSpacing: "0.05em", fontWeight: "700" }],
        "headline-sm": ["20px", { lineHeight: "28px", fontWeight: "600" }],
        "label-sm": ["12px", { lineHeight: "16px", fontWeight: "500" }],
        "display-lg": ["48px", { lineHeight: "56px", letterSpacing: "-0.02em", fontWeight: "700" }],
        "body-sm": ["14px", { lineHeight: "20px", fontWeight: "400" }],
        "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
        "display-lg-mobile": ["32px", { lineHeight: "40px", letterSpacing: "-0.01em", fontWeight: "700" }],
        "label-md": ["14px", { lineHeight: "20px", fontWeight: "500" }]
      }
    }
  }
};
</script>
<style>
  body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }
  .material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
  }
  .input-focus-state:focus {
    outline: none;
    box-shadow: 0 0 0 2px #ffffff, 0 0 0 4px #3b82f6;
  }
  @media print {
    .no-print { display: none !important; }
    .sidebar, .app-topbar { display: none !important; }
    .app-main, main { margin: 0 !important; padding: 0 !important; }
    .print-logo { display: block !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  }
</style>
