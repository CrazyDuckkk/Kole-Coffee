---
name: Artisanal Brew Aesthetic
colors:
  surface: '#fef9ed'
  surface-dim: '#dedace'
  surface-bright: '#fef9ed'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f8f3e7'
  surface-container: '#f2eee2'
  surface-container-high: '#ede8dc'
  surface-container-highest: '#e7e2d6'
  on-surface: '#1d1c15'
  on-surface-variant: '#534436'
  inverse-surface: '#323029'
  inverse-on-surface: '#f5f0e4'
  outline: '#857464'
  outline-variant: '#d8c3b1'
  surface-tint: '#895100'
  primary: '#864f00'
  on-primary: '#ffffff'
  primary-container: '#a86500'
  on-primary-container: '#fffbff'
  inverse-primary: '#ffb86c'
  secondary: '#7b5735'
  on-secondary: '#ffffff'
  secondary-container: '#fdcba1'
  on-secondary-container: '#785433'
  tertiary: '#974228'
  on-tertiary: '#ffffff'
  tertiary-container: '#b65a3e'
  on-tertiary-container: '#fffbff'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#ffdcbc'
  primary-fixed-dim: '#ffb86c'
  on-primary-fixed: '#2c1600'
  on-primary-fixed-variant: '#683c00'
  secondary-fixed: '#ffdcc1'
  secondary-fixed-dim: '#eebd94'
  on-secondary-fixed: '#2e1500'
  on-secondary-fixed-variant: '#613f20'
  tertiary-fixed: '#ffdbd1'
  tertiary-fixed-dim: '#ffb59f'
  on-tertiary-fixed: '#3a0a00'
  on-tertiary-fixed-variant: '#7b2e16'
  background: '#fef9ed'
  on-background: '#1d1c15'
  surface-variant: '#e7e2d6'
typography:
  display-lg:
    fontFamily: Playfair Display
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Playfair Display
    fontSize: 36px
    fontWeight: '700'
    lineHeight: 42px
  headline-md:
    fontFamily: Playfair Display
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
  headline-sm:
    fontFamily: Playfair Display
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  body-lg:
    fontFamily: Be Vietnam Pro
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Be Vietnam Pro
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  label-md:
    fontFamily: Be Vietnam Pro
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.05em
  label-sm:
    fontFamily: Be Vietnam Pro
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 4px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 40px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 64px
---

## Brand & Style

This design system embodies the warmth of a sun-drenched coffee house. It is grounded in an **Artisanal/Tactile** aesthetic that blends organic textures with contemporary precision. The goal is to evoke the sensory experience of a specialty roastery: the smell of fresh grounds, the warmth of a ceramic mug, and the precision of a pour-over.

The personality is approachable yet expert—avoiding industrial coldness in favor of handcrafted character. Soft shadows, warm lighting effects, and subtle grain textures should be applied to backgrounds to provide a paper-like quality that distinguishes the digital interface from generic SaaS platforms.

## Colors

The palette is derived from the lifecycle of a coffee bean, from earth to roast.

- **Primary (Caramel):** Used for primary calls to action, active states, and focus indicators. It represents the "golden" moment of a perfect brew.
- **Secondary (Espresso):** Used for high-level navigation, sidebars, and primary headlines. It provides the grounding weight and legibility necessary for an authoritative brand.
- **Tertiary (Terracotta):** Reserved for highlights, badges, and notification accents. It adds a subtle earthy vibrance.
- **Background & Surfaces:** The main canvas is a soft cream (#FDF8EC). Interactive cards and containers use pure white (#FFFFFF) to pop against the cream, defined by thin, low-contrast cream borders rather than harsh shadows.

## Typography

The typographic system creates a dialogue between the "Editorial" and the "Functional." 

**Playfair Display** is used for headlines to convey an artisanal, premium feel. It should be typeset with slightly tighter letter-spacing in larger formats. 

**Be Vietnam Pro** provides a warm, contemporary contrast for body copy. Its humanist terminals and soft curves mirror the organic nature of the brand. Use "Label-SM" for metadata—such as roast dates or origin altitudes—with increased letter-spacing and uppercase styling for a "stamped" or "packaged" look.

## Layout & Spacing

This design system utilizes a **Fluid Grid** with generous margins to mimic the layout of a premium lifestyle magazine. 

- **Desktop:** 12-column grid with 64px outer margins. Content should be centered with a max-width of 1280px to maintain readability.
- **Mobile:** 4-column grid with 16px margins. 
- **Rhythm:** Use an 8px base grid for component alignment. Vertical spacing between sections should be expansive (using the `xl` spacing token) to allow the "cream" background to breathe, creating a sense of calm.

## Elevation & Depth

Depth is conveyed through **Tonal Layering** and **Soft Diffusion**. 

- **Level 0 (Base):** The Cream (#FDF8EC) background.
- **Level 1 (Cards):** White (#FFFFFF) surfaces with a 1px border (#E8DCC4). Instead of standard shadows, use a subtle 4px blur with 5% opacity of the Secondary color (Espresso) to ground the elements.
- **Level 2 (Dropdowns/Modals):** Increased shadow spread (12px blur) to suggest a physical object resting on the page.

Apply a "Bean-Grain" SVG dot pattern at 5% opacity to the Cream background to give it a tactile, recycled-paper texture.

## Shapes

The shape language is consistently soft and organic. 

- **Standard Elements:** Buttons, input fields, and cards use a 0.5rem (8px) radius. 
- **Featured Elements:** "Our Story" or "Roaster Choice" cards may use larger 1.5rem radii to emphasize a friendlier, softer appearance.
- **Interactive States:** On hover, buttons should not only change color but may slightly increase in roundedness (e.g., from 8px to 12px) for a "squishy," tactile feedback.

## Components

### Buttons
Primary buttons use the Caramel background with white text. Secondary buttons use an Espresso outline with Espresso text. All buttons should have a subtle 1px "inner glow" or top border highlight to look slightly 3D/tactile.

### Roast Level Indicator
A signature component: A horizontal bar using a linear gradient from Cream (#FDF8EC) to Caramel (#C97F22) to Espresso (#5E3D1E). A circular "bean" icon acts as the pointer to indicate where a specific coffee sits on the roast spectrum.

### Cards
Cards for coffee products should feature the Espresso text for the title (Playfair Display) and the Caramel text for the price. Use the Terracotta color for "Limited Edition" or "New Arrival" badges.

### Input Fields
Inputs should have a White background and a Cream border. On focus, the border transitions to Caramel and a soft 2px outer glow of Caramel at 20% opacity is applied.

### Lists & Navigation
Sidebar navigation uses the Espresso background. Active links should be indicated by a Terracotta vertical bar on the left and a transition to a slightly lighter Espresso shade.