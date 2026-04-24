@once
    <style>
        .listing-page {
            --listing-primary: #537aef;
            --listing-secondary: #29aa85;
            --listing-soft: rgba(83, 122, 239, 0.12);
            --listing-shadow: 0 18px 40px rgba(18, 49, 74, 0.1);
        }

        .listing-hero {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            background:
                radial-gradient(circle at top right, rgba(255, 255, 255, 0.2), transparent 28%),
                linear-gradient(135deg, var(--listing-primary) 0%, var(--listing-secondary) 100%);
            box-shadow: 0 20px 44px rgba(18, 49, 74, 0.14);
        }

        .listing-hero::before {
            content: "";
            position: absolute;
            width: 170px;
            height: 170px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            top: -70px;
            right: -35px;
        }

        .listing-hero::after {
            content: "";
            position: absolute;
            width: 120px;
            height: 120px;
            border: 16px solid rgba(255, 255, 255, 0.08);
            border-radius: 999px;
            bottom: -50px;
            right: 110px;
        }

        .listing-hero > * {
            position: relative;
            z-index: 1;
        }

        .listing-hero__eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.8rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .listing-hero__eyebrow::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #ffd166;
            box-shadow: 0 0 0 4px rgba(255, 209, 102, 0.2);
        }

        .listing-hero__title {
            color: #fff;
            margin: 0.9rem 0 0.35rem;
            font-size: 1.55rem;
        }

        .listing-hero__subtitle {
            color: rgba(255, 255, 255, 0.82);
            max-width: 620px;
        }

        .listing-add-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            min-width: 148px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 999px;
            padding: 0.75rem 1.05rem;
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            font-weight: 700;
            backdrop-filter: blur(6px);
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .listing-add-btn:hover,
        .listing-add-btn:focus {
            color: #fff;
            background: rgba(255, 255, 255, 0.22);
            transform: translateY(-1px);
        }

        .listing-stat-card {
            border: 0;
            border-radius: 20px;
            box-shadow: var(--listing-shadow);
            overflow: hidden;
            height: 100%;
        }

        .listing-stat-card .card-body {
            padding: 1.1rem 1.15rem;
        }

        .listing-stat-card--blue {
            background: linear-gradient(135deg, rgba(83, 122, 239, 0.16), rgba(125, 156, 255, 0.08));
        }

        .listing-stat-card--pink {
            background: linear-gradient(135deg, rgba(140, 87, 209, 0.14), rgba(236, 130, 144, 0.08));
        }

        .listing-stat-card--green {
            background: linear-gradient(135deg, rgba(41, 170, 133, 0.16), rgba(91, 231, 189, 0.08));
        }

        .listing-stat-card--amber {
            background: linear-gradient(135deg, rgba(235, 157, 89, 0.16), rgba(255, 209, 102, 0.08));
        }

        .listing-stat-label {
            display: block;
            margin-bottom: 0.35rem;
            color: #5c6b7c;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .listing-stat-value {
            display: block;
            color: #12314a;
            font-size: 1.65rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .listing-stat-hint {
            display: block;
            margin-top: 0.3rem;
            color: #6c7b8c;
            font-size: 0.86rem;
        }

        .listing-panel {
            border: 0;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--listing-shadow);
        }

        .listing-panel .card-header {
            padding: 1.15rem 1.2rem 0.9rem;
            border-bottom: 1px solid rgba(18, 49, 74, 0.06);
            background: linear-gradient(180deg, var(--listing-soft), rgba(255, 255, 255, 0));
        }

        .listing-panel .card-body {
            padding: 1.2rem;
        }

        .listing-panel-title {
            color: #12314a;
            font-size: 1rem;
            font-weight: 700;
        }

        .listing-panel-text {
            color: #6c7b8c;
            font-size: 0.9rem;
        }

        .listing-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.72rem;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            line-height: 1;
        }

        .listing-badge--blue {
            background: rgba(83, 122, 239, 0.12);
            color: #3d63d9;
        }

        .listing-badge--pink {
            background: rgba(236, 130, 144, 0.14);
            color: #d45e70;
        }

        .listing-badge--green {
            background: rgba(41, 170, 133, 0.14);
            color: #1f8a6d;
        }

        .listing-badge--amber {
            background: rgba(235, 157, 89, 0.16);
            color: #d67c26;
        }

        .listing-badge--red {
            background: rgba(220, 53, 69, 0.12);
            color: #b82e3f;
        }

        .listing-table {
            margin-bottom: 0;
        }

        .listing-table thead th {
            border-bottom-width: 1px;
            border-color: rgba(18, 49, 74, 0.08);
            background: rgba(83, 122, 239, 0.06);
            color: #12314a;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            vertical-align: middle;
        }

        .listing-table tbody td {
            border-color: rgba(18, 49, 74, 0.06);
            vertical-align: middle;
        }

        .listing-table tbody tr {
            transition: background-color 0.2s ease;
        }

        .listing-table tbody tr:hover {
            background: rgba(83, 122, 239, 0.035);
        }

        .listing-table .fw-semibold {
            color: #12314a;
        }

        .listing-muted {
            color: #6c7b8c;
        }

        .listing-actions .btn {
            border-radius: 999px;
            padding-inline: 0.85rem;
            font-weight: 700;
            box-shadow: none;
        }

        .listing-action-view {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #537aef 0%, #8c57d1 55%, #ec8290 100%);
            box-shadow: 0 12px 24px rgba(140, 87, 209, 0.18);
        }

        .listing-action-view:hover,
        .listing-action-view:focus {
            color: #fff;
            background: linear-gradient(135deg, #4469df 0%, #7e4dca 55%, #df7484 100%);
            box-shadow: 0 14px 28px rgba(140, 87, 209, 0.24);
        }

        @media (max-width: 767.98px) {
            .listing-hero {
                padding: 1.2rem;
            }

            .listing-hero__title {
                font-size: 1.35rem;
            }
        }
    </style>
@endonce
