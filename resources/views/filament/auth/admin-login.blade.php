<x-filament-panels::page.simple>
    <style>
        .am-auth {
            display: grid;
            grid-template-columns: 1fr;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 18px 40px -24px rgba(15, 23, 42, 0.35);
        }

        .am-auth__brand {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 2rem;
            padding: 2rem;
            color: #f8fafc;
            background:
                radial-gradient(circle at 85% 15%, rgba(217, 119, 6, 0.35), transparent 45%),
                linear-gradient(160deg, #14532d 0%, #166534 55%, #0f172a 100%);
        }

        .am-auth__eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #bbf7d0;
        }

        .am-auth__eyebrow::before {
            content: "";
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 999px;
            background: #f59e0b;
        }

        .am-auth__brand-title {
            margin-top: 0.75rem;
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        .am-auth__brand-copy {
            margin-top: 0.75rem;
            font-size: 0.875rem;
            line-height: 1.55;
            color: #cbd5e1;
        }

        .am-auth__brand-list {
            display: grid;
            gap: 0.6rem;
            margin: 0;
            padding: 0;
            list-style: none;
            font-size: 0.8rem;
            color: #e2e8f0;
        }

        .am-auth__brand-list li {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .am-auth__brand-list li::before {
            content: "";
            width: 0.35rem;
            height: 0.35rem;
            border-radius: 999px;
            background: #fbbf24;
        }

        .am-auth__brand-foot {
            font-size: 0.72rem;
            color: #94a3b8;
        }

        .am-auth__form {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 1.25rem;
            padding: 2rem;
        }

        .am-auth__form-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.01em;
        }

        .am-auth__form-copy {
            margin-top: 0.35rem;
            font-size: 0.85rem;
            line-height: 1.5;
            color: #475569;
        }

        .am-auth__portal-link {
            border-top: 1px solid #e2e8f0;
            padding-top: 1rem;
            font-size: 0.78rem;
            color: #64748b;
        }

        .am-auth__portal-link a {
            font-weight: 600;
            color: #166534;
            text-decoration: none;
        }

        .am-auth__portal-link a:hover {
            text-decoration: underline;
        }

        @media (min-width: 768px) {
            .am-auth {
                grid-template-columns: 45% 55%;
            }

            .am-auth__brand,
            .am-auth__form {
                padding: 2.5rem;
            }

            .am-auth__brand-title {
                font-size: 2rem;
            }
        }
    </style>

    <div class="am-auth">
        <aside class="am-auth__brand">
            <div>
                <span class="am-auth__eyebrow">Ago &amp; Mariz Homemade Products</span>
                <h1 class="am-auth__brand-title">Operations Desk</h1>
                <p class="am-auth__brand-copy">
                    Order intake, FEFO batch picking, and expiry control for the Dasmari&ntilde;as production team.
                </p>
            </div>

            <ul class="am-auth__brand-list">
                <li>Encode walk-in, Messenger, and phone orders</li>
                <li>Pull earliest-expiring batches first</li>
                <li>Watch batch expiry and blocked stock</li>
            </ul>

            <p class="am-auth__brand-foot">Staff and Admin accounts only. Customer accounts sign in at the partner portal.</p>
        </aside>

        <section class="am-auth__form">
            <div>
                <h2 class="am-auth__form-title">Staff &amp; Admin Sign In</h2>
                <p class="am-auth__form-copy">Use your work account to open the operations workspace.</p>
            </div>

            {{ $this->content }}

            <p class="am-auth__portal-link">
                Are you a wholesale customer?
                <a href="{{ route('login') }}">Sign in to the partner portal</a>
            </p>
        </section>
    </div>
</x-filament-panels::page.simple>
