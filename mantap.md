# QRIS Recon — Full Product Suite

## 1. Problem

Indonesian micro-merchants (UMKM) receive payments from 2–5 sources
(QRIS via bank, GoPay, OVO, Dana, ShopeePay) daily. Each settles
differently, on different timelines, with different fee structures.

Since **1 October 2026**, 0% MDR applies to all merchants on QRIS
transactions ≤Rp100K — meaning mixed zero-rated and charged tickets
on the same day. Reconciliation is now **harder**, not easier.

Current status quo: notebook + spreadsheet. 20–50 hrs/month per
merchant/finance person. No commercial SaaS under Rp200K/mo solves
"show me all my income from 5 sources in one screen."

## 2. Target User

- **Primary:** Indonesian UMKM owner (warung, toko, UMKM online)
  with 2+ digital payment sources, turnover Rp20Jt–500Jt/month
- **Secondary:** Freelancer / solo creator with mixed payment sources
- **Not for:** Enterprise (they have DBS MAX / bank corporate tools)

---

## 3. Product Suite Overview

### Backbone (Revenue Engine)

| Product | Market | Price | Timeline |
|---------|--------|-------|----------|
| **P1: Multi-Wallet Reconciliation** | Indonesia | Rp99K–299K/mo | Now → 6 wks |

### Satellites (Expansion — built on P1 data)

| Product | Market | Price | Timeline |
|---------|--------|-------|----------|
| **P2: QRIS-to-Credit Bridge** | Indonesia | Rp49K–99K/mo | +2–3 mo |
| **P3: Coretax / Tax Compliance** | Indonesia | Rp149K–499K/mo | +4–6 mo |
| **P4: Offline POS + Inventory** | Indonesia | Rp49K–199K/mo | +6–9 mo |

### Global (Separate brand, separate revenue)

| Product | Market | Price | Timeline |
|---------|--------|-------|----------|
| **P5: EU AI Act Compliance** | EU | €29–79/mo | +4–6 mo (parallel) |
| **P6: Caregiver Coordination** | US | $9–19/mo | +7–10 mo (parallel) |

### Dependency Chain

- P1 → P2 → P3 → P4 (sequential, each builds on the previous)
- P5, P6 (independent, parallel — start only after P1 hits 50 paying users)

---

## 4. P1 — Multi-Wallet Reconciliation (BACKBONE)

### 4.1 MVP Scope (v1 — 4–6 weeks)

| # | Feature | Notes |
|---|---------|-------|
| 1 | **Payment source setup** | Add sources: Bank (QRIS), GoPay, OVO, Dana, ShopeePay. Each has a name + type. |
| 2 | **CSV import** | Upload bank statement CSV (QRIS transactions). Parse date, amount, ref, fee. |
| 3 | **Manual wallet entry** | Quick-add form for GoPay/OVO/Dana/ShopeePay daily totals (no API yet). |
| 4 | **Daily dashboard** | "Today: QRIS Rp2.3M, GoPay Rp800K, OVO Rp500K. Total: Rp3.6M. Deposited: Rp3.4M. **Short: Rp200K**" |
| 5 | **Weekly / monthly summary** | Aggregated by source, by day. PDF export. |
| 6 | **Discrepancy alert** | If deposited ≠ total income, highlight the gap. |

### 4.2 Non-Features (v1)

- No real-time API integration (manual + CSV only)
- No mobile app (responsive web is enough)
- No multi-user / team features
- No QRIS-to-credit (P2)
- No Coretax / tax export (P3)
- No offline mode (P4)

### 4.3 Pricing

| Plan | Price | Limits |
|------|-------|--------|
| Free | Rp0 | 1 payment source, 7-day history |
| Pro | Rp99K/mo | 5 sources, unlimited history, PDF export, alerts |
| Pro+ | Rp199K/mo | 10 sources, CSV auto-import (email forward), priority support |
| Business | Rp299K/mo | Unlimited sources, multi-user (3 seats), API access, dedicated support |

---

## 5. P2 — QRIS-to-Credit Bridge (v2 — +2–3 months after v1)

