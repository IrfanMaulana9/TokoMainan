# ToyHub Reborn: Modernization & Flow Rebuild Plan

## 1. Design System Overhaul (Premium & Animated)
- **Theme**: Dark Mode First (Cyber/Playful Toy Store).
- **Colors**: Deep Slate/Navy backgrounds (`bg-slate-900`), vibrant accents (Purple/Pink/Cyan gradients).
- **Style**: Glassmorphism (blur effects), rounded corners (`rounded-2xl`), floating cards, smooth shadows.
- **Animations**: Fade-ins, slide-ups for content, hover scales for buttons, pulse effects for notifications.
- **Typography**: 'Outfit' or 'Poppins' for a modern, friendly feel.

## 2. Layout & Navigation (`layouts.app` & `navigation`)
- **Fix**: Replace the disjointed header/body with a cohesive layout.
- **Features**: 
    - Sticky glass navbar with active state indicators.
    - Animated mobile menu.
    - Gradient progress bar for scrolling (optional).
    - Unified flash message alerts (floating toasts).

## 3. Dashboard Rebuild (`dashboard.blade.php`)
- **Current problem**: "You're logged in!" (Boring/Broken UI).
- **New Design**: 
    - **Hero Section**: "Welcome back, [Name]!" with a fun avatar/illustration.
    - **Stats Grid**: "Pending Orders", "Wishlist Items", "Vouchers".
    - **Recent Activity**: A list of recent orders with status badges.
    - **Recommendation Carousel**: "Based on your last purchase".

## 4. Checkout Flow Rebuild (`checkout.blade.php`)
- **Current problem**: Buggy loop, confusing UI, JS validation issues.
- **New Flow**: 
    - **Step 1: Order Summary** (Clean card view).
    - **Step 2: Shipping Info** (Auto-filled if available).
    - **Step 3: Payment** (Clear selection with visual cards, no hidden sub-menus that break validation).
- **Fix**: Rewrite JavaScript to be simpler (`fetch` based) and robust handling of validation errors without page refreshes.

## 5. Catalog & Product Detail (Polish)
- Ensure the "Add to Cart" and "Buy Now" flows correctly lead to the new Checkout.
