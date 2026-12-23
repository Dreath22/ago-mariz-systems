Design a modern, clean, mobile-responsive B2B wholesale ordering web portal for "Ago & Mariz Homemade Products", a food manufacturer in Dasmariñas, Cavite supplying processed meats (Longganisa, Pork Tocino, Tapa, Siomai) in bulk to local grocery stores.
Visual Style & Palette:
• Warm, trustworthy food-wholesale aesthetic using crisp white/slate-50 surfaces, deep forest green (#166534) as the primary brand color, warm amber (#D97706) for freshness/expiration badges, and clean Inter/Plus Jakarta Sans typography.
• Use Tailwind CSS utility classes only, with generous whitespace, clear borders (border-slate-200), and accessible form inputs.
Create a cohesive 2-view layout (Top Navbar + Main Content):
• Top Navigation Bar: Brand logo ("Ago & Mariz Wholesale"), navigation tabs ("Bulk Catalog", "My Orders"), store profile badge ("J&M Grocery Store"), and a Logout button.
• View 1 — Bulk Order Catalog & Sticky Cart (2-column desktop layout: 65% left product list, 35% right order summary):
• Left column: Search bar + category filter pills, followed by clean product cards/rows showing Product Name, SKU, Wholesale Price (e.g., ₱240.00 / kg), Available Fresh Stock badge (e.g., 420.00 kg available), Minimum Order badge, and a numeric kilogram/pack quantity input with + / - buttons.
• Right column (Sticky Order Summary Card): Selected line items, subtotal calculation, a required Target Pickup / Delivery Date (scheduled_date) date picker input with helper text ("Stock is allocated via First-Expired, First-Out based on your selected date"), optional delivery instructions textarea, and a full-width primary button: "Submit Bulk Order".
• View 2 — My Orders & Reschedule/Cancel Modal:
• A clean orders table displaying Reference No. (ORD-20261222-0014), Scheduled Date, Items Summary, Total Amount, Status Badge (Pending in amber, Completed in green, Cancelled in red), and action buttons ("Reschedule", "Cancel", "View") on Pending rows.
• Include a clean modal card preview for "Reschedule Order" showing the current date, a new date picker (to expedite or move to a later date), a subtle amber warning alert box ("Note: Moving an order to a later date requires sufficient stock that will not expire before the new date"), and Save/Cancel buttons.