### 5.1 Problem

Banks can't access QRIS transaction history. 65M MSMEs, only 2.2% access bank loans.
BI (Aug 2026) explicitly stated digital payment data should be used for credit assessment.

### 5.2 Features

| # | Feature | Notes |
|---|---------|-------|
| 1 | **Transaction history packaging** | 6–12 months of reconciled data → structured PDF "credit file" |
| 2 | **Credit readiness score** | Simple heuristic: consistency, growth, source diversity, avg daily income |
| 3 | **Bank-ready format** | Export as PDF matching common bank UMKM loan application requirements |
| 4 | **Bank directory** | "Which banks accept digital transaction history as collateral?" (curated list) |
| 5 | **Application tracker** | Track which banks you applied to, status, follow-up date |

### 5.3 Pricing

| Plan | Price | Notes |
|------|-------|-------|
| Included in Pro+ | Rp0 extra | Basic credit file export |
| Credit File (one-time) | Rp99K | Single PDF report, no subscription needed |
| Credit+ | Rp49K/mo | Auto-updated file, bank directory, application tracker |

### 5.4 Dependency

Requires **6 months of P1 data** per user. This is why P1 is the backbone — it builds the data moat.

---

## 6. P3 — Coretax / Tax Compliance (v2.5 — +4–6 months after v1)

### 6.1 Problem

Coretax went fully mandatory Dec 31, 2025. Every VAT-registered business
(PPN, turnover >Rp4.8B) must generate XML, get DJP clearance, file SPT.
90% of affected businesses have no dedicated tax accountant.

### 6.2 Features

| # | Feature | Notes |
|---|---------|-------|
| 1 | **Auto-categorize transactions** | From P1 data: separate PPN-able vs non-PPN-able, domestic vs export |
| 2 | **Faktur Pajak XML generator** | Generate Coretax-compatible XML from reconciled data |
| 3 | **DJP clearance tracker** | Track which faktur are "sudah disetujui" vs "menunggu" |
| 4 | **SPT prep** | Auto-fill SPT 1770/1771 fields from 12 months of reconciled data |
| 5 | **Deadline reminders** | 10th of each month (faktur), 31 Mar / 30 Apr (SPT) |

### 6.3 Pricing

| Plan | Price | Notes |
|------|-------|-------|
| Tax Add-on | Rp149K/mo | Add to any P1 plan. Faktur XML + SPT prep. |
| Tax Pro | Rp299K/mo | Add-on + auto-categorization + DJP tracker + deadline alerts |
| Tax+Accountant | Rp499K/mo | Full: above + "export for accountant" package (clean PDF, all XML, summary) |

### 6.4 Dependency

Requires **P1 data** (reconciled transactions) as input. No P1 → no P3.

---

## 7. P4 — Offline POS + Inventory (v3 — +6–9 months after v1)

### 7.1 Problem

50% of Indonesia is rural. 97% of ASEAN businesses are MSMEs.
QRIS works offline, but back-office (inventory, supplier, profit) is still paper.
By 2028, every warung accepts QRIS but has no record of what they sold.

### 7.2 Features

| # | Feature | Notes |
|---|---------|-------|
| 1 | **Offline-first POS** | Flutter app. Works with zero internet. Syncs when back online. |
| 2 | **Inventory tracking** | Stock in/out, low-stock alert, supplier list, purchase order |
| 3 | **Daily sales log** | What was sold, at what price, from which source (QRIS/cash/wallet) |
| 4 | **Profit calculator** | COGS auto-calculated from inventory. "Hari ini untung Rp350K" |
| 5 | **Sync to P1** | Sales data auto-feeds into the reconciliation dashboard |
| 6 | **Multi-location** | For owners with 2–3 warungs/toko |

### 7.3 Pricing

| Plan | Price | Notes |
|------|-------|-------|
| POS Free | Rp0 | 1 location, 50 items, 30-day history |
| POS Pro | Rp49K/mo | 1 location, unlimited items, 1-year history, sync to P1 |
| POS Multi | Rp99K/mo | 3 locations, multi-user, supplier management, PDF reports |
| POS Business | Rp199K/mo | 5 locations, API access, custom reports, priority support |

