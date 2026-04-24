@once
    <style>
        .entry-page {
            --entry-primary: #537aef;
            --entry-secondary: #29aa85;
            --entry-primary-rgb: 83, 122, 239;
            --entry-soft: rgba(83, 122, 239, 0.12);
            --entry-shadow: 0 20px 44px rgba(18, 49, 74, 0.1);
        }

        .entry-hero {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            background:
                radial-gradient(circle at top right, rgba(255, 255, 255, 0.18), transparent 28%),
                linear-gradient(135deg, var(--entry-primary) 0%, var(--entry-secondary) 100%);
            box-shadow: 0 22px 48px rgba(18, 49, 74, 0.14);
        }

        .entry-hero::before {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            top: -70px;
            right: -35px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
        }

        .entry-hero::after {
            content: "";
            position: absolute;
            width: 130px;
            height: 130px;
            right: 115px;
            bottom: -55px;
            border: 18px solid rgba(255, 255, 255, 0.08);
            border-radius: 999px;
        }

        .entry-hero > * {
            position: relative;
            z-index: 1;
        }

        .entry-hero__eyebrow {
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

        .entry-hero__eyebrow::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #ffd166;
            box-shadow: 0 0 0 4px rgba(255, 209, 102, 0.2);
        }

        .entry-hero__title {
            margin: 0.9rem 0 0.35rem;
            color: #fff;
            font-size: 1.6rem;
            font-weight: 800;
        }

        .entry-hero__subtitle {
            max-width: 640px;
            color: rgba(255, 255, 255, 0.84);
            margin-bottom: 0;
        }

        .entry-link-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            min-width: 148px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 999px;
            padding: 0.78rem 1.1rem;
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            font-weight: 700;
            backdrop-filter: blur(6px);
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .entry-link-btn:hover,
        .entry-link-btn:focus {
            color: #fff;
            background: rgba(255, 255, 255, 0.22);
            transform: translateY(-1px);
        }

        .entry-mini-card {
            border: 0;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--entry-shadow);
            height: 100%;
        }

        .entry-mini-card .card-body {
            padding: 1.1rem 1.15rem;
        }

        .entry-mini-card--blue {
            background: linear-gradient(135deg, rgba(83, 122, 239, 0.16), rgba(125, 156, 255, 0.08));
        }

        .entry-mini-card--pink {
            background: linear-gradient(135deg, rgba(140, 87, 209, 0.14), rgba(236, 130, 144, 0.08));
        }

        .entry-mini-card--green {
            background: linear-gradient(135deg, rgba(41, 170, 133, 0.16), rgba(91, 231, 189, 0.08));
        }

        .entry-mini-card--amber {
            background: linear-gradient(135deg, rgba(235, 157, 89, 0.16), rgba(255, 209, 102, 0.08));
        }

        .entry-mini-label {
            display: block;
            margin-bottom: 0.35rem;
            color: #5c6b7c;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .entry-mini-value {
            display: block;
            color: #12314a;
            font-size: 1.5rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .entry-mini-hint {
            display: block;
            margin-top: 0.3rem;
            color: #6c7b8c;
            font-size: 0.86rem;
        }

        .entry-panel {
            border: 0;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--entry-shadow);
        }

        .entry-panel .card-header {
            padding: 1.2rem 1.3rem 1rem;
            border-bottom: 1px solid rgba(18, 49, 74, 0.06);
            background: linear-gradient(180deg, var(--entry-soft), rgba(255, 255, 255, 0));
        }

        .entry-panel .card-body {
            padding: 1.3rem;
            background: #fff;
        }

        .entry-panel-title {
            color: #12314a;
            font-size: 1.02rem;
            font-weight: 700;
        }

        .entry-panel-text {
            color: #6c7b8c;
            font-size: 0.9rem;
            margin-top: 0.2rem;
        }

        .entry-callout {
            border-radius: 18px;
            padding: 0.9rem 1rem;
            background: linear-gradient(135deg, var(--entry-soft), rgba(255, 255, 255, 0.5));
            color: #35506a;
        }

        .entry-callout strong {
            color: #12314a;
        }

        .entry-form .form-label {
            color: #12314a;
            font-weight: 700;
        }

        .entry-form .form-control,
        .entry-form .form-select,
        .entry-form .input-group-text {
            min-height: 48px;
            border-radius: 14px;
            border-color: rgba(18, 49, 74, 0.12);
            background: #fbfcff;
        }

        .entry-form textarea.form-control {
            min-height: 110px;
        }

        .entry-form .form-control[readonly] {
            background: rgba(var(--entry-primary-rgb), 0.05);
        }

        .entry-form .form-control:focus,
        .entry-form .form-select:focus {
            border-color: rgba(var(--entry-primary-rgb), 0.4);
            box-shadow: 0 0 0 0.25rem rgba(var(--entry-primary-rgb), 0.12);
            background: #fff;
        }

        .entry-form .form-text {
            color: #6c7b8c;
        }

        .entry-form .invalid-feedback {
            font-size: 0.82rem;
        }

        .entry-page .alert {
            border: 0;
            border-radius: 16px;
        }

        .entry-page .alert-danger {
            background: rgba(220, 53, 69, 0.12);
            color: #a61f32;
        }

        .entry-page .alert-warning {
            background: rgba(255, 193, 7, 0.14);
            color: #845600;
        }

        .entry-page .alert-link {
            color: inherit;
            font-weight: 700;
        }

        .entry-action-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .entry-secondary-btn {
            border-radius: 999px;
            padding: 0.78rem 1.15rem;
            border: 1px solid rgba(var(--entry-primary-rgb), 0.18);
            background: #fff;
            color: #12314a;
            font-weight: 700;
        }

        .entry-secondary-btn:hover,
        .entry-secondary-btn:focus {
            color: #12314a;
            background: rgba(var(--entry-primary-rgb), 0.05);
        }

        .entry-submit-btn {
            border: 0;
            border-radius: 999px;
            padding: 0.82rem 1.35rem;
            background: linear-gradient(135deg, var(--entry-primary) 0%, var(--entry-secondary) 100%);
            color: #fff;
            font-weight: 700;
            box-shadow: 0 16px 30px rgba(18, 49, 74, 0.12);
        }

        .entry-submit-btn:hover,
        .entry-submit-btn:focus {
            color: #fff;
            transform: translateY(-1px);
        }

        .entry-submit-btn:disabled {
            opacity: 0.7;
            transform: none;
        }

        .entry-outline-btn {
            border-radius: 999px;
            border: 1px solid rgba(var(--entry-primary-rgb), 0.18);
            background: rgba(var(--entry-primary-rgb), 0.06);
            color: #12314a;
            font-weight: 700;
        }

        .entry-outline-btn:hover,
        .entry-outline-btn:focus {
            background: rgba(var(--entry-primary-rgb), 0.12);
            color: #12314a;
        }

        .entry-table-shell {
            border: 1px solid rgba(18, 49, 74, 0.08);
            border-radius: 18px;
            overflow: hidden;
            background: #fff;
        }

        .entry-table {
            margin-bottom: 0;
        }

        .entry-table thead th {
            border-bottom-width: 1px;
            border-color: rgba(18, 49, 74, 0.08);
            background: rgba(var(--entry-primary-rgb), 0.06);
            color: #12314a;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            vertical-align: middle;
        }

        .entry-table tbody td {
            border-color: rgba(18, 49, 74, 0.06);
            vertical-align: middle;
        }

        .entry-page .list-group {
            border: 1px solid rgba(18, 49, 74, 0.08);
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
        }

        .entry-page .list-group-item {
            border-color: rgba(18, 49, 74, 0.06);
        }

        .entry-page .list-group-item-action:hover,
        .entry-page .list-group-item-action:focus {
            background: rgba(var(--entry-primary-rgb), 0.06);
        }

        @media (max-width: 767.98px) {
            .entry-hero {
                padding: 1.2rem;
            }

            .entry-hero__title {
                font-size: 1.35rem;
            }
        }
    </style>
@endonce
