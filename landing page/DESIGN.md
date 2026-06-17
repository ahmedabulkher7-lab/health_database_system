---
name: Clinical Intelligence System
colors:
  surface: '#f9f9ff'
  surface-dim: '#cfdaf2'
  surface-bright: '#f9f9ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f0f3ff'
  surface-container: '#e7eeff'
  surface-container-high: '#dee8ff'
  surface-container-highest: '#d8e3fb'
  on-surface: '#111c2d'
  on-surface-variant: '#434655'
  inverse-surface: '#263143'
  inverse-on-surface: '#ecf1ff'
  outline: '#737686'
  outline-variant: '#c3c6d7'
  surface-tint: '#0053db'
  primary: '#004ac6'
  on-primary: '#ffffff'
  primary-container: '#2563eb'
  on-primary-container: '#eeefff'
  inverse-primary: '#b4c5ff'
  secondary: '#006c49'
  on-secondary: '#ffffff'
  secondary-container: '#6cf8bb'
  on-secondary-container: '#00714d'
  tertiary: '#784b00'
  on-tertiary: '#ffffff'
  tertiary-container: '#996100'
  on-tertiary-container: '#ffeedd'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dbe1ff'
  primary-fixed-dim: '#b4c5ff'
  on-primary-fixed: '#00174b'
  on-primary-fixed-variant: '#003ea8'
  secondary-fixed: '#6ffbbe'
  secondary-fixed-dim: '#4edea3'
  on-secondary-fixed: '#002113'
  on-secondary-fixed-variant: '#005236'
  tertiary-fixed: '#ffddb8'
  tertiary-fixed-dim: '#ffb95f'
  on-tertiary-fixed: '#2a1700'
  on-tertiary-fixed-variant: '#653e00'
  background: '#f9f9ff'
  on-background: '#111c2d'
  surface-variant: '#d8e3fb'
typography:
  display-lg:
    fontFamily: Inter
    fontSize: 36px
    fontWeight: '700'
    lineHeight: 44px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Inter
    fontSize: 28px
    fontWeight: '600'
    lineHeight: 36px
    letterSpacing: -0.01em
  headline-md:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  title-lg:
    fontFamily: Inter
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  title-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '600'
    lineHeight: 24px
  body-lg:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 26px
  body-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-md:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
    letterSpacing: 0.05em
  caption:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '400'
    lineHeight: 16px
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  base: 4px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  2xl: 48px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 32px
  max-width: 1440px
---

## Brand & Style
The design system is engineered to evoke **absolute trust, clinical precision, and institutional stability**. Targeted at healthcare professionals and administrators, the UI prioritizes data density without sacrificing legibility. 

The aesthetic follows a **Corporate Modern** style with a focus on "Clear-Space" architecture—utilizing ample whitespace to reduce cognitive load during critical decision-making. It avoids unnecessary ornamentation, favoring a systematic approach where every element has a functional purpose. The emotional response is one of calm efficiency and modern reliability, bridging the gap between legacy medical software and contemporary high-end SaaS.

## Colors
This design system utilizes a palette rooted in "Medical Blue" (#2563EB) to establish authority and trust. "Healthcare Green" (#10B981) is reserved for "Safe" states, successful data validation, and positive health trends. 

- **Primary**: Used for main actions, active navigation states, and primary branding.
- **Secondary**: Used for confirmation actions and health-related metrics.
- **Background**: A cool-toned slate (#F8FAFC) to reduce eye strain during long sessions.
- **Surface**: Pure white (#FFFFFF) is used for cards and data containers to create a distinct "paper-like" layer over the background.
- **Text**: Deep slate (#10B981) ensures high contrast and accessibility compliance.

## Typography
The design system relies exclusively on **Inter** for its systematic, utilitarian, and highly legible qualities. The scale is built on a tight 4px baseline grid to ensure alignment across data-heavy tables and dashboards.

- **Headlines**: Use semibold weights with slight negative letter-spacing to feel modern and "locked-in."
- **Body**: Optimized for long-form medical records and reports. `body-md` (14px) is the workhorse size for dashboard content.
- **Labels**: Small, uppercase, and slightly tracked out for categorizing data without competing with primary content.

## Layout & Spacing
The design system employs a **Fixed-Fluid Hybrid Grid**. On desktop, the main content area follows a 12-column grid with a 24px gutter, constrained to a 1440px max-width to maintain readability. 

- **Sidebar**: A fixed 260px navigation rail on the left.
- **Margins**: 32px on desktop to allow the UI to "breathe," scaling down to 16px on mobile.
- **Rhythm**: All vertical spacing between components must be a multiple of 8px (sm, md, lg) to maintain a disciplined visual cadence.

## Elevation & Depth
Depth is conveyed through **Tonal Layering** and **Ambient Shadows**. This design system uses a "Stacking" philosophy:

1.  **Level 0 (Background):** #F8FAFC - The base canvas.
2.  **Level 1 (Cards/Surface):** White surface with a `1px` stroke in #E2E8F0 and a very soft, diffused shadow (0px 2px 4px rgba(30, 41, 59, 0.05)).
3.  **Level 2 (Modals/Popovers):** Higher elevation with a more pronounced shadow (0px 10px 15px rgba(30, 41, 59, 0.1)) to draw focus.

The use of semi-transparent "Glassmorphism" is strictly forbidden to maintain clinical clarity. Outlines are preferred over heavy shadows to define boundaries.

## Shapes
The shape language is **Soft (0.25rem / 4px base)**. This provides a professional, "software" feel that is more approachable than sharp corners but more serious than highly rounded "consumer" apps. 

- **Standard Elements**: 4px radius (Buttons, Input fields, Checkboxes).
- **Large Elements**: 8px radius (Cards, Modals, Section containers).
- **Data Tags**: Fully rounded (Pill) to distinguish them from interactive buttons.

## Components
- **Buttons**: Primary buttons use a solid #2563EB fill with white text. Secondary buttons use a white fill with a #E2E8F0 border and primary text. 
- **Input Fields**: Ghost-style borders (#E2E8F0) that shift to Primary Blue on focus. Labels are always positioned above the field for clarity.
- **Status Chips**: Small, low-saturation backgrounds with high-saturation text (e.g., Success: Light Green bg, Dark Green text).
- **Data Tables**: Zero-border on sides, subtle horizontal dividers only. Rows use a slight hover state (#F1F5F9) to assist eye tracking.
- **Cards**: Minimalist containers. Header sections within cards should be separated by a subtle 1px divider if they contain actions.
- **Checkboxes**: Squared with a 4px radius, using the Primary color for the checked state.