### 7.4 Tech Stack (P4 only)

| Layer | Choice |
|-------|--------|
| Mobile | Flutter (offline-first, SQLite local) |
| Sync | Laravel API + queue (conflict resolution) |
| Backend | Same Laravel instance as P1–P3 |
| Hosting | Same VPS |

---

## 8. P5 — EU AI Act Compliance for SMEs (Global, Separate Brand)

### 8.1 Problem

EU AI Act: Art. 4 (AI literacy) + Art. 50 (transparency) **already in force**.
High-risk obligations (Annex III) hit **Dec 2, 2027**. 90% of affected
companies are SMEs with no compliance team. Existing tools (Provacy ~€100/mo,
Vanta €8K+/yr) are overpriced or over-scoped for SMEs.

### 8.2 Features

| # | Feature | Notes |
|---|---------|-------|
| 1 | **Obligation classifier** | Answer 20 questions → "you are: minimal risk / limited risk / high-risk" |
| 2 | **Checklist engine** | Per-obligation checklist with evidence upload (screenshot, doc, link) |
| 3 | **Gap report** | "You have 4 of 12 Art. 50 requirements met. Here's what's missing." |
| 4 | **PDF export** | Auditor-ready compliance report |
| 5 | **Deadline tracker** | Dec 2027 (Annex III), Aug 2028 (Annex I), ongoing (Art. 4) |
| 6 | **AI literacy module** | 5-min quiz for employees (Art. 4 requires "AI literacy for all staff") |

### 8.3 Pricing

| Plan | Price | Notes |
|------|-------|-------|
| Free | €0 | Obligation classifier + 1 checklist item |
| SME | €29/mo | Full checklists, PDF export, 1 user |
| SME Team | €59/mo | 5 users, AI literacy module, deadline tracker |
| Pro | €79/mo | 10 users, API access, multi-entity, priority support |

### 8.4 Tech Stack

| Layer | Choice |
|-------|--------|
| Backend | Laravel 11 (separate instance or multi-tenant) |
| Frontend | Blade + Tailwind |
| Billing | Stripe (EUR) |
| Hosting | EU VPS (Hetzner Germany/France) for GDPR |

---

## 9. P6 — Caregiver Coordination (US, Separate Brand)

### 9.1 Problem

1 in 10 US adults is a "sandwich generation" caregiver. Siblings coordinate
meds, appointments, and updates via group text. No dominant app exists.
Aging population peaks 2030–2040.

### 9.2 Features

| # | Feature | Notes |
|---|---------|-------|
| 1 | **Care circle** | Create a circle, invite siblings via link (no app install needed) |
| 2 | **Shared calendar** | Appointments, med schedules, doctor visits. Color-coded by person. |
| 3 | **Task board** | "Pick up meds Tuesday — assigned to Sarah. Done ✅" |
| 4 | **Document vault** | Insurance cards, medical records, power of attorney. Role-based access. |
| 5 | **Update feed** | "Dad's blood pressure was 140/90 today." Timestamped, visible to all. |
| 6 | **Med reminders** | Push + SMS to the person on duty that day |

### 9.3 Pricing

| Plan | Price | Notes |
|------|-------|-------|
| Free | $0 | 1 care circle, 3 members, 30-day history |
| Family | $9/mo | Unlimited members, unlimited history, document vault |
| Family+ | $19/mo | Multi-care-recipient, med reminders, SMS alerts, priority support |

### 9.4 Tech Stack

| Layer | Choice |
|-------|--------|
| Backend | Laravel 11 |
| Frontend | Vue + Inertia (calendar is complex → needs JS) |
| Mobile | PWA first (no app store friction for older users) |
| Billing | Stripe (USD) |
| Hosting | US VPS |

---

## 10. Data Model (P1 — shared across P1–P4)

### Core (P1)

