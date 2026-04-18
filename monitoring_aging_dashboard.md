# Monitoring Aging Activation Dashboard Design Prompt

## Purpose
Design a comprehensive, professional, and high-impact web-based dashboard for monitoring the aging of service activation projects. The goal is to provide a clear, real-time overview of project statuses, aging levels, and potential bottlenecks to enable rapid decision-making.

## Visual Vibe
- **Professional & Data-Driven:** Clean, modern, and trustworthy.
- **Vibrant & Intuitive:** Use a color-coded system for aging levels (Emerald for On Track, Amber for Warning, Orange for Critical, Red for Overdue).
- **Modern UI:** Minimalist sans-serif typography (Inter), subtle shadows, and rounded corners (border-radius: 12px).
- **Layout:** Responsive sidebar navigation with a spacious main content area.

## Key Components & Layout

### 1. Header Section
- **Breadcrumbs:** Home > Dashboard.
- **Dashboard Title:** "Monitoring Aging & Aktivasi Layanan".
- **Dynamic Timestamp:** "Last updated: [Current Time]".
- **Global Actions:** "Import Projects" (primary button) and "All Projects" (secondary button).

### 2. Primary KPI Cards (Top Row)
Four high-impact cards displaying:
- **Total Proyek:** Large bold number with a neutral blue icon.
- **On Progress:** With a progress bar showing the percentage of total.
- **Terkendala (Issues):** Highlighted with a red warning icon if > 0.
- **Selesai (Completed):** With a completion rate percentage.

### 3. Aging Status Row (High Urgency)
Gradient cards with large typography and illustrative background icons:
- **On Track:** Emerald gradient, "Tepat Waktu" label.
- **Warning:** Amber gradient, "Mendekati Deadline" label.
- **Critical:** Orange gradient, "Melebihi Target" label.
- **Overdue:** Red gradient, "Sangat Terlambat" label.

### 4. Data Visualization Row
- **Status Distribution (Left):** A clean doughnut chart with a center label showing the total number of projects.
- **Aging Level Distribution (Right):** A doughnut chart focusing on active (non-completed) projects.

### 5. Detailed Analytics Row
- **Projects per PIC Sub Bidang:** A modern bar chart with custom bar styling.
- **Constraints Distribution:** A doughnut chart paired with a detailed HTML table legend showing counts and percentages.

### 6. Urgent Action Tables
- **Oldest Projects Table:** A clean table showing the top 10 projects with the highest "Umur (Hari)". Columns: Project No., Customer (with product name subtitle), Region, Status (badge), Age (bold), and Level (badge).
- **Overdue Projects Table:** Highlighting projects where target activation has passed. Use a soft red background for the top 3 most urgent items.

## Interactions
- **Hover States:** Subtle scale-up and shadow increase on cards.
- **Badges:** Use consistent pill-shaped badges for statuses and aging levels.
- **Tooltips:** Detailed information on chart hover.

## Technical Requirements
- **Framework:** HTML/CSS with Tailwind CSS.
- **Charts:** Chart.js styling.
- **Typography:** Inter sans-serif.
