# Project Scope – Used Car Showroom Website

## 1. Objective
Develop a **fast, mobile-first, Arabic RTL (Right-to-Left)** website with an **English option** for a used-car showroom.  
The platform will showcase **used cars**, **new car offers**, and **financing options**, while collecting **buy/sell leads** via dedicated forms.  
A built-in **installment calculator** will help boost conversions and generate financing leads.

---

## 2. Core Features & Pages

### A. Sitemap / Core Pages
- **Home** – Hero banner, highlights, featured cars, latest offers, and quick CTAs.  
- **New Offers** – Dedicated listing for promotions with badges, validity, and terms.  
- **New Cars** – Catalog for brand-new vehicles.  
- **Installment Calculator** – Stand-alone calculator page + widget on each car detail page.  
- **Buy Form** – “I want to buy” lead form with terms page.  
- **Sell Form** – “I want to sell” lead form with terms page.  
- **Car Detail Page** – Gallery, specifications, price, condition, installment widget, and WhatsApp/Call buttons.  
- **Legal Pages** – Terms for Buy Form, Terms for Sell Form, and Privacy Policy.  
- **About / Contact / Map** – Informational pages including Google Map integration.

---

## 3. Forms & Lead Management

### Buy Form
- Fields: Car type/model, Name, Phone, Email, Target price/budget.  
- Mandatory: Accept Terms checkbox, reCAPTCHA.  
- Triggers: Email alert to staff, stored in leads panel.

### Sell Form
- Fields: Car type/model, Edition/Trim, Mileage, Asking price, Name, Phone, Email, optional photos.  
- Mandatory: Accept Terms checkbox, spam protection.  
- Triggers: Email alert to staff, stored in leads panel.

### Leads Panel
- All submissions saved with statuses: `New / In Progress / Closed`.  
- Exportable in CSV/Excel.  
- Three lead types: Buy, Sell, Financing.

---

## 4. Catalog & Search
- Manage: Brand, Model, Trim, Year, Mileage, Fuel type, Transmission, Color, Price, Condition (New/Used).  
- Features: Fast filters, sorting, “Hot/New/Sold” badges, image compression, watermark option.

---

## 5. Installment Calculator
- Formula: **Standard annuity (EMI)**.  
- Inputs: Car price (auto-filled), Down Payment, Term (12–84 months), Interest rate (annual/monthly), Admin fees.  
- Output: Instant calculation + “Request Financing” mini-form → saved as financing lead.

---

## 6. Admin Panel (CMS)
- Cars Management (add/edit/archive, tags, photos).  
- Offers Management (title, description, validity, linked cars).  
- Leads Management (Buy, Sell, Financing) with notes and status updates.  
- Editable Legal Pages and Terms.  
- User Roles: `Admin` / `Sales`.  
- Global Settings: Logo, colors, WhatsApp links, phone numbers, emails, calculator defaults.

---

## 7. Performance, Security & SEO
- **Speed:** Page caching, image optimization, lazy loading, Core Web Vitals compliance.  
- **Security:** CSRF protection, file-type filtering, reCAPTCHA, basic Laravel hardening.  
- **SEO:** Structured Data (AutoDealer/Product/Offer), meta tags, XML sitemap, clean URLs.  
- **Analytics:** GA4 + optional Meta Pixel.  
- **Quick Contact:** WhatsApp click-to-chat & call buttons.

---

## 8. Technology Stack
- **Backend:** Laravel (PHP 8.x) + MySQL  
- **Frontend:** Blade templates + Tailwind/Bootstrap (RTL support)  
- **Admin:** Laravel-based CMS components  
- **Hosting:** Linux (Nginx or Apache). Domain/hosting excluded.

---

## 9. Timeline (4 Weeks)
| Week | Milestones |
|------|-------------|
| **1** | Analysis, user flows, wireframes, initial UI approval |
| **2** | Database & CMS build, core catalog pages |
| **3** | Buy/Sell forms, Offers, Installment Calculator, base SEO |
| **4** | QA (functional, mobile, speed), admin training, deployment |

---

## 10. Deliverables
- Full Laravel + Blade source code  
- Database schema and admin credentials  
- Admin User Guide (PDF)  
- GA4/Pixel setup (on request)

---

## 11. Payment Structure
| Milestone | Percentage |
|------------|-------------|
| On contract signing | 30% |
| Upon design approval | 40% |
| On launch & handover | 30% |

Total Project Cost: **EGP 40,000**

---

## 12. Optional Add-ons (Out of Scope)
- Online payments (Paymob/Fawry): +EGP 7,500  
- SMS notifications (OTP/follow-ups): +EGP 4,000 (+ provider fees)  
- Bulk import from Excel (legacy inventory): +EGP 3,000  
- Monthly maintenance plan (optional)

---

## 13. Assumptions & Exclusions
- Excludes hosting, domain, gateway fees, SMS credits.  
- Client provides final text, terms, and high-resolution images.  
- Any new request outside this scope = Change Request.  
- All forms include explicit consent (data protection compliance).

---

## 14. Key User Flows
### Buyer
Browse catalog → Filter → Car detail → Calculate installment → WhatsApp/Call or Submit Buy Form.

### Seller
Open Sell Form → Fill details (+photos) → Accept terms → Submit → Team notified.

### Offers
View New Offers → Click CTA (Call/WhatsApp/Book Viewing).

---

## 15. Ownership & Signatures
- **Developed by:** Raqmix Smart Solutions  
- **Client:** Viral Network  
- Source code and admin credentials delivered at handover.

---
