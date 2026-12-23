Design a clean, practical, tablet- and desktop-friendly Staff Operations & Fulfillment Workspace in Tailwind CSS for "Ago & Mariz Homemade Products", a food manufacturing business in Dasmariñas, Cavite producing ~1,000 kg of homemade meat products daily (Longganisa, Pork Tocino, Beef Tapa, Siomai) and serving 15–20 daily walk-in, Messenger, phone, and wholesale grocery customers.
Role Context & Boundaries:
• This interface is specifically for Staff (frontline order intake + warehouse packing).
• Do NOT include owner-only financial profit reports, user/staff management, or product price editing. Focus purely on order intake, order scheduling/cancellation, batch expiry visibility, and FEFO (First-Expired, First-Out) warehouse picking.
Visual Style & Palette:
• High-contrast, easy-to-scan layout with crisp white cards (bg-white) on a cool light-slate canvas (bg-slate-100), clean borders (border-slate-200), deep forest green (#166534) for primary fulfillment actions, warm amber (#D97706) for "Expiring Soon — Pull First" warnings, blue (#2563EB) for order channel tags (Walk-in / Messenger / Phone / Portal), and red (#DC2626) for "Expired — Do Not Sell" alerts.
Navigation & Layout Structure:
• Top Staff Navigation Bar:
• Brand title: "Ago & Mariz — Staff Operations Desk"
• 4 clear navigation tabs: 1. Order Queue & FEFO Picking (Active tab, with a badge 4 Pending) 2. + Record Walk-In / Messenger / Phone Order (Primary green button/tab) 3. Batch Stock & Expiry Monitor 4. Completed Sales Today
• Right side: Staff user profile badge ("Maria Santos — Staff") and Logout button.
Main Workspace View (3-Section Operational Layout):
• Top Row — 3 Quick Operational Status Cards: 1. Pending Orders to Pack: 4 Orders (2 Scheduled Today, 2 Upcoming) 2. Batches Expiring Within 3 Days: 3 Batches (320.00 kg) — Amber alert badge ("Prioritize for today's orders") 3. Expired Stock Blocked: 1 Batch (15.00 kg) — Red alert badge ("Quarantine / Do not pick")
• Main Split Content (Left 42%: Multi-Channel Order Queue | Right 58%: Active Order FEFO Picking & Actions):
• Left Column — Incoming & Scheduled Orders List:
• Filter pills: All Pending (4), Today (2), Upcoming (2).
• Clickable order cards showing:
• Order Reference (ORD-20261222-0014) + Order Channel Badge (Customer Portal, Messenger, Phone Call, or Walk-In).
• Customer / Grocery Store Name (J&M Grocery Store) & total weight (120.00 kg • ₱27,600.00).
• Target Pickup/Delivery Date (Scheduled: Dec 23, 2026).
• Highlight the first card as currently selected.
• Right Column — Selected Order Details, Reschedule/Cancel Controls & FEFO Picking Guide:
• Card Header: Order ORD-20261222-0014 — J&M Grocery Store (via Customer Portal), Scheduled Date: Dec 23, 2026, plus customer delivery note ("Pickup at 8:00 AM via multicab").
• Staff Order Management Toolbar: Two secondary action buttons: "Reschedule Date" (to expedite or postpone pickup/delivery) and "Cancel Order".
• FEFO Warehouse Batch Picking Checklist:
• Section header: "FEFO Batch Picking Guide — Pull Earliest Expiring Batches First"
• Product 1: Homemade Pork Longganisa (Ordered: 80.00 kg)
• Row 1 (Amber tint, priority tag): Checkbox + BATCH-20261219-01 | Pick: 50.00 kg | Expires: Dec 24, 2026 (2 days left — PULL FIRST)
• Row 2 (Neutral tint): Checkbox + BATCH-20261220-02 | Pick: 30.00 kg | Expires: Dec 27, 2026 (5 days left)
• Product 2: Sweet Pork Tocino (Ordered: 40.00 kg)
• Row 1: Checkbox + BATCH-20261220-01 | Pick: 40.00 kg | Expires: Dec 26, 2026 (4 days left)
• Safety Callout Box (Red-tinted footer notice): "Blocked Batch Alert: BATCH-20261218-04 (Longganisa, Expired Dec 21) is automatically excluded from picking."
• Primary Fulfillment Footer: Full-width deep green CTA button: "Confirm Batches Picked & Complete Sale (Deduct Stock)".
• Secondary Modal / Drawer Preview (Included below or beside main view):
• Show a compact preview of the "Quick Record Order (Walk-In / Messenger / Phone)" modal with: Order Channel radio pills (Walk-In, Messenger, Phone), Customer/Store Name input, Target Date picker, Product + kg repeater rows showing live available non-expired stock, and a "Save as Pending Order" vs. "Complete Walk-In Sale Now" button pair.
