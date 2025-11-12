# Project Flow Diagram - Visual Representation

## 🗺️ Website Navigation Flow

```
                    ┌─────────────────────┐
                    │   index.html        │
                    │   (HOME PAGE)       │
                    └──────────┬──────────┘
                               │
                ┌──────────────┼──────────────┐
                │              │              │
                ▼              ▼              ▼
        ┌──────────────┐ ┌──────────────┐ ┌──────────────┐
        │ services.html│ │ aboutus.html │ │  blogs.html  │
        │  (Services)  │ │  (About Us)  │ │   (Blog)     │
        └──────────────┘ └──────────────┘ └──────────────┘
                │              │              │
                └──────────────┼──────────────┘
                               │
                               ▼
                    ┌─────────────────────┐
                    │  contactus.html     │
                    │   (Contact)         │
                    └─────────────────────┘
```

## 📐 Page Structure Flow

### **All Pages Follow This Structure:**

```
┌─────────────────────────────────────────────┐
│          HEADER (Top Bar)                   │
│  • Contact Info (Email, Phone)             │
│  • Social Media Links                      │
└─────────────────────────────────────────────┘
┌─────────────────────────────────────────────┐
│          HEADER (Navigation)                │
│  • Logo                                     │
│  • Navigation Menu                          │
│  • Book Appointment Button                 │
│  • Mobile Menu Toggle                       │
└─────────────────────────────────────────────┘
┌─────────────────────────────────────────────┐
│          MAIN CONTENT                       │
│  (Varies by page)                           │
└─────────────────────────────────────────────┘
┌─────────────────────────────────────────────┐
│          FOOTER                             │
│  • Clinic Info                              │
│  • Quick Links                              │
│  • Services List                            │
│  • Contact Details                          │
│  • Social Media                             │
│  • Copyright                                │
└─────────────────────────────────────────────┘
┌─────────────────────────────────────────────┐
│          BACK TO TOP BUTTON                 │
│  (Appears on scroll)                        │
└─────────────────────────────────────────────┘
```

## 🔄 JavaScript Event Flow

```
Page Load
    ↓
DOM Ready
    ↓
┌─────────────────────────────────────┐
│  Initialize Event Listeners         │
│  • Navbar toggle                    │
│  • Navbar links (close on click)    │
│  • Scroll listener                  │
└─────────────────────────────────────┘
    ↓
┌─────────────────────────────────────┐
│  User Interactions                  │
│                                     │
│  1. Click Mobile Menu Button        │
│     → Toggle navbar.active          │
│     → Toggle nav-toggler.active     │
│                                     │
│  2. Click Nav Link                  │
│     → Close navbar                  │
│     → Navigate to page              │
│                                     │
│  3. Scroll Page                     │
│     → If scrollY >= 100px:          │
│       • Add 'active' to header      │
│       • Show back-to-top button     │
│     → If scrollY < 100px:           │
│       • Remove 'active' from header │
│       • Hide back-to-top button     │
└─────────────────────────────────────┘
```

## 📱 Responsive Behavior Flow

```
Desktop View (> 1024px)
    ↓
• Full navigation menu visible
• Multi-column layouts
• Side-by-side content sections
• All buttons and links visible

Tablet View (768px - 1024px)
    ↓
• Navigation menu visible
• Adjusted grid layouts
• Responsive image sizes
• Optimized spacing

Mobile View (< 768px)
    ↓
• Hamburger menu (hidden by default)
• Stacked layouts
• Full-width buttons
• Touch-friendly interactions
• Mobile menu toggle functionality
```

## 🎯 User Interaction Flow

```
User Arrives
    ↓
┌─────────────────────────────────────┐
│  View Home Page (index.html)        │
│  • See hero section                 │
│  • Read welcome message             │
│  • View staff members               │
└─────────────────────────────────────┘
    ↓
User Can Choose:
    ↓
┌──────────┬──────────┬──────────┬──────────┐
│ Services │ About Us │   Blog   │ Contact  │
└──────────┴──────────┴──────────┴──────────┘
    ↓          ↓          ↓          ↓
View 6      Learn      Read 3    Book
Services    About      Articles  Appointment
```

## 🎨 CSS Styling Flow

```
style.css
    ↓
┌─────────────────────────────────────┐
│  1. CSS Variables (Custom Props)    │
│     • Colors                        │
│     • Typography                    │
│     • Spacing                       │
│     • Shadows                       │
└─────────────────────────────────────┘
    ↓
┌─────────────────────────────────────┐
│  2. Reset Styles                    │
│     • Normalize browser defaults    │
│     • Base typography               │
└─────────────────────────────────────┘
    ↓
┌─────────────────────────────────────┐
│  3. Reusable Components             │
│     • Buttons                       │
│     • Containers                    │
│     • Typography classes            │
└─────────────────────────────────────┘
    ↓
┌─────────────────────────────────────┐
│  4. Layout Components               │
│     • Header                        │
│     • Footer                        │
│     • Sections                      │
└─────────────────────────────────────┘
    ↓
┌─────────────────────────────────────┐
│  5. Page-Specific Styles            │
│     • Hero section                  │
│     • Services grid                 │
│     • About layout                  │
│     • Blog cards                    │
│     • CTA section                   │
└─────────────────────────────────────┘
```

## 🔗 Data Flow

```
HTML Structure
    ↓
CSS Styling (style.css)
    ↓
JavaScript Enhancement (script.js)
    ↓
External Resources
    • Google Fonts (Typography)
    • Ionicons (Icons)
    ↓
Final Rendered Page
```

## 📊 Component Hierarchy

```
<body>
  ├── <header>
  │     ├── .header-top (Contact + Social)
  │     └── .header-bottom (Logo + Nav)
  │
  ├── <main>
  │     └── <article>
  │           └── <section> (Page-specific content)
  │
  ├── <footer>
  │     ├── .footer-top (Content)
  │     └── .footer-bottom (Copyright + Social)
  │
  └── <a> (Back to top button)
```

## 🎭 State Management Flow

```
Initial State
    ↓
┌─────────────────────────────────────┐
│  • Navbar: hidden (mobile)          │
│  • Header: not active               │
│  • Back-to-top: hidden              │
└─────────────────────────────────────┘
    ↓
User Interactions
    ↓
┌─────────────────────────────────────┐
│  State Changes:                     │
│                                     │
│  Mobile Menu Click:                 │
│  • navbar.active = true/false      │
│                                     │
│  Scroll > 100px:                    │
│  • header.active = true             │
│  • backTopBtn.active = true         │
│                                     │
│  Scroll < 100px:                    │
│  • header.active = false            │
│  • backTopBtn.active = false       │
└─────────────────────────────────────┘
```

---

## 🔍 Quick Reference

### **File Dependencies:**
- All HTML files → `style.css`
- All HTML files → `script.js`
- All HTML files → Ionicons (CDN)
- All HTML files → Google Fonts (CDN)

### **Navigation Pattern:**
- Header navigation: Consistent across all pages
- Footer links: Quick access to all pages
- Mobile menu: Hamburger toggle on small screens

### **Interactive Elements:**
- Navigation menu toggle
- Scroll-based header activation
- Back to top button
- Email form (frontend only)
- Social media links (placeholders)

