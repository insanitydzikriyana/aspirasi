<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pengaduan Sarana Sekolah')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #1e293b;
            min-height: 100vh;
        }

        header {
            background: #2563eb;
            color: #fff;
            padding: 16px 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        header h1 {
            font-size: 1.2rem;
            font-weight: 700;
        }

        header .subtitle {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 24px 16px;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.08);
            padding: 24px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
        }

        .card h2 {
            font-size: 1.1rem;
            margin-bottom: 16px;
            color: #1e293b;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #1e293b;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        .btn-outline {
            background: transparent;
            border: 1.5px solid #cbd5e1;
            color: #475569;
        }

        .btn-outline:hover {
            border-color: #2563eb;
            color: #2563eb;
        }

        .btn-sm {
            padding: 6px 14px;
            font-size: 0.8rem;
        }

        .btn-full {
            width: 100%;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.9rem;
            font-family: inherit;
            transition: border 0.2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 6px;
            color: #475569;
        }

        .form-group {
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }

        th {
            background: #f1f5f9;
            text-align: left;
            padding: 10px 12px;
            font-weight: 600;
            color: #475569;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:hover {
            background: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-diproses,
        .badge-proses {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-selesai {
            background: #d1fae5;
            color: #065f46;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-top: 24px;
        }

        .hero-card {
            background: #fff;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 28px 20px;
            text-align: center;
            transition: all 0.2s;
            text-decoration: none;
            color: inherit;
        }

        .hero-card:hover {
            border-color: #2563eb;
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.12);
            transform: translateY(-2px);
        }

        .hero-card .icon {
            width: 56px;
            height: 56px;
            background: #eff6ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 1.5rem;
        }

        .hero-card h3 {
            font-size: 1rem;
            margin-bottom: 4px;
        }

        .hero-card p {
            font-size: 0.8rem;
            color: #64748b;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stat-card .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .stat-card .stat-num {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
        }

        .stat-card .stat-label {
            font-size: 0.75rem;
            color: #64748b;
        }

        .detail-list {
            display: grid;
            gap: 10px;
        }

        .detail-row {
            display: grid;
            grid-template-columns: minmax(130px, 180px) 1fr;
            align-items: start;
            gap: 12px;
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
        }

        .detail-label {
            color: #64748b;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .detail-value {
            font-weight: 600;
            font-size: 0.88rem;
            text-align: left;
            line-height: 1.45;
            word-break: break-word;
        }

        .detail-block-label {
            display: block;
            color: #64748b;
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .detail-note {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px;
            font-size: 0.88rem;
            line-height: 1.55;
            color: #334155;
            white-space: pre-wrap;
        }

        .detail-hero {
            background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 100%);
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            padding: 16px;
            display: flex;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .detail-eyebrow {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #1d4ed8;
            margin-bottom: 6px;
        }

        .detail-hero-title {
            margin: 0;
            font-size: 1.1rem;
            color: #0f172a;
        }

        .detail-hero-meta {
            margin-top: 6px;
            font-size: 0.82rem;
            color: #475569;
            line-height: 1.45;
        }

        .detail-chip-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-content: flex-start;
        }

        .detail-chip {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 999px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
            font-size: 0.76rem;
            font-weight: 700;
            line-height: 1;
        }

        .detail-split {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .detail-pane {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px;
            background: #fff;
        }

        .detail-pane-title {
            margin: 0 0 10px;
            font-size: 0.9rem;
            font-weight: 700;
            color: #334155;
        }

        .text-center {
            text-align: center;
        }

        .text-muted {
            color: #94a3b8;
            font-size: 0.85rem;
        }

        .notice {
            margin-bottom: 12px;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 0.85rem;
        }

        .notice-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .notice-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .nav-btns {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        footer {
            text-align: center;
            padding: 16px;
            font-size: 0.8rem;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            margin-top: 40px;
        }

        .table-scroll {
            overflow-x: auto;
        }

        .mono {
            font-family: Consolas, Monaco, "Courier New", monospace;
        }

        .admin-shell {
            display: flex;
            min-height: calc(100vh - 72px);
        }

        .admin-sidebar {
            width: 240px;
            background: #0f172a;
            color: #cbd5e1;
            padding: 20px 14px;
            border-right: 1px solid #1e293b;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .admin-brand {
            font-size: 1rem;
            font-weight: 700;
            color: #f8fafc;
            padding: 4px 8px;
        }

        .admin-subtitle {
            font-size: 0.78rem;
            color: #94a3b8;
            padding: 0 8px;
        }

        .admin-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-top: 6px;
        }

        .admin-link {
            display: block;
            width: 100%;
            text-align: left;
            text-decoration: none;
            color: #cbd5e1;
            background: transparent;
            border: none;
            border-radius: 8px;
            padding: 9px 10px;
            font-size: 0.86rem;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        .admin-link:hover {
            background: #1e293b;
            color: #fff;
        }

        .admin-link.is-active {
            background: #2563eb;
            color: #fff;
        }

        .admin-main {
            flex: 1;
            min-width: 0;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 8px;
                text-align: center;
            }

            .hero-grid {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
            }

            table {
                font-size: 0.75rem;
            }

            td,
            th {
                padding: 6px 8px;
            }

            .detail-row {
                grid-template-columns: 1fr;
                gap: 6px;
            }

            .detail-split {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 900px) {
            .admin-shell {
                flex-direction: column;
            }

            .admin-sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #1e293b;
                padding: 12px;
            }

            .admin-menu {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .admin-link {
                width: auto;
            }

            .detail-split {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
@yield('content')
<footer>
    Sistem Pengaduan Sarana Sekolah | Insanity Dzikriyana
</footer>
</body>
</html>
