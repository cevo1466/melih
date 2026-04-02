# Task: Deployment Audit Fixes - Zeta Pilates

## 📋 Overview
The post-deployment audit identified several critical and warning-level issues in UX and SEO that need to be addressed to ensure a professional, accessible, and search-engine-friendly experience on `zetapilates.com`.

## 🛠️ Issues to Fix

### 🔍 SEO (Search Engine Optimization)
- **Meta Tags:** Add unique meta descriptions and Open Graph (OG) tags to all pages (`index.html`, `register.html`, `login.html`, `dashboard.html`, `verify.html`).
- **Heading Structure:** Ensure only one `<h1>` exists per page (specifically fixed in `index.html`).
- **Favicon & Robots:** Verify or add `favicon.ico` and `robots.txt`.

### 🎨 UX & Accessibility (Web Vitals)
- **Form Labels:** Add `<label>` tags for all form inputs in `index.html`, `register.html`, `login.html`, and `dashboard.html`.
- **Navigation:** Reduce the number of navigation items in `index.html` (currently 16, needs to be < 8 for Hick's Law compliance).
- **GSAP Cleanup:** Implement proper cleanup for GSAP animations to prevent memory leaks.
- **Visual Hierarchy:** Improve contrast and add primary CTAs where missing (specifically in `register.html`).

### ⚙️ Backend Enhancements
- **SMTP Support:** Transition from PHP `mail()` to SMTP (using PHPMailer or a custom service) for reliable email delivery.

## 📅 Implementation Plan

### Phase 1: SEO & Metadata
1.  **[index.html]** Add meta description, OG tags, and fix H1 hierarchy.
2.  **[Other Pages]** Add specific meta descriptions and canonical links.

### Phase 2: UX & Accessibility
1.  **[Forms]** Update all interactive forms to use semantic `<label>` tags.
2.  **[Navigation]** Re-organize `index.html` menu into dropdowns or fewer top-level items.
3.  **[GSAP]** Update script blocks to include `gsap.context()` or cleanup functions.

### Phase 3: Verification
1.  Run `python3 .agent/scripts/checklist.py .` again.
2.  Verify email flow with live SMTP settings (if user provides SMTP host).

## 🚀 Success Criteria
- ✅ `checklist.py` returns PASSED for SEO and UX.
- ✅ All forms are accessible (screen reader friendly).
- ✅ Live site `zetapilates.com` shows correct social sharing previews.