| Table | Columns |
|-------|---------|
| `users` | id, name, email, password, plan, locale, created_at |
| `payment_sources` | id, user_id, name, type (bank_qris / gopay / ovo / dana / shopeepay), active |
| `transactions` | id, user_id, source_id, date, amount, fee, net, ref, source (csv / manual / pos) |
| `daily_summaries` | id, user_id, date, total_gross, total_fee, total_net, deposited, discrepancy |
| `subscriptions` | id, user_id, provider (midtrans / stripe), order_id, plan, status, starts_at, ends_at |

### P2: Credit

| Table | Columns |
|-------|---------|
| `credit_files` | id, user_id, period_start, period_end, score, pdf_path, created_at |
| `bank_applications` | id, user_id, bank_name, status, applied_at, follow_up_date, notes |

### P3: Tax

| Table | Columns |
|-------|---------|
| `faktur` | id, user_id, type (masuk / keluar), date, amount, ppn, status, xml_path, djp_ref |
| `spt_drafts` | id, user_id, year, period, status, pdf_path, created_at |

### P4: POS

| Table | Columns |
|-------|---------|
| `products` | id, user_id, name, sku, cost_price, sell_price, stock, low_stock_threshold |
| `sales` | id, user_id, location_id, date, total, payment_source, synced_at |
| `inventory_logs` | id, product_id, type (in / out), qty, date, note, user_id |
| `locations` | id, user_id, name, address, active |

---

## 11. Tech Stack (All Products)

| Layer | P1–P4 (Indonesia) | P5 (EU) | P6 (US) |
|-------|-------------------|---------|---------|
| Backend | Laravel 11, PHP 8.3 | Laravel 11 | Laravel 11 |
| Frontend | Blade + Tailwind + Alpine | Blade + Tailwind | Vue + Inertia + Tailwind |
| Mobile | Flutter (P4 only) | — | PWA |
| DB | MySQL 8 | MySQL 8 | MySQL 8 |
| Auth | Laravel Breeze | Laravel Breeze | Laravel Breeze |
| Billing | **Midtrans** (Snap + sub) | **Stripe** (EUR) | **Stripe** (USD) |
| PDF | Spatie Browsershot | Spatie Browsershot | Spatie Browsershot |
| Queue | Redis + Horizon | Redis + Horizon | Redis + Horizon |
| Hosting | Hetzner (SG/ID) | Hetzner (DE/FR) | DigitalOcean (US) |
| Starter kit | Larafast or SaaSykit | Same | Same |

---

## 12. Revenue Model (12-month projection)

| Month | P1 (ID) | P2 (ID) | P3 (ID) | P4 (ID) | P5 (EU) | P6 (US) | Total MRR |
|-------|---------|---------|---------|---------|---------|---------|-----------|
| 1 | Rp990K (10 users) | — | — | — | — | — | Rp990K |
| 3 | Rp4.95M (50 users) | — | — | — | €290 (10 users) | — | ~Rp6M |
| 6 | Rp14.85M (150 users) | Rp490K (5 files) | Rp1.49M (10 users) | — | €870 (30 users) | $90 (10 users) | ~Rp19M |
| 12 | Rp49.5M (500 users) | Rp2.45M (25 files) | Rp7.45M (50 users) | Rp4.95M (100 users) | €2.35M (80 users) | $570 (60 users) | ~Rp65M |

*Conservative. Assumes organic growth via UMKM groups + word of mouth.*

---

## 13. GPT-6 Pro Pipeline Roles

| Chat | Role | Prompt (first message) |
|------|------|----------------------|
| **PM** | Project Manager | "You are the PM for QRIS Recon, a Laravel SaaS for Indonesian UMKM. Read the attached project brief. Break v1 into weekly sprints with specific tasks. For each task, specify which agent (Designer/Coder/QA) handles it and the acceptance criteria." |
| **Designer** | UI/UX | "You are the UI designer for QRIS Recon. Style: clean, minimal, mobile-first (merchants use phones). Use Tailwind CSS. Output: wireframe descriptions + Tailwind class snippets for each screen." |
| **Coder** | Programmer | "You are a senior Laravel developer. Stack: Laravel 11, Blade, Tailwind, Alpine, MySQL, Midtrans. Write production-ready code. One task at a time. Include migrations, models, controllers, views, and tests." |
| **QA** | Tester | "You are the QA for QRIS Recon. Review code for: edge cases (empty CSV, duplicate import, timezone bugs, negative amounts, currency formatting), security (auth, rate limiting, file upload validation), and UX logic errors. Output: numbered list of issues with severity (P0/P1/P2)." |

