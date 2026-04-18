# Navigation Bar Design Prompt

## Purpose
Design a modern, premium, and clean navigation bar that aligns with the "Monitoring Aging & Aktivasi Layanan" dashboard. The navigation should be intuitive, visually lightweight, and provide clear active states.

## Visual Vibe
- **Modern & Lightweight:** White background with a subtle border-b (Slate-100) or a glassmorphism effect (backdrop-blur).
- **Professional Typography:** Use Inter sans-serif with semi-bold weights for links.
- **Vibrant Active States:** Use a distinct Blue-600 underline or background accent for active links.
- **Clean Dropdowns:** Premium look for the user profile dropdown with subtle shadows and rounded corners (12px).

## Key Components & Layout

### 1. Brand/Logo Section
- **Logo:** Use the application logo with a clean, professional treatment.
- **App Name:** Optional small subtitle or "Monitoring Aging" next to the logo.

### 2. Main Navigation Links
- **Items:** Dashboard, Proyek, Import, Wilayah (Admin), Pengguna (Admin).
- **Interactions:**
  - **Inactive:** Slate-500 text, hover state with Blue-600 text and transition.
  - **Active:** Blue-600 text with a 2px horizontal bar (rounded) at the bottom.
  - **Icons:** Subtle 16px icons next to labels (optional but preferred for premium feel).

### 3. User Profile & Settings (Right Side)
- **Trigger:** User's name (Slate-900) with a chevron icon.
- **Dropdown Menu:**
  - **Items:** Profile (with icon), Log Out (with Red-600 icon).
  - **Styling:** White background, Slate-100 border, rounded-xl (12px), and soft shadow.

### 4. Responsive Design
- **Mobile Menu:** A clean, full-width or slide-down menu with large touch targets and clear section separators.
- **Hamburger Icon:** Modern, animated SVG menu icon.

## Technical Requirements
- **Framework:** HTML/CSS with Tailwind CSS and Alpine.js for interactivity.
- **Typography:** Inter sans-serif.
- **Consistency:** Must match the color palette and shadow depth of the updated dashboard.
