# User Management Page Design Prompt

## Purpose
Design a clean, secure, and professional "User Management" page. This page allows administrators to manage users, roles, and assignments (PTL, Regions) with ease.

## Visual Vibe
- **Professional & Secure:** Modern layout with clear visual hierarchy and high-density information.
- **Consistent Branding:** Use the same Slate, Blue, and accent color palette (Purple for Admin, Emerald for PTL) and Inter typography.
- **Modern Container:** White background container with rounded corners (16px), subtle Slate-100 borders, and soft shadow depth.

## Key Components & Layout

### 1. Header Section
- **Page Title:** "Manajemen Pengguna" (Bold, Slate-900).
- **Sub-header:** "Kelola akses dan peranan pengguna dalam sistem."
- **Primary Action:** "+ Tambah Pengguna" (Blue-600 button with a User icon).

### 2. User Data Table
- **Headers:** "Nama", "Email", "Role", "PTL", "Wilayah", "Aksi". Slate-50 background with uppercase tracking-widest text.
- **Row Styling:**
  - **User Info:** Name (Semi-bold Slate-900) and Email (Small, Slate-500).
  - **Role Badges:** 
    - Admin: Purple-100 background, Purple-700 text.
    - Staff Aktivasi: Blue-100 background, Blue-700 text.
    - PTL: Emerald-100 background, Emerald-700 text.
  - **Assignments:** PTL Name and Region Name in clean Slate-600 text.
  - **Aksi:** Modern "Delete" icon/button (Red-600) with a subtle hover effect.

### 3. User Creation Modal
- **Title:** "Tambah Pengguna Baru" (Bold, Slate-900).
- **Form Layout:** Clean, stacked inputs with floating labels or clear bold labels.
- **Inputs:** Name, Email, Password, Role (Dropdown).
- **Conditional Field:** A smooth transition for the "Nama PTL" dropdown when the "PTL" role is selected.
- **Footer Actions:** "Batal" (Slate-500) and "Simpan Pengguna" (Blue-600 button).

## Technical Requirements
- **Framework:** HTML/CSS with Tailwind CSS.
- **Typography:** Inter sans-serif.
- **Interactions:** Smooth modal entry/exit, interactive role badges, and responsive table design.
