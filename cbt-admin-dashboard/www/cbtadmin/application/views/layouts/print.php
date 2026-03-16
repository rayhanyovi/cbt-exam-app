<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($page_title); ?> | <?= html_escape(app_setting($site_settings, 'site_name', $app_name)); ?></title>
    <link rel="stylesheet" href="<?= base_url('theme/azzara/assets/css/fonts.css'); ?>">
    <style>
        :root {
            --ink: #0f172a;
            --muted: #475569;
            --line: #cbd5e1;
            --accent: #b45309;
            --paper: #ffffff;
            --soft: #f8fafc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: var(--ink);
            font-family: 'Open Sans', 'Segoe UI', sans-serif;
            background: #e2e8f0;
        }

        h1,
        h2,
        h3,
        h4 {
            margin: 0;
            font-family: Georgia, 'Times New Roman', serif;
        }

        p {
            margin: 0;
        }

        .print-toolbar {
            position: sticky;
            top: 0;
            z-index: 5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 24px;
            background: rgba(15, 23, 42, 0.94);
            color: #f8fafc;
        }

        .print-toolbar__actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .print-toolbar a,
        .print-toolbar button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 16px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(255, 255, 255, 0.1);
            color: inherit;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .print-toolbar button {
            background: linear-gradient(135deg, #d97706, #b45309);
            border-color: transparent;
        }

        .print-shell {
            width: min(1120px, calc(100% - 40px));
            margin: 24px auto 48px;
            padding: 32px 40px;
            background: var(--paper);
            box-shadow: 0 20px 48px rgba(15, 23, 42, 0.16);
        }

        .print-header {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding-bottom: 18px;
            border-bottom: 2px solid var(--ink);
            margin-bottom: 24px;
        }

        .print-header__eyebrow {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 8px;
        }

        .print-header h1 {
            font-size: 30px;
        }

        .print-header p,
        .print-meta,
        .meta-list dd,
        .doc-note {
            color: var(--muted);
            line-height: 1.6;
        }

        .meta-list {
            display: grid;
            grid-template-columns: max-content 1fr;
            gap: 4px 12px;
            margin: 0;
            min-width: 240px;
        }

        .meta-list dt {
            font-weight: 700;
        }

        .meta-list dd {
            margin: 0;
        }

        .summary-strip,
        .doc-grid,
        .card-grid {
            display: grid;
            gap: 16px;
        }

        .summary-strip {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            margin-bottom: 20px;
        }

        .summary-card,
        .doc-block,
        .candidate-card {
            border: 1px solid var(--line);
            border-radius: 14px;
            background: var(--soft);
        }

        .summary-card,
        .doc-block {
            padding: 16px 18px;
        }

        .summary-card strong {
            display: block;
            font-size: 28px;
            line-height: 1.1;
            margin: 8px 0 4px;
        }

        .doc-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .doc-block h3 {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .table-doc {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        .table-doc th,
        .table-doc td {
            border: 1px solid var(--line);
            padding: 10px 12px;
            vertical-align: top;
            text-align: left;
            font-size: 14px;
        }

        .table-doc thead th {
            background: #e2e8f0;
            font-weight: 700;
        }

        .table-doc tbody tr:nth-child(even) {
            background: rgba(248, 250, 252, 0.78);
        }

        .card-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .candidate-card {
            padding: 18px;
            page-break-inside: avoid;
        }

        .candidate-card__top {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
            padding-bottom: 12px;
            border-bottom: 1px dashed var(--line);
        }

        .candidate-card__code {
            min-width: 96px;
            padding: 10px 12px;
            border-radius: 12px;
            background: #fff7ed;
            border: 1px solid #fdba74;
            text-align: center;
            font-weight: 700;
        }

        .card-meta {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 8px 12px;
            font-size: 14px;
        }

        .card-meta strong {
            font-weight: 700;
        }

        .signature-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-top: 26px;
        }

        .signature-box {
            min-height: 120px;
            padding: 14px 16px;
            border: 1px dashed var(--line);
            border-radius: 14px;
            display: grid;
            align-content: space-between;
        }

        .signature-line {
            border-top: 1px solid var(--ink);
            margin-top: 48px;
            padding-top: 8px;
            font-weight: 700;
        }

        .empty-state {
            padding: 40px 24px;
            border: 1px dashed var(--line);
            border-radius: 16px;
            text-align: center;
            color: var(--muted);
            background: rgba(248, 250, 252, 0.9);
        }

        .page-break {
            page-break-before: always;
        }

        @media (max-width: 900px) {
            .print-shell {
                width: calc(100% - 24px);
                padding: 24px;
                margin-top: 12px;
            }

            .print-header,
            .summary-strip,
            .doc-grid,
            .card-grid,
            .signature-grid {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            body {
                background: #ffffff;
            }

            .print-toolbar {
                display: none;
            }

            .print-shell {
                width: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            .candidate-card,
            .doc-block,
            .summary-card {
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="print-toolbar">
        <div>
            <strong><?= html_escape($page_title); ?></strong>
            <div style="font-size: 13px; opacity: 0.82; margin-top: 2px;"><?= html_escape(app_setting($site_settings, 'site_name', $app_name)); ?></div>
        </div>
        <div class="print-toolbar__actions">
            <a href="<?= html_escape($back_url ?? site_url('documents')); ?>">Kembali</a>
            <button type="button" onclick="window.print()">Cetak</button>
        </div>
    </div>

    <main class="print-shell">
        <?php $this->load->view($view); ?>
    </main>
</body>
</html>