### PM Delegation Rules

- PM breaks work into **one task at a time**
- Each task has: **owner** (Designer/Coder/QA), **input**, **output**, **acceptance criteria**
- PM collects output → passes to next agent → repeats
- PM maintains a **running task list** in the project chat

---

## 14. Sprint Plan

### Sprint 1 — P1 MVP (Weeks 1–6)

| Day | Task | Owner | Output |
|-----|------|-------|--------|
| 1 | Define MVP scope + data model | PM | Finalized brief |
| 1–2 | Landing page (hero, problem, pricing, CTA) | Designer → Coder | Deployed landing page |
| 2–3 | Auth + payment source CRUD | Coder | Working auth + source management |
| 3–4 | CSV import + parser | Coder | Upload CSV → transactions in DB |
| 4–5 | Daily dashboard | Designer → Coder | "Today's summary" screen |
| 5–6 | QA pass on all above | QA | Bug list → Coder fixes |
| 6–7 | Midtrans integration + deploy | Coder | Live at domain, can subscribe |
| 8–14 | Iterate based on 5 beta merchants | PM → Coder | v1.0 stable |
| 15–21 | WhatsApp alert (Fonnte/Wablas) | Coder | "Hari ini kamu kurang Rp200K" |
| 22–28 | Weekly/monthly PDF export | Coder | PDF download button |
| 29–35 | Scale: 50 users, monitor | PM | Ops checklist |
| 36–42 | v1.1 ship + first revenue report | PM | MRR dashboard |

### Sprint 2 — P2 Credit Bridge (Weeks 7–12)

| Week | Task | Owner | Output |
|------|------|-------|--------|
| 7 | Define credit file format (what banks want) | PM + research | Spec doc |
| 8 | Credit readiness score algorithm | Coder | Scoring function |
| 9 | Credit file PDF generator | Coder | "Your 6-month credit file" PDF |
| 10 | Bank directory + application tracker | Designer → Coder | UI + CRUD |
| 11 | QA + beta with 5 merchants applying for loans | QA + PM | Bug fixes |
| 12 | Launch P2 as add-on to Pro+ | PM | Marketing + onboarding |

### Sprint 3 — P3 Coretax (Weeks 13–20)

| Week | Task | Owner | Output |
|------|------|-------|--------|
| 13 | Research Coretax XML format + SPT fields | PM | Spec doc |
| 14 | Transaction auto-categorization (PPN vs non-PPN) | Coder | Classification engine |
| 15–16 | Faktur Pajak XML generator | Coder | XML output matching Coretax schema |
| 17 | DJP clearance tracker | Coder | Status board |
| 18 | SPT prep (auto-fill 1770/1771) | Coder | Draft SPT PDF |
| 19 | QA + test with 3 real businesses | QA | Bug fixes |
| 20 | Launch P3 as add-on | PM | Marketing |

### Sprint 4 — P4 Offline POS (Weeks 21–36)

| Week | Task | Owner | Output |
|------|------|-------|--------|
| 21–22 | Flutter app scaffold + offline SQLite | Coder | App skeleton |
| 23–24 | POS screen (tap item → record sale) | Designer → Coder | Working POS |
| 25–26 | Inventory in/out + low stock alert | Coder | Inventory module |
| 27–28 | Sync engine (background, conflict resolution) | Coder | Sync to Laravel API |
| 29–30 | Profit calculator | Coder | "Hari ini untung Rp350K" |
| 31–32 | Multi-location + multi-user | Coder | Location management |
| 33–34 | QA + beta with 10 warungs | QA | Bug fixes |
| 35–36 | Launch P4 | PM | Marketing + onboarding |

