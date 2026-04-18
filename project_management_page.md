# Project Management Page Design Prompt

## Purpose
Design a high-performance, professional, and visually engaging "Project Management" list view. The page should handle large amounts of data efficiently while providing intuitive filtering and bulk action capabilities.

## Visual Vibe
- **Professional & Organized:** High-density data representation that remains readable.
- **Consistent with Dashboard:** Use the same color palette (Slate, Blue, Emerald, Amber, Orange, Red) and typography (Inter).
- **Clean Containers:** White background for the main content area with subtle Slate-100 borders and soft shadows.
- **Modern Interactions:** Hover effects on rows, smooth transitions for filters, and clear visual feedback for selection.

## Key Components & Layout

### 1. Header & Global Actions
- **Page Title:** "Manajemen Proyek" (Bold, Slate-900).
- **Sub-header:** Brief description: "Kelola, filter, dan pantau status aktivasi seluruh proyek."
- **Primary Actions:** 
  - "+ Tambah Proyek" (Blue-600 button with icon).
  - "Import Data" (White button with Green-600 icon/border).

### 2. Advanced Filtering Section
- **Search Bar:** Large, prominent search input with a magnifying glass icon.
- **Filter Pills/Dropdowns:** Inline, horizontal layout for:
  - Wilayah (PIC Sub Bidang)
  - Status (On Progress, Terkendala, Selesai)
  - Aging Level (On Track, Warning, Critical, Overdue)
  - Kendala PA
- **Reset Button:** Discrete but accessible red-text link or button.

### 3. Bulk Action Bar (Contextual)
- **Selection State:** A sticky or prominent bar that appears when rows are selected.
- **Actions:** "Hapus Terpilih" (Red-600), "Export Selected" (Slate-600).
- **Selected Count:** "X projects selected" label.

### 4. High-Performance Data Table
- **Sticky Header:** Slate-50 background with uppercase, tracking-widest column headers.
- **Column Density:** Optimized spacing to fit: IDPA, Produk, Customer, Alamat (truncated), Jenis Mutasi, Target Aktivasi, Target RFS, Status PA, Status Instalasi, PTL, Disposisi PTL, Kendala PA, Umur, Overdue, Status.
- **Data Styling:**
  - **IDPA:** Bold Blue-600 text.
  - **Dates:** Neutral Slate-600, formatted clearly.
  - **Status Badges:** Consistent with dashboard (Emerald, Amber, Red).
  - **Aging Badges:** Colorful, pill-shaped badges (Emerald, Amber, Orange, Red).
  - **Overdue Column:** Highlight red text if > 0.
- **Row Hover:** Soft Slate-50 background on hover.

### 5. Detail Modal (Slide-over or Overlay)
- **Content:** Deep-dive into project details (loaded via AJAX).
- **Styling:** Clean sections with labels and values, activity logs, and quick edit actions.

## Technical Requirements
- **Framework:** HTML/CSS with Tailwind CSS.
- **Typography:** Inter sans-serif.
- **Icons:** SVG icons (Lucide or Heroicons style).
- **Responsive:** Optimized for wide screens but usable on smaller monitors with horizontal scrolling.
