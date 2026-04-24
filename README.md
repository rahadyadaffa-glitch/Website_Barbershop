# CLIPFLOW // Precision Barbering System

![Clipflow Banner](https://raw.githubusercontent.com/rahadyadaffa-glitch/Website_Barbershop/main/public/images/floor_top.png)

Clipflow is a high-end, boutique digital management system designed for modern barbershops. It balances a surreal, artistic user experience with industrial-grade precision scheduling and analytics.

---

## ⚡ Key Experience Features

### 1. Artisan Selection (The Clothesline)
An "out of the box" barber selection interface. Barbers are presented as high-resolution "Artisan Cards" hanging from organic, sagging clotheslines. 
- **Physics-based Swaying**: Cards gently sway as if hanging in a boutique.
- **Dynamic Affordance**: Persistent "Book" price tags and hover-active "Book Now" signals ensure high mobile conversion.

### 2. The Hair Curtain Aesthetic
A surreal background experience featuring vertical "Real Hair Curtains" that frame the booking process, creating a deeply thematic and premium atmosphere.

### 3. Precision Scheduling
A vertical timeline-based schedule for barbers, allowing for millisecond precision in slot management and service overlapping logic.

### 4. Hybrid Payment Architecture
- **Midtrans Core API Integration**: Seamless QRIS generation for real-world transactions.
- **Simulation Mode**: A dedicated "Dummy Payment" system for testing, allowing one-click payment simulation without real credentials.

### 5. Advanced Barber Analytics
Comprehensive "Gross Yield" and customer volume analytics for owners, featuring high-contrast brutalist design.

---

## 🛠 Tech Stack

- **Framework**: Laravel 11
- **Interactivity**: Livewire 3 (Full SPA feel)
- **Styling**: Tailwind CSS (Custom Design System)
- **Database**: SQLite / MySQL
- **Payments**: Midtrans Core API

---

## 🚀 Quick Start

1. **Clone & Install**
   ```bash
   git clone https://github.com/rahadyadaffa-glitch/Website_Barbershop.git
   cd Website_Barbershop
   composer install
   npm install && npm run build
   ```

2. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database Setup**
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```

4. **Payment Configuration**
   To test without Midtrans:
   ```env
   DUMMY_PAYMENT=true
   ```
   To use real Midtrans:
   ```env
   DUMMY_PAYMENT=false
   MIDTRANS_SERVER_KEY=your_key_here
   ```

---

## 📐 Design Philosophy

Clipflow follows a **Brutalist-Modern** aesthetic:
- High-contrast black and white palettes.
- Heavy typography (Epilogue & Manrope).
- Raw industrial textures (Metal, Water, Hair).
- Minimalist but high-impact micro-animations.

---

© 2026 Clipflow Precision Barbering. Developed for artisans who flow different.
