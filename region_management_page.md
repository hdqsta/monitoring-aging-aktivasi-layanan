# Region Management Page Design Prompt

## Purpose
Design a clean, professional, and intuitive "Region Management" page. This page lists "PIC Sub Bidang" categories derived from projects, showing project counts and providing management actions.

## Visual Vibe
- **Professional & Clean:** High-density list with clear separation and modern typography (Inter).
- **Consistent Branding:** Use the Slate-900 for text, Blue-600 for primary actions, and Red-600 for destructive actions.
- **Modern Layout:** White background container with rounded corners (16px), subtle borders (Slate-100), and soft shadows.

## Key Components & Layout

### 1. Header Section
- **Page Title:** "Manajemen Wilayah" (Bold, Slate-900).
- **Description:** "Kelola dan tinjau sebaran proyek berdasarkan PIC Sub Bidang."
- **Visual Aid:** A subtle icon (Map/Globe) next to the title.

### 2. Region List Table
- **Headers:** "PIC Sub Bidang", "Jumlah Proyek", "Aksi". Use Slate-50 background and uppercase tracking-widest text for headers.
- **Row Styling:**
  - **PIC Sub Bidang:** Semi-bold Slate-900.
  - **Project Count:** Pill-shaped badge (Blue-50 background, Blue-700 text) for readability.
  - **Actions:** Clean "Manage Projects" or "Delete Projects" link/button (Red-600 text).

### 3. Management/Delete Modal
- **Title:** "Kelola Proyek Wilayah" (Bold, Slate-900).
- **Context:** Clear indicator of how many projects are in the selected region.
- **Selection List:** A modern list of projects with checkboxes, using a clean overflow container.
- **Footer Actions:** "Pilih Semua" toggle, "Batal" (Slate-500), and "Hapus Terpilih" (Red-600 button).

## Technical Requirements
- **Framework:** HTML/CSS with Tailwind CSS.
- **Typography:** Inter sans-serif.
- **Interactions:** Hover effects on rows, smooth modal transitions, and responsive design.
