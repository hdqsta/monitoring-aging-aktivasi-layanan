# Data Import & Preview Design Prompt

## Purpose
Design a streamlined, secure, and professional "Data Import" experience. The process involves uploading an Excel file, previewing its contents, handling potential duplicates, and finally processing the import.

## Visual Vibe
- **Professional & Functional:** Focus on clarity, progress tracking, and secure data handling.
- **Consistent Branding:** Use the same Slate and Blue palette with Inter typography.
- **Clean Containers:** White background containers with rounded corners (16px), subtle Slate-100 borders, and soft shadows.
- **Vibrant Accents:** Use Green for success/confirm, Yellow for warnings/duplicates, and Blue for primary actions.

## Key Components & Layout

### 1. Upload Page (index.blade.php)
- **Header:** "Import Data Proyek" (Bold, Slate-900) with a supportive sub-title.
- **Modern Drag & Drop Zone:** 
  - Large, dashed border container (Slate-200).
  - Prominent "Cloud Upload" icon.
  - Interactive states (hover/dragover) with Blue-50 background.
  - Clear file type and size indicators (.xlsx, .xls, max 10MB).
- **Instructional Alert:** A Blue-themed alert box detailing the required Excel columns (17 strict columns).
- **Recent Activity/Stats:** A row of modern cards showing current database stats (Total Proyek, Selesai, Terkendala, Overdue).

### 2. Preview Page (preview.blade.php)
- **Header:** "Preview Data Import" with a "Back to Upload" link.
- **Duplicate Warning Alert:** A prominent Yellow-themed alert if duplicates are found, explaining the impact.
- **Configuration Card:** 
  - A clean card to select duplicate handling actions (Update or Skip).
  - Prominent "Import Data" (Green-600) and "Batal" buttons.
- **High-Density Data Table:** 
  - Sticky headers for 17+ columns.
  - Professional styling consistent with the Project Management table.
  - Horizontal scrolling support with a modern scrollbar.

## Technical Requirements
- **Framework:** HTML/CSS with Tailwind CSS and Alpine.js (for file drop interactions).
- **Typography:** Inter sans-serif.
- **Consistency:** Must align with the color palette, shadow depth, and badge styling of the updated dashboard and project list.