### Sprint 5 — P5 EU AI Act (Weeks 13–18, parallel)

| Week | Task | Owner | Output |
|------|------|-------|--------|
| 13 | Parse Art. 4 + Art. 50 + Annex III into checklist items | PM | 20-question classifier |
| 14 | Build classifier form + result page | Coder | "You are: limited risk" |
| 15 | Checklist engine + evidence upload | Coder | Per-item checklist |
| 16 | PDF export + Stripe billing | Coder | Auditor-ready PDF |
| 17 | QA + landing page + deploy on EU VPS | QA + Coder | Live at domain |
| 18 | Launch + outreach (r/SaaS, LinkedIn, EU SME groups) | PM | First 10 customers |

### Sprint 6 — P6 Caregiver (Weeks 25–32, parallel)

| Week | Task | Owner | Output |
|------|------|-------|--------|
| 25 | Define MVP + data model | PM | Spec |
| 26–27 | Care circle + shared calendar (Vue + Inertia) | Coder | Core calendar |
| 28 | Task board + document vault | Coder | CRUD |
| 29 | Update feed + med reminders | Coder | Notifications |
| 30 | QA + Stripe billing | QA + Coder | Live |
| 31–32 | Launch + outreach (r/AgingParents, caregiver FB groups) | PM | First 10 users |

---

## 15. Validation Plan (Week 1, before coding)

### P1 (Indonesia)

1. Post in 5 UMKM Facebook groups + r/indonesia:
   > *"Coba rekonsiliasi omzet dari QRIS + GoPay + OVO, berapa jam per minggu kamu habisin? Kalau ada tool yang otomatis, mau bayar berapa?"*
2. Target: 10+ replies with real pain + willingness to pay
3. If validated → build. If not → pivot.

### P5 (EU)

1. Post in r/SaaS, r/Entrepreneur, EU SME LinkedIn groups:
   > *"Your AI Act compliance deadline is Dec 2027. Are you ready? I'm building a €29/mo checklist tool for SMEs. Would you use it?"*
2. Target: 5+ "yes" + 2+ "I'll pay for early access"

### P6 (US)

1. Post in r/AgingParents, r/CaregiverSupport:
   > *"How do you coordinate care for your parent with your siblings? Group text? Spreadsheet? Would a shared dashboard help?"*
2. Target: 10+ replies describing the pain

---

## 16. Risks & Mitigations

| Risk | Impact | Mitigation |
|------|--------|------------|
| Midtrans API changes | P1 billing breaks | Abstract payment layer; Xendit as fallback |
| BI changes QRIS settlement rules | Reconciliation logic breaks | Monitor BI circulars; modular parser |
| Coretax format changes | P3 XML invalid | Version the XML schema; update within 48h of DJP notice |
| EU AI Act interpretation shifts | P5 checklist outdated | Subscribe to AI Act updates; quarterly review |
| Solo dev burnout | All products stall | **One product at a time.** P5/P6 only start after P1 hits 50 paying users. |
| No distribution | Great product, 0 users | Weekly content in UMKM groups. WhatsApp is the distribution channel in Indonesia. |

---

## 17. Success Metrics

| Metric | 3 months | 6 months | 12 months |
|--------|----------|----------|-----------|
| P1 paying users | 50 | 150 | 500 |
| P1 MRR | Rp4.95M | Rp14.85M | Rp49.5M |
| P2 credit files sold | 0 | 5 | 25 |
| P3 paying users | 0 | 10 | 50 |
| P4 paying users | 0 | 0 | 100 |
| P5 paying users | 10 | 30 | 80 |
| P6 paying users | 0 | 10 | 60 |
| Total MRR | ~Rp6M | ~Rp19M | ~Rp65M |

---

*Project owner: [Your Name]*
*Base: Indonesia*
*Stack: Laravel 11 + Blade + Tailwind + Alpine + MySQL + Midtrans (ID) / Stripe (EU/US) / Flutter (P4)*
*Status: Pre-build — validation pending*
*Last updated: 2026-12-07*   
