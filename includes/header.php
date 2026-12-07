<?php
// Komponen Header Shared UI - Wish Wash Wosh (Frontend Only)
$pageTitle = isset($pageTitle) ? $pageTitle : 'Wish Wash Wosh';
$bodyClass = isset($bodyClass) ? $bodyClass : 'bg-[#F4F6F8] text-[#111111] antialiased selection:bg-[#9EF05B] selection:text-[#111111]';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — Wish Wash Wosh</title>

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
                    },
                    colors: {
                        canvas: '#F4F6F8',
                        ink: '#111111',
                        limebrand: '#9EF05B',
                        limesoft: '#ECFCCB',
                        warmyellow: '#FACC15',
                        yellowsoft: '#FEF08A',
                    },
                    boxShadow: {
                        bento: '0 1px 2px rgba(16, 24, 40, 0.03), 0 4px 16px rgba(16, 24, 40, 0.02)',
                        'bento-hover': '0 4px 20px rgba(16, 24, 40, 0.06)',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #F4F6F8;
            color: #111111;
        }
        .font-mono-data {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-variant-numeric: tabular-nums;
        }
        .bento-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 1.5rem;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.03);
        }
        /* Scrollbar halus */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #D1D5DB;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #9CA3AF;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #FFFFFF !important;
            }
        }
    </style>
</head>
<body class="<?= htmlspecialchars($bodyClass) ?> min-h-screen flex flex-col">
