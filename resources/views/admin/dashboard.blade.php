<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - SIMRS</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        * {
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }

        body {
            background: #f3f7fa;
            color: #1e293b;
        }

        /* NAVBAR */
        nav {
            background: rgba(255, 255, 255, .96) !important;
            border-bottom: 1px solid #e7edf1 !important;
            box-shadow: 0 3px 15px rgba(15, 40, 50, .04);
            backdrop-filter: blur(14px);
        }

        nav .h-20 {
            min-height: 76px;
        }

        /* MAIN CONTENT */
        main {
            max-width: 1500px !important;
            padding-top: 32px !important;
            padding-bottom: 20px;
        }

        /* HERO DASHBOARD */
        .admin-hero {
            position: relative;
            overflow: hidden;
            padding: 30px;
            border-radius: 22px;
            background: linear-gradient(120deg, #123e47, #087e80, #13a69a);
            box-shadow: 0 12px 30px rgba(8, 126, 128, .13);
            margin-bottom: 32px;
        }

        .admin-hero::after {
            content: "✚";
            position: absolute;
            right: 35px;
            top: -55px;
            font-size: 190px;
            line-height: 1;
            color: rgba(255,255,255,.07);
            pointer-events: none;
        }

        .admin-hero > p {
            color: #a7f3e8 !important;
            font-weight: 700;
            letter-spacing: .14em;
            font-size: 11px;
        }

        .admin-hero h1 {
            color: white !important;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .admin-hero .text-gray-500 {
            color: #d4f1ef !important;
        }

        .admin-hero .mb-8 {
            position: relative;
            z-index: 1;
        }

        /* TOMBOL */
        main a,
        nav button {
            transition: all .22s ease;
        }

        main a:hover {
            filter: brightness(.97);
        }

        main button:hover {
            transform: translateY(-1px);
        }

        /* STATISTIK */
        main .grid > div.bg-white {
            border: 1px solid #e6edf1;
            border-radius: 18px;
            box-shadow: 0 3px 12px rgba(15, 40, 50, .035);
            transition: all .25s ease;
        }

        main .grid > div.bg-white:hover {
            transform: translateY(-4px);
            box-shadow: 0 13px 28px rgba(15, 40, 50, .075);
        }

        /* PANEL TABEL */
        main > div.bg-white {
            border: 1px solid #e6edf1;
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(15, 40, 50, .035);
            overflow: hidden;
            transition: box-shadow .2s ease;
        }

        main > div.bg-white:hover {
            box-shadow: 0 8px 24px rgba(15, 40, 50, .055);
        }

        /* HEADER PANEL */
        main > div.bg-white > .p-6 {
            background: #fff;
        }

        /* TABLE */
        .table-scroll {
            overflow-x: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        .table-scroll::-webkit-scrollbar {
            height: 7px;
        }

        .table-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .table-scroll table {
            width: 100%;
            min-width: 760px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-scroll thead {
            background: #f7fafc;
        }

        .table-scroll thead th {
            padding-top: 16px;
            padding-bottom: 16px;
            color: #64748b;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .045em;
            white-space: nowrap;
        }

        .table-scroll tbody td {
            padding-top: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f0f4f6;
            vertical-align: middle;
        }

        .table-scroll tbody tr {
            transition: background .18s ease;
        }

        .table-scroll tbody tr:hover {
            background: #f5fafb;
        }

        .table-scroll tbody tr:last-child td {
            border-bottom: none;
        }

        /* STATUS */
        .status {
            display: inline-flex;
            align-items: center;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .status-perawat {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-dokter {
            background: #ede9fe;
            color: #6d28d9;
        }

        .status-farmasi {
            background: #cffafe;
            color: #0e7490;
        }

        .status-proses {
            background: #ffedd5;
            color: #c2410c;
        }

        .status-selesai {
            background: #dcfce7;
            color: #166534;
        }

        .status-batal {
            background: #fee2e2;
            color: #991b1b;
        }

        /* JUDUL */
        main h1,
        main h3 {
            letter-spacing: -.035em;
        }

        /* DROPDOWN AKUN */
        details > summary {
            outline: none;
            transition: background .2s ease;
        }

        details[open] > summary {
            background: #f1f8f8;
        }

        details > div {
            box-shadow: 0 15px 35px rgba(15, 40, 50, .13);
        }

        /* FOOTER */
        main .text-center.text-sm.text-gray-400 {
            border-top: 1px solid #e4ebef;
            padding-top: 24px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            main {
                padding-left: 16px !important;
                padding-right: 16px !important;
                padding-top: 22px !important;
            }

            nav .max-w-7xl {
                padding-left: 16px;
                padding-right: 16px;
            }

            nav .h-20 {
                min-height: 68px;
            }

            .admin-hero {
                padding: 23px 20px;
            }

            .admin-hero h1 {
                font-size: 24px;
            }

            .admin-hero::after {
                font-size: 120px;
                right: 5px;
                top: -20px;
            }

            main .table-scroll {
                margin-left: -1px;
                margin-right: -1px;
            }
        }

        /* PRINT */
        @media print {
            nav,
            main a,
            main button {
                display: none !important;
            }

            body {
                background: white !important;
            }

            main > div.bg-white {
                box-shadow: none !important;
                break-inside: avoid;
            }
        }

    
        /* =====================================================
           PENYEMPURNAAN VISUAL - TANPA MENGUBAH STRUKTUR HTML
           ===================================================== */

        :root {
            --simrs-primary: #087f82;
            --simrs-primary-dark: #075b62;
            --simrs-ink: #18343b;
            --simrs-muted: #71838b;
            --simrs-line: #e7eef0;
            --simrs-surface: #ffffff;
            --simrs-background: #f4f8f9;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background:
                radial-gradient(circle at 8% 0%, rgba(13, 148, 136, .055), transparent 26rem),
                var(--simrs-background);
            color: var(--simrs-ink);
            -webkit-font-smoothing: antialiased;
        }

        nav {
            background: rgba(255, 255, 255, .92) !important;
            border-bottom: 1px solid rgba(220, 232, 234, .9) !important;
            box-shadow: 0 5px 24px rgba(20, 55, 65, .045) !important;
        }

        nav .h-20 {
            min-height: 78px;
        }

        nav .w-11.h-11 {
            border-radius: 15px;
            background: linear-gradient(145deg, #0c9290, #075b62) !important;
            box-shadow: 0 7px 16px rgba(8, 127, 130, .2);
        }

        nav details > summary {
            border: 1px solid transparent;
        }

        nav details > summary:hover {
            background: #f2f9f8 !important;
            border-color: #e1efed;
        }

        nav details[open] > summary {
            background: #f2f9f8 !important;
            border-color: #dcecea;
        }

        nav details > div {
            border: 1px solid #e5edef;
            border-radius: 17px;
            box-shadow: 0 18px 45px rgba(19, 55, 65, .14);
        }

        nav details form button {
            border: 1px solid transparent;
        }

        nav details form button:hover {
            background: #effaf8 !important;
            border-color: #d8efeb;
            transform: translateX(2px);
        }

        nav form button[type="submit"] {
            box-shadow: 0 4px 10px rgba(220, 38, 38, .06);
        }

        main {
            max-width: 1540px !important;
            padding-top: 36px !important;
            padding-bottom: 30px !important;
        }

        main > div:first-child > p:first-child {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border: 1px solid #ccebe6;
            border-radius: 999px;
            background: #eaf8f5;
            color: #087f78 !important;
            font-size: 10px;
            letter-spacing: .13em;
        }

        main > div:first-child > p:first-child::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #0d9488;
            box-shadow: 0 0 0 4px rgba(13, 148, 136, .11);
        }

        main h1,
        main h3 {
            color: #17343b;
            letter-spacing: -.04em;
        }

        main h1 {
            line-height: 1.2;
        }

        main > div:first-child a {
            min-height: 46px;
            border-radius: 13px !important;
            box-shadow: 0 5px 13px rgba(15, 50, 60, .08);
        }

        main > div:first-child a:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(15, 50, 60, .13);
        }

        main .grid > div.bg-white,
        main > div.bg-white {
            border: 1px solid var(--simrs-line) !important;
            border-radius: 18px !important;
            background: rgba(255, 255, 255, .96);
            box-shadow: 0 4px 16px rgba(26, 61, 70, .035) !important;
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        main .grid > div.bg-white:hover {
            transform: translateY(-3px);
            border-color: #d3e8e5 !important;
            box-shadow: 0 12px 26px rgba(26, 61, 70, .075) !important;
        }

        /* Kartu statistik pengguna */
        main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-4 > div {
            position: relative;
            overflow: hidden;
            min-height: 142px;
        }

        main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-4 > div::after {
            content: "";
            position: absolute;
            right: -24px;
            bottom: -42px;
            width: 112px;
            height: 112px;
            border-radius: 50%;
            background: rgba(13, 148, 136, .035);
            pointer-events: none;
        }

        main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-4 > div > div > div:last-child {
            border-radius: 15px;
        }

        main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-6 > div {
            position: relative;
            overflow: hidden;
            min-height: 112px;
            padding: 19px !important;
        }

        main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-6 > div::before {
            content: "";
            position: absolute;
            left: 0;
            top: 18px;
            bottom: 18px;
            width: 3px;
            border-radius: 0 5px 5px 0;
            background: #b8deda;
        }

        main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-6 > div:nth-child(3)::before {
            background: #60a5fa;
        }

        main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-6 > div:nth-child(4)::before {
            background: #a78bfa;
        }

        main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-6 > div:nth-child(5)::before {
            background: #22c1c3;
        }

        main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-6 > div:nth-child(6)::before {
            background: #4ade80;
        }

        /* Panel dan judul tabel */
        main > div.bg-white > .p-6 {
            padding: 22px 25px !important;
            background: linear-gradient(180deg, #fff, #fcfefe);
            border-bottom-color: #eaf0f1 !important;
        }

        main > div.bg-white h3 {
            font-size: 16px;
            font-weight: 750;
        }

        main > div.bg-white .p-6 p {
            color: var(--simrs-muted);
        }

        .table-scroll {
            scrollbar-color: #b9cecf transparent;
        }

        .table-scroll table {
            min-width: 780px;
        }

        .table-scroll thead {
            background: #f5f9f9 !important;
        }

        .table-scroll thead th {
            padding: 15px 24px !important;
            color: #63777e !important;
            font-size: 10px !important;
            font-weight: 800 !important;
            letter-spacing: .075em;
        }

        .table-scroll tbody td {
            padding: 16px 24px !important;
            color: #52666e;
            font-size: 12px;
            border-bottom: 1px solid #edf2f3 !important;
        }

        .table-scroll tbody tr {
            transition: background .18s ease;
        }

        .table-scroll tbody tr:hover {
            background: #f4faf9 !important;
        }

        .table-scroll tbody tr:last-child td {
            border-bottom: 0 !important;
        }

        .table-scroll tbody td .font-semibold {
            color: #29464d;
        }

        .table-scroll tbody td .text-xs {
            line-height: 1.55;
        }

        /* Label status kunjungan */
        .status {
            padding: 6px 10px;
            border: 1px solid transparent;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .01em;
        }

        .status-menunggu {
            background: #fff7df;
            color: #986515;
            border-color: #f6e8b9;
        }

        .status-perawat {
            background: #edf5ff;
            color: #2862a8;
            border-color: #d9e9ff;
        }

        .status-dokter {
            background: #f3efff;
            color: #7047b7;
            border-color: #e6ddff;
        }

        .status-farmasi {
            background: #e9fafa;
            color: #087b83;
            border-color: #ccefee;
        }

        .status-proses {
            background: #fff2e7;
            color: #b65a1b;
            border-color: #ffe0c5;
        }

        .status-selesai {
            background: #eaf8ef;
            color: #237447;
            border-color: #d1efdc;
        }

        .status-batal {
            background: #fff0f0;
            color: #b33b43;
            border-color: #f9d8da;
        }

        /* Badge jumlah data dan spesialisasi */
        main .rounded-full.bg-blue-50,
        main .rounded-full.bg-teal-50 {
            border: 1px solid #dceceb;
            font-size: 11px !important;
        }

        main .table-scroll tbody td span:not(.status) {
            display: inline-flex;
            align-items: center;
            line-height: 1.5;
        }

        /* Footer */
        main .text-center.text-sm.text-gray-400 {
            margin-top: 8px;
            padding-top: 23px;
            border-top: 1px solid #e2ebec;
            color: #91a2a7 !important;
            font-size: 11px;
            letter-spacing: .025em;
        }

        /* Fokus keyboard */
        a:focus-visible,
        button:focus-visible,
        summary:focus-visible {
            outline: 3px solid rgba(13, 148, 136, .28);
            outline-offset: 3px;
        }

        /* Responsif */
        @media (max-width: 1024px) {
            main {
                padding-left: 22px !important;
                padding-right: 22px !important;
            }

            main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-6 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            main {
                padding: 24px 16px !important;
            }

            nav .max-w-7xl {
                padding-left: 16px;
                padding-right: 16px;
            }

            nav .h-20 {
                min-height: 68px;
            }

            nav .text-xs {
                max-width: 190px;
            }

            main > div:first-child {
                margin-bottom: 25px;
            }

            main > div:first-child > div {
                gap: 18px;
            }

            main > div:first-child a {
                flex: 1 1 auto;
                justify-content: center;
                padding: 11px 14px !important;
                font-size: 12px;
            }

            main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-6 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-4 {
                gap: 12px;
            }

            main > div.bg-white > .p-6 {
                padding: 18px !important;
            }

            .table-scroll table {
                min-width: 760px;
            }
        }

        @media (max-width: 420px) {
            nav .text-sm.font-semibold {
                max-width: 115px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            nav details > div {
                width: min(288px, calc(100vw - 32px));
            }

            main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-6 {
                grid-template-columns: 1fr 1fr;
            }

            main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-6 > div {
                padding: 15px !important;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }

        @media print {
            body {
                background: #fff !important;
            }

            main .grid > div.bg-white,
            main > div.bg-white {
                box-shadow: none !important;
                border: 1px solid #d8e0e2 !important;
            }
        }


        /* =====================================================
           PALET WARNA BARU: NAVY & VIOLET
           Hanya mengubah warna, tanpa mengubah struktur/logic.
           ===================================================== */
        :root {
            --simrs-primary: #635bdb;
            --simrs-primary-dark: #4338a8;
            --simrs-ink: #202044;
            --simrs-muted: #777795;
            --simrs-line: #e8e7f3;
            --simrs-background: #f6f5fc;
        }

        body {
            background:
                radial-gradient(circle at 8% 0%, rgba(99, 91, 219, .10), transparent 27rem),
                #f6f5fc !important;
            color: #202044 !important;
        }

        nav .w-11.h-11 {
            background: linear-gradient(145deg, #7770ee, #4338a8) !important;
            box-shadow: 0 7px 18px rgba(79, 70, 190, .25) !important;
        }

        nav details > summary:hover,
        nav details[open] > summary {
            background: #f1efff !important;
            border-color: #dedbff !important;
        }

        nav details form button:hover {
            background: #f1efff !important;
            border-color: #dedbff !important;
        }

        main > div:first-child > p:first-child {
            background: #efedff !important;
            border-color: #dcd8ff !important;
            color: #5148bd !important;
        }

        main > div:first-child > p:first-child::before {
            background: #7168e8 !important;
            box-shadow: 0 0 0 4px rgba(113, 104, 232, .14) !important;
        }

        main h1,
        main h3 {
            color: #24234d !important;
        }

        main .text-teal-600,
        main .text-teal-700,
        nav .text-teal-600,
        nav .text-teal-700 {
            color: #5b52c8 !important;
        }

        main .bg-teal-600,
        nav .bg-teal-600 {
            background-color: #635bdb !important;
        }

        main .hover\:bg-teal-700:hover {
            background-color: #4338a8 !important;
        }

        main .bg-teal-50,
        nav .bg-teal-50 {
            background-color: #f0efff !important;
        }

        main .border-teal-100,
        main .border-teal-200 {
            border-color: #dedbff !important;
        }

        main .grid > div.bg-white:hover {
            border-color: #d7d3ff !important;
            box-shadow: 0 12px 26px rgba(79, 70, 190, .10) !important;
        }

        main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-4 > div::after {
            background: rgba(99, 91, 219, .07) !important;
        }

        main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-6 > div::before {
            background: #aaa5f3 !important;
        }

        .table-scroll thead {
            background: #f1f0fb !important;
        }

        .table-scroll tbody tr:hover {
            background: #f7f6ff !important;
        }

        .status-farmasi {
            background: #f0efff !important;
            color: #5b52c8 !important;
            border-color: #dedbff !important;
        }

        a:focus-visible,
        button:focus-visible,
        summary:focus-visible {
            outline-color: rgba(99, 91, 219, .35) !important;
        }

    

        /* =========================================================
           PENYESUAIAN AKHIR: TEMA HIJAU + TABEL LEBIH RINGKAS
           Hanya CSS, struktur HTML dan Blade tidak diubah.
        ========================================================= */

        :root {
            --simrs-primary: #07845f;
            --simrs-primary-dark: #065f46;
            --simrs-ink: #183b32;
            --simrs-muted: #71877f;
            --simrs-line: #e1eee8;
            --simrs-surface: #ffffff;
            --simrs-background: #f3f8f5;
        }

        body {
            background: #f3f8f5 !important;
            color: #183b32 !important;
        }

        .admin-hero {
            background: linear-gradient(120deg, #064e3b, #07845f, #10a878) !important;
            box-shadow: 0 12px 30px rgba(7, 132, 95, .16) !important;
        }

        .admin-hero > p {
            color: #bbf7df !important;
        }

        main .text-teal-600,
        main .text-teal-700,
        nav .text-teal-600,
        nav .text-teal-700 {
            color: #07845f !important;
        }

        main .bg-teal-600,
        nav .bg-teal-600 {
            background-color: #07845f !important;
        }

        main .hover\:bg-teal-700:hover {
            background-color: #065f46 !important;
        }

        main .bg-teal-50,
        nav .bg-teal-50 {
            background-color: #eaf7f1 !important;
        }

        main .border-teal-100,
        main .border-teal-200 {
            border-color: #cceadd !important;
        }

        main .grid > div.bg-white:hover {
            border-color: #cceadd !important;
            box-shadow: 0 12px 26px rgba(7, 132, 95, .10) !important;
        }

        main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-4 > div::after {
            background: rgba(7, 132, 95, .07) !important;
        }

        main .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-6 > div::before {
            background: #72c9a6 !important;
        }

        .table-scroll {
            max-height: 430px;
            overflow-x: auto;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #a8cdbb #f3f8f5;
            border-top: 1px solid #edf3ef;
        }

        .table-scroll::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        .table-scroll::-webkit-scrollbar-track {
            background: #f3f8f5;
        }

        .table-scroll::-webkit-scrollbar-thumb {
            background: #a8cdbb;
            border-radius: 20px;
        }

        .table-scroll table {
            min-width: 760px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-scroll thead {
            position: sticky;
            top: 0;
            z-index: 5;
            background: #eaf5ef !important;
        }

        .table-scroll thead th {
            padding: 11px 18px !important;
            color: #45685a !important;
            background: #eaf5ef !important;
            font-size: 10px !important;
            line-height: 1.35;
            white-space: nowrap;
        }

        .table-scroll tbody td {
            padding: 11px 18px !important;
            font-size: 12px !important;
            line-height: 1.45;
            color: #526b60 !important;
        }

        .table-scroll tbody tr:nth-child(even) {
            background: #fbfdfb;
        }

        .table-scroll tbody tr:hover {
            background: #eff9f3 !important;
        }

        .table-scroll tbody td .font-semibold {
            color: #244b3b !important;
        }

        .table-scroll .status-farmasi {
            background: #e4f6ed !important;
            color: #08744f !important;
            border-color: #c8ead8 !important;
        }

        a:focus-visible,
        button:focus-visible,
        summary:focus-visible {
            outline-color: rgba(7, 132, 95, .35) !important;
        }

        @media (max-width: 768px) {
            .table-scroll {
                max-height: 360px;
            }

            .table-scroll thead th,
            .table-scroll tbody td {
                padding: 10px 13px !important;
            }
        }



        /* =========================================================
           PENYESUAIAN TAMPILAN DASHBOARD ADMIN
           Diselaraskan dengan tema halaman Monitoring.
           CSS saja: struktur Blade, variabel, route, dan logic tetap.
        ========================================================= */

        :root {
            --monitoring-teal: #087e80;
            --monitoring-teal-dark: #123e47;
            --monitoring-ink: #18343b;
            --monitoring-muted: #71838b;
            --monitoring-line: #e6edef;
            --monitoring-bg: #f4f7fa;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--monitoring-bg) !important;
            color: var(--monitoring-ink) !important;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* Header navigasi */
        body > nav {
            background: rgba(255, 255, 255, .96) !important;
            border-bottom: 1px solid var(--monitoring-line) !important;
            box-shadow: 0 4px 18px rgba(18, 62, 71, .055) !important;
            backdrop-filter: blur(14px);
        }

        nav .w-11.h-11 {
            background: linear-gradient(145deg, var(--monitoring-teal), var(--monitoring-teal-dark)) !important;
            border-radius: 14px !important;
            box-shadow: 0 7px 17px rgba(8, 126, 128, .20) !important;
        }

        nav .bg-teal-100 {
            background: #e6f5f3 !important;
        }

        nav .text-teal-700,
        nav .text-teal-600 {
            color: var(--monitoring-teal) !important;
        }

        nav details > summary {
            border: 1px solid transparent;
            border-radius: 13px;
            transition: background .2s ease, border-color .2s ease;
        }

        nav details > summary:hover,
        nav details[open] > summary {
            background: #f0f8f7 !important;
            border-color: #dcecea;
        }

        nav details > div {
            border: 1px solid var(--monitoring-line) !important;
            border-radius: 16px !important;
            box-shadow: 0 16px 38px rgba(18, 62, 71, .13) !important;
        }

        /* Area konten */
        main {
            max-width: 1540px !important;
            padding-top: 34px !important;
            padding-bottom: 32px !important;
        }

        main h1,
        main h3 {
            color: var(--monitoring-ink) !important;
            letter-spacing: -.035em;
        }

        /* Hero/header dashboard */
        main > div:first-child {
            position: relative;
            overflow: hidden;
            padding: 28px 30px;
            margin-bottom: 28px !important;
            border-radius: 21px;
            background: linear-gradient(120deg, #123e47, #087e80, #13a69a);
            box-shadow: 0 12px 28px rgba(8, 126, 128, .14);
        }

        main > div:first-child::after {
            content: "✚";
            position: absolute;
            right: 26px;
            top: -45px;
            color: rgba(255, 255, 255, .065);
            font-size: 170px;
            line-height: 1;
            pointer-events: none;
        }

        main > div:first-child > p:first-child {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 11px;
            border: 1px solid rgba(204, 251, 241, .25) !important;
            border-radius: 999px;
            background: rgba(204, 251, 241, .12) !important;
            color: #b9f3e8 !important;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .14em;
        }

        main > div:first-child > p:first-child::before {
            background: #8ce5d4 !important;
            box-shadow: 0 0 0 4px rgba(140, 229, 212, .13) !important;
        }

        main > div:first-child h1 {
            color: #fff !important;
            font-size: clamp(25px, 3vw, 32px);
            font-weight: 800;
        }

        main > div:first-child .text-gray-500 {
            color: #d5eeeb !important;
        }

        main > div:first-child > div,
        main > div:first-child > div > div {
            position: relative;
            z-index: 1;
        }

        main > div:first-child a {
            min-height: 44px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 12px !important;
            box-shadow: 0 5px 14px rgba(8, 40, 45, .12);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        main > div:first-child a:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(8, 40, 45, .18);
        }

        main > div:first-child a.bg-indigo-600 {
            background: rgba(255, 255, 255, .14) !important;
            color: #fff !important;
        }

        main > div:first-child a.bg-indigo-600:hover {
            background: rgba(255, 255, 255, .23) !important;
        }

        /* Kartu statistik */
        main .grid > div.bg-white {
            border: 1px solid var(--monitoring-line) !important;
            border-radius: 18px !important;
            background: #fff !important;
            box-shadow: 0 4px 15px rgba(18, 62, 71, .04) !important;
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        main .grid > div.bg-white:hover {
            transform: translateY(-3px);
            border-color: #cfe5e3 !important;
            box-shadow: 0 12px 26px rgba(18, 62, 71, .085) !important;
        }

        main .grid > div.bg-white .text-gray-800 {
            color: #203f46 !important;
        }

        main .grid > div.bg-white .text-gray-500,
        main .grid > div.bg-white .text-gray-400 {
            color: var(--monitoring-muted) !important;
        }

        /* Panel tabel */
        main > div.bg-white {
            overflow: hidden;
            border: 1px solid var(--monitoring-line) !important;
            border-radius: 19px !important;
            background: #fff !important;
            box-shadow: 0 4px 16px rgba(18, 62, 71, .04) !important;
        }

        main > div.bg-white > .p-6 {
            padding: 21px 24px !important;
            background: linear-gradient(180deg, #fff, #fcfefe);
            border-bottom: 1px solid #eaf0f1 !important;
        }

        main > div.bg-white h3 {
            font-size: 16px;
            font-weight: 750;
        }

        main > div.bg-white .p-6 p {
            color: var(--monitoring-muted);
        }

        /* Tabel */
        .table-scroll {
            max-height: 430px;
            overflow: auto;
            border-top: 1px solid #edf2f3;
            scrollbar-width: thin;
            scrollbar-color: #bfd2d2 #f5f9f9;
        }

        .table-scroll::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        .table-scroll::-webkit-scrollbar-thumb {
            background: #bfd2d2;
            border-radius: 20px;
        }

        .table-scroll table {
            min-width: 760px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-scroll thead {
            position: sticky;
            top: 0;
            z-index: 5;
            background: #f2f8f8 !important;
        }

        .table-scroll thead th {
            padding: 13px 19px !important;
            background: #f2f8f8 !important;
            color: #61777d !important;
            font-size: 10px !important;
            font-weight: 800 !important;
            letter-spacing: .065em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table-scroll tbody td {
            padding: 13px 19px !important;
            color: #526970 !important;
            font-size: 12px !important;
            line-height: 1.5;
            border-bottom: 1px solid #edf2f3 !important;
            vertical-align: middle;
        }

        .table-scroll tbody tr {
            transition: background .18s ease;
        }

        .table-scroll tbody tr:nth-child(even) {
            background: #fbfdfd;
        }

        .table-scroll tbody tr:hover {
            background: #f1f9f8 !important;
        }

        .table-scroll tbody tr:last-child td {
            border-bottom: 0 !important;
        }

        .table-scroll tbody td .font-semibold {
            color: #29464d !important;
        }

        /* Badge status */
        .status {
            padding: 6px 10px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 750;
            white-space: nowrap;
        }

        .status-menunggu {
            background: #fff7df !important;
            color: #986515 !important;
            border-color: #f4e6b8 !important;
        }

        .status-perawat {
            background: #edf5ff !important;
            color: #2862a8 !important;
            border-color: #d9e9ff !important;
        }

        .status-dokter {
            background: #f3efff !important;
            color: #7047b7 !important;
            border-color: #e6ddff !important;
        }

        .status-farmasi {
            background: #e9fafa !important;
            color: #087b83 !important;
            border-color: #ccefee !important;
        }

        .status-proses {
            background: #fff2e7 !important;
            color: #b65a1b !important;
            border-color: #ffe0c5 !important;
        }

        .status-selesai {
            background: #eaf8ef !important;
            color: #237447 !important;
            border-color: #d1efdc !important;
        }

        .status-batal {
            background: #fff0f0 !important;
            color: #b33b43 !important;
            border-color: #f9d8da !important;
        }

        /* Warna tombol dan elemen teal */
        main .bg-teal-600,
        nav .bg-teal-600 {
            background-color: var(--monitoring-teal) !important;
        }

        main .hover\:bg-teal-700:hover {
            background-color: #075f63 !important;
        }

        main .text-teal-600,
        main .text-teal-700,
        nav .text-teal-600,
        nav .text-teal-700 {
            color: var(--monitoring-teal) !important;
        }

        main .bg-teal-50,
        nav .bg-teal-50 {
            background-color: #eaf7f6 !important;
        }

        main .border-teal-100,
        main .border-teal-200 {
            border-color: #cfe9e6 !important;
        }

        /* Footer dan aksesibilitas */
        main .text-center.text-sm.text-gray-400 {
            margin-top: 8px;
            padding-top: 22px;
            border-top: 1px solid #e4ecee;
            color: #91a2a7 !important;
            font-size: 11px;
            letter-spacing: .025em;
        }

        a:focus-visible,
        button:focus-visible,
        summary:focus-visible {
            outline: 3px solid rgba(8, 126, 128, .28);
            outline-offset: 3px;
        }

        @media (max-width: 768px) {
            main {
                padding: 22px 16px !important;
            }

            main > div:first-child {
                padding: 22px 19px;
                border-radius: 17px;
            }

            main > div:first-child::after {
                right: 4px;
                top: -18px;
                font-size: 115px;
            }

            main > div:first-child h1 {
                font-size: 24px;
            }

            main > div:first-child a {
                flex: 1 1 auto;
                justify-content: center;
                padding: 10px 13px !important;
                font-size: 12px;
            }

            main > div.bg-white > .p-6 {
                padding: 17px !important;
            }

            .table-scroll {
                max-height: 360px;
            }

            .table-scroll thead th,
            .table-scroll tbody td {
                padding: 10px 13px !important;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }

    </style>

</head>


<body class="min-h-screen">


    {{-- ========================================================= --}}
    {{-- NAVBAR --}}
    {{-- ========================================================= --}}

    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-6">

            <div class="h-20 flex items-center justify-between">

                <div class="flex items-center gap-3">

                    <div class="w-11 h-11 rounded-xl bg-teal-600 flex items-center justify-center text-white text-xl">
                        🏥
                    </div>

                    <div>

                        <h1 class="font-bold text-xl text-gray-800">
                            SIMRS
                        </h1>

                        <p class="text-xs text-gray-500">
                            Sistem Informasi Manajemen Rumah Sakit
                        </p>

                    </div>

                </div>


                <div class="flex items-center gap-5">

                <div class="relative">

                    <details class="relative">

                        <summary class="list-none cursor-pointer flex items-center gap-3
                                        rounded-xl px-3 py-2 hover:bg-gray-50 transition">

                            <div class="w-10 h-10 rounded-full bg-teal-100
                                        flex items-center justify-center text-teal-700">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-6 h-6"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5.121 17.804A9 9 0 0112 15a9 9 0 016.879 2.804M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>

                            <div class="text-left">
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ auth()->user()->name }}
                                </p>
                                <p class="text-xs text-teal-600 font-medium">
                                    Administrator
                                </p>
                            </div>

                            <svg class="w-4 h-4 text-gray-500"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7"/>
                            </svg>

                        </summary>

                        <div class="absolute right-0 mt-3 w-72 bg-white rounded-2xl
                                    shadow-xl border border-gray-100 z-50 overflow-hidden">

                            
                                <div class="p-3 border-b border-gray-100">
                                    <p class="text-sm font-bold text-gray-800">
                                        Pilih Akun Pengguna
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Masuk menggunakan akun yang terdaftar.
                                    </p>
                                </div>

                                <div class="max-h-96 overflow-y-auto p-2">

                                    @forelse ($availableUsers as $user)

                                        @php
                                            $roleLabels = [
                                                'administrasi' => 'Administrasi',
                                                'dokter' => 'Dokter',
                                                'perawat' => 'Perawat',
                                                'farmasi' => 'Farmasi',
                                                'kasir' => 'Kasir',
                                            ];

                                            $roleIcons = [
                                                'administrasi' => '📝',
                                                'dokter' => '👨‍⚕️',
                                                'perawat' => '🩺',
                                                'farmasi' => '💊',
                                                'kasir' => '💰',
                                            ];
                                        @endphp

                                        <form
                                            method="POST"
                                            action="{{ route('admin.impersonate.start', $user->id) }}"
                                        >
                                            @csrf

                                            <button
                                                type="submit"
                                                onclick="return confirm('Masuk sebagai {{ addslashes($user->name) }}?')"
                                                class="w-full flex items-center gap-3 px-3 py-3
                                                    rounded-xl hover:bg-teal-50 text-left transition"
                                            >

                                                <span class="text-xl">
                                                    {{ $roleIcons[$user->role] ?? '👤' }}
                                                </span>

                                                <span class="flex-1 min-w-0">
                                                    <span class="block text-sm font-semibold text-gray-800 truncate">
                                                        {{ $user->name }}
                                                    </span>

                                                    <span class="block text-xs text-gray-500 truncate">
                                                        {{ $user->email }}
                                                    </span>

                                                    <span class="block text-xs text-teal-600 mt-1">
                                                        {{ $roleLabels[$user->role] ?? ucfirst($user->role) }}

                                                        @if ($user->role === 'dokter' && $user->specialization)
                                                            · {{ ucfirst(str_replace('-', ' ', $user->specialization)) }}
                                                        @endif
                                                    </span>
                                                </span>

                                                <span class="text-gray-400 text-sm">
                                                    →
                                                </span>

                                            </button>
                                        </form>

                                    @empty

                                        <p class="text-sm text-gray-500 text-center py-5">
                                            Belum ada akun pengguna lain.
                                        </p>

                                    @endforelse

                                </div>
                    </details>

                </div>



                    <form method="POST" action="{{ route('logout') }}">

                        @csrf

                        <button
                            type="submit"
                            class="px-4 py-2 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 transition font-medium text-sm"
                        >
                            Logout
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </nav>



    {{-- ========================================================= --}}
    {{-- CONTENT --}}
    {{-- ========================================================= --}}

    <main class="max-w-7xl mx-auto px-6 py-8">


        {{-- HEADER --}}

        <div class="mb-8">

            <p class="text-sm text-teal-600 font-semibold mb-1">
                ADMINISTRATOR
            </p>

            <div class="mb-8 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">

                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        Dashboard Rumah Sakit
                    </h1>

                    <p class="text-gray-500 mt-2 text-sm">
                        Pantau data dan aktivitas pelayanan rumah sakit secara keseluruhan.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">

                    <a href="/admin/monitoring"
                    class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700
                            text-white font-semibold px-5 py-3 rounded-xl shadow-sm
                            hover:shadow-md transition">

                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 9H7a2 2 0 01-2-2V5a2 2 0 012-2h10a2 2 0 012 2v9a2 2 0 01-2 2z"/>
                        </svg>

                        Lihat Monitoring
                    </a>

                    <a href="{{ route('admin.back-office') }}"
                    class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700
                            text-white font-semibold px-5 py-3 rounded-xl shadow-sm
                            hover:shadow-md transition">

                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 6h7v7H4zM13 6h7v7h-7zM4 15h7v5H4zM13 15h7v5h-7z"/>
                        </svg>

                        Back Office
                    </a>
                    
                    <a href="{{ route('admin.users.index') }}"
                    class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-900
                            text-white font-semibold px-5 py-3 rounded-xl shadow-sm
                            hover:shadow-md transition">

                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.824-1M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.855M7 20H2v-2a3 3 0 015.824-1M7 20v-2c0-.656.126-1.283.356-1.855m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>

                        Manajemen Petugas
                    </a>
                    
                </div>

            </div>

        </div> 



        {{-- ========================================================= --}}
        {{-- STATISTIK USER --}}
        {{-- ========================================================= --}}

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">


            {{-- DOKTER --}}

            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 card-hover">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-gray-500">
                            Total Dokter
                        </p>

                        <p class="text-3xl font-bold text-gray-800 mt-2">
                            {{ $totalDoctors }}
                        </p>

                    </div>

                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-2xl">
                        👨‍⚕️
                    </div>

                </div>

                <p class="text-xs text-gray-400 mt-4">
                    Seluruh dokter terdaftar
                </p>

            </div>


            {{-- PERAWAT --}}

            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 card-hover">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-gray-500">
                            Total Perawat
                        </p>

                        <p class="text-3xl font-bold text-gray-800 mt-2">
                            {{ $totalNurses }}
                        </p>

                    </div>

                    <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-2xl">
                        👩‍⚕️
                    </div>

                </div>

                <p class="text-xs text-gray-400 mt-4">
                    Seluruh perawat terdaftar
                </p>

            </div>


            {{-- ADMINISTRASI --}}

            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 card-hover">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-gray-500">
                            Administrasi
                        </p>

                        <p class="text-3xl font-bold text-gray-800 mt-2">
                            {{ $totalAdministrations }}
                        </p>

                    </div>

                    <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center text-2xl">
                        📝
                    </div>

                </div>

                <p class="text-xs text-gray-400 mt-4">
                    Petugas administrasi
                </p>

            </div>


            {{-- FARMASI --}}

            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 card-hover">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-gray-500">
                            Farmasi
                        </p>

                        <p class="text-3xl font-bold text-gray-800 mt-2">
                            {{ $totalPharmacy }}
                        </p>

                    </div>

                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl">
                        💊
                    </div>

                </div>

                <p class="text-xs text-gray-400 mt-4">
                    Petugas farmasi
                </p>

            </div>

        </div>



        {{-- ========================================================= --}}
        {{-- STATISTIK PASIEN --}}
        {{-- ========================================================= --}}

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 mb-8">


            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">

                <p class="text-xs text-gray-500">
                    Total Pasien
                </p>

                <p class="text-2xl font-bold text-gray-800 mt-2">
                    {{ $totalPatients }}
                </p>

            </div>


            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">

                <p class="text-xs text-gray-500">
                    Total Kunjungan
                </p>

                <p class="text-2xl font-bold text-gray-800 mt-2">
                    {{ $totalVisits }}
                </p>

            </div>


            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">

                <p class="text-xs text-gray-500">
                    Menunggu / Perawat
                </p>

                <p class="text-2xl font-bold text-blue-600 mt-2">
                    {{ $waitingNurse }}
                </p>

            </div>


            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">

                <p class="text-xs text-gray-500">
                    Menunggu Dokter
                </p>

                <p class="text-2xl font-bold text-purple-600 mt-2">
                    {{ $waitingDoctor }}
                </p>

            </div>


            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">

                <p class="text-xs text-gray-500">
                    Menunggu Farmasi
                </p>

                <p class="text-2xl font-bold text-cyan-600 mt-2">
                    {{ $waitingPharmacy }}
                </p>

            </div>


            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">

                <p class="text-xs text-gray-500">
                    Selesai
                </p>

                <p class="text-2xl font-bold text-green-600 mt-2">
                    {{ $completedVisits }}
                </p>

            </div>

        </div>



        {{-- ========================================================= --}}
        {{-- AKTIVITAS TERBARU --}}
        {{-- ========================================================= --}}

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-8">

            <div class="p-6 border-b border-gray-100">

                <h3 class="text-lg font-bold text-gray-800">
                    Aktivitas Kunjungan Terbaru
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Sepuluh kunjungan pasien terbaru di rumah sakit.
                </p>

            </div>


            <div class="table-scroll">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="text-left px-6 py-4 font-semibold text-gray-600">
                                Pasien
                            </th>

                            <th class="text-left px-6 py-4 font-semibold text-gray-600">
                                Dokter
                            </th>

                            <th class="text-left px-6 py-4 font-semibold text-gray-600">
                                Tanggal
                            </th>

                            <th class="text-left px-6 py-4 font-semibold text-gray-600">
                                Status
                            </th>

                            <th class="text-left px-6 py-4 font-semibold text-gray-600">
                                Diagnosa
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-100">

                        @forelse($recentVisits as $visit)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">

                                    <p class="font-semibold text-gray-800">
                                        {{ $visit->patient->name ?? '-' }}
                                    </p>

                                    <p class="text-xs text-gray-400">
                                        {{ $visit->patient->nik ?? '-' }}
                                    </p>

                                </td>


                                <td class="px-6 py-4">

                                    {{ $visit->doctor->name ?? '-' }}

                                </td>


                                <td class="px-6 py-4">

                                    {{ $visit->visit_date
                                        ? \Carbon\Carbon::parse($visit->visit_date)->format('d/m/Y')
                                        : '-'
                                    }}

                                </td>


                                <td class="px-6 py-4">

                                    @if($visit->status === 'menunggu')

                                        <span class="status status-menunggu">
                                            Menunggu Perawat
                                        </span>

                                    @elseif($visit->status === 'diperiksa perawat')

                                        <span class="status status-perawat">
                                            Diperiksa Perawat
                                        </span>

                                    @elseif($visit->status === 'menunggu dokter')

                                        <span class="status status-dokter">
                                            Menunggu Dokter
                                        </span>

                                    @elseif($visit->status === 'diperiksa dokter')

                                        <span class="status status-dokter">
                                            Diperiksa Dokter
                                        </span>

                                    @elseif($visit->status === 'menunggu farmasi')

                                        <span class="status status-farmasi">
                                            Menunggu Farmasi
                                        </span>

                                    @elseif($visit->status === 'obat diproses')

                                        <span class="status status-proses">
                                            Obat Diproses
                                        </span>

                                    @elseif($visit->status === 'selesai')

                                        <span class="status status-selesai">
                                            Selesai
                                        </span>

                                    @elseif($visit->status === 'batal')

                                        <span class="status status-batal">
                                            Batal
                                        </span>

                                    @else

                                        <span class="status status-menunggu">
                                            {{ $visit->status }}
                                        </span>

                                    @endif

                                </td>


                                <td class="px-6 py-4 text-gray-600">

                                    {{ $visit->examination->diagnosis ?? 'Belum ada' }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="px-6 py-10 text-center text-gray-400">

                                    Belum ada data kunjungan.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>



        {{-- ========================================================= --}}
        {{-- DATA DOKTER --}}
        {{-- ========================================================= --}}

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-8">

            <div class="p-6 border-b border-gray-100">

                <div class="flex justify-between items-center">

                    <div>

                        <h3 class="text-lg font-bold text-gray-800">
                            👨‍⚕️ Data Seluruh Dokter
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Semua dokter yang terdaftar pada sistem.
                        </p>

                    </div>

                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-sm font-semibold">
                        {{ $doctors->count() }} Dokter
                    </span>

                </div>

            </div>


            <div class="table-scroll">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="text-left px-6 py-4 text-gray-600">
                                No
                            </th>

                            <th class="text-left px-6 py-4 text-gray-600">
                                Nama
                            </th>

                            <th class="text-left px-6 py-4 text-gray-600">
                                Email
                            </th>

                            <th class="text-left px-6 py-4 text-gray-600">
                                Spesialisasi
                            </th>

                            <th class="text-left px-6 py-4 text-gray-600">
                                Role
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-100">

                        @forelse($doctors as $index => $doctor)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    {{ $index + 1 }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    {{ $doctor->name }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $doctor->email }}
                                </td>

                                <td class="px-6 py-4">

                                    @if($doctor->specialization)

                                        <span class="px-3 py-1 bg-teal-50 text-teal-700 rounded-full text-xs font-medium">
                                            {{ ucfirst(str_replace('-', ' ', $doctor->specialization)) }}
                                        </span>

                                    @else

                                        <span class="text-gray-400">
                                            Belum ditentukan
                                        </span>

                                    @endif

                                </td>

                                <td class="px-6 py-4">

                                    <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-semibold">
                                        Dokter
                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center px-6 py-8 text-gray-400">
                                    Belum ada dokter.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>



        {{-- ========================================================= --}}
        {{-- DATA PERAWAT --}}
        {{-- ========================================================= --}}

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-8">

            <div class="p-6 border-b border-gray-100">

                <h3 class="text-lg font-bold text-gray-800">
                    👩‍⚕️ Data Seluruh Perawat
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Semua perawat yang terdaftar pada sistem.
                </p>

            </div>


            <div class="table-scroll">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="text-left px-6 py-4">
                                No
                            </th>

                            <th class="text-left px-6 py-4">
                                Nama
                            </th>

                            <th class="text-left px-6 py-4">
                                Email
                            </th>

                            <th class="text-left px-6 py-4">
                                Role
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-100">

                        @forelse($nurses as $index => $nurse)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    {{ $index + 1 }}
                                </td>

                                <td class="px-6 py-4 font-semibold">
                                    {{ $nurse->name }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $nurse->email }}
                                </td>

                                <td class="px-6 py-4">

                                    <span class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-xs font-semibold">
                                        Perawat
                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center px-6 py-8 text-gray-400">
                                    Belum ada perawat.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>



        {{-- ========================================================= --}}
        {{-- DATA ADMINISTRASI --}}
        {{-- ========================================================= --}}

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-8">

            <div class="p-6 border-b border-gray-100">

                <h3 class="text-lg font-bold text-gray-800">
                    📝 Data Administrasi
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Seluruh petugas administrasi rumah sakit.
                </p>

            </div>


            <div class="table-scroll">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="text-left px-6 py-4">
                                No
                            </th>

                            <th class="text-left px-6 py-4">
                                Nama
                            </th>

                            <th class="text-left px-6 py-4">
                                Email
                            </th>

                            <th class="text-left px-6 py-4">
                                Role
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-100">

                        @forelse($administrations as $index => $administration)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    {{ $index + 1 }}
                                </td>

                                <td class="px-6 py-4 font-semibold">
                                    {{ $administration->name }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $administration->email }}
                                </td>

                                <td class="px-6 py-4">

                                    <span class="px-3 py-1 bg-purple-50 text-purple-600 rounded-full text-xs font-semibold">
                                        Administrasi
                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center px-6 py-8 text-gray-400">
                                    Belum ada petugas administrasi.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>



        {{-- ========================================================= --}}
        {{-- DATA FARMASI --}}
        {{-- ========================================================= --}}

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-8">

            <div class="p-6 border-b border-gray-100">

                <h3 class="text-lg font-bold text-gray-800">
                    💊 Data Farmasi
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Seluruh petugas farmasi rumah sakit.
                </p>

            </div>


            <div class="table-scroll">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="text-left px-6 py-4">
                                No
                            </th>

                            <th class="text-left px-6 py-4">
                                Nama
                            </th>

                            <th class="text-left px-6 py-4">
                                Email
                            </th>

                            <th class="text-left px-6 py-4">
                                Role
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-100">

                        @forelse($pharmacies as $index => $pharmacy)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    {{ $index + 1 }}
                                </td>

                                <td class="px-6 py-4 font-semibold">
                                    {{ $pharmacy->name }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $pharmacy->email }}
                                </td>

                                <td class="px-6 py-4">

                                    <span class="px-3 py-1 bg-cyan-50 text-cyan-600 rounded-full text-xs font-semibold">
                                        Farmasi
                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center px-6 py-8 text-gray-400">
                                    Belum ada petugas farmasi.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>



        {{-- ========================================================= --}}
        {{-- DATA PASIEN --}}
        {{-- ========================================================= --}}

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-8">

            <div class="p-6 border-b border-gray-100">

                <div class="flex justify-between items-center">

                    <div>

                        <h3 class="text-lg font-bold text-gray-800">
                            🧑 Data Seluruh Pasien
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Semua pasien yang terdaftar pada SIMRS.
                        </p>

                    </div>

                    <span class="px-3 py-1 rounded-full bg-teal-50 text-teal-600 text-sm font-semibold">
                        {{ $patients->count() }} Pasien
                    </span>

                </div>

            </div>


            <div class="table-scroll">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="text-left px-6 py-4">
                                No
                            </th>

                            <th class="text-left px-6 py-4">
                                NIK
                            </th>

                            <th class="text-left px-6 py-4">
                                Nama Pasien
                            </th>

                            <th class="text-left px-6 py-4">
                                Jenis Kelamin
                            </th>

                            <th class="text-left px-6 py-4">
                                Dokter
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-100">

                        @forelse($patients as $index => $patient)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    {{ $index + 1 }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $patient->nik ?? '-' }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    {{ $patient->name }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $patient->gender ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $patient->doctor->name ?? 'Belum ditentukan' }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center px-6 py-8 text-gray-400">
                                    Belum ada pasien.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>



        {{-- ========================================================= --}}
        {{-- MONITORING SELURUH KUNJUNGAN --}}
        {{-- ========================================================= --}}

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-10">

            <div class="p-6 border-b border-gray-100">

                <h3 class="text-lg font-bold text-gray-800">
                    🏥 Monitoring Seluruh Kunjungan
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Admin dapat memantau perjalanan setiap pasien dari administrasi sampai farmasi.
                </p>

            </div>


            <div class="table-scroll">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="text-left px-6 py-4">
                                Pasien
                            </th>

                            <th class="text-left px-6 py-4">
                                Dokter
                            </th>

                            <th class="text-left px-6 py-4">
                                Tanggal
                            </th>

                            <th class="text-left px-6 py-4">
                                Status
                            </th>

                            <th class="text-left px-6 py-4">
                                Pemeriksaan Perawat
                            </th>

                            <th class="text-left px-6 py-4">
                                Diagnosa Dokter
                            </th>

                            <th class="text-left px-6 py-4">
                                Resep
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-100">

                        @forelse($visits as $visit)

                            <tr class="hover:bg-gray-50 align-top">


                                {{-- PASIEN --}}

                                <td class="px-6 py-4">

                                    <p class="font-semibold text-gray-800">
                                        {{ $visit->patient->name ?? '-' }}
                                    </p>

                                    <p class="text-xs text-gray-400 mt-1">
                                        NIK:
                                        {{ $visit->patient->nik ?? '-' }}
                                    </p>

                                </td>


                                {{-- DOKTER --}}

                                <td class="px-6 py-4">

                                    <p class="font-medium text-gray-700">
                                        {{ $visit->doctor->name ?? '-' }}
                                    </p>

                                    @if($visit->doctor && $visit->doctor->specialization)

                                        <p class="text-xs text-gray-400 mt-1">

                                            {{ ucfirst(str_replace(
                                                '-',
                                                ' ',
                                                $visit->doctor->specialization
                                            )) }}

                                        </p>

                                    @endif

                                </td>


                                {{-- TANGGAL --}}

                                <td class="px-6 py-4 whitespace-nowrap">

                                    {{ $visit->visit_date
                                        ? \Carbon\Carbon::parse($visit->visit_date)->format('d/m/Y')
                                        : '-'
                                    }}

                                </td>


                                {{-- STATUS --}}

                                <td class="px-6 py-4">

                                    @if($visit->status === 'menunggu')

                                        <span class="status status-menunggu">
                                            Menunggu Perawat
                                        </span>

                                    @elseif($visit->status === 'diperiksa perawat')

                                        <span class="status status-perawat">
                                            Diperiksa Perawat
                                        </span>

                                    @elseif($visit->status === 'menunggu dokter')

                                        <span class="status status-dokter">
                                            Menunggu Dokter
                                        </span>

                                    @elseif($visit->status === 'diperiksa dokter')

                                        <span class="status status-dokter">
                                            Diperiksa Dokter
                                        </span>

                                    @elseif($visit->status === 'menunggu farmasi')

                                        <span class="status status-farmasi">
                                            Menunggu Farmasi
                                        </span>

                                    @elseif($visit->status === 'obat diproses')

                                        <span class="status status-proses">
                                            Obat Diproses
                                        </span>

                                    @elseif($visit->status === 'selesai')

                                        <span class="status status-selesai">
                                            Selesai
                                        </span>

                                    @elseif($visit->status === 'batal')

                                        <span class="status status-batal">
                                            Batal
                                        </span>

                                    @else

                                        <span class="status status-menunggu">
                                            {{ $visit->status }}
                                        </span>

                                    @endif

                                </td>


                                {{-- PEMERIKSAAN PERAWAT --}}

                                <td class="px-6 py-4">

                                    @if($visit->nursingAssessment)

                                        <p class="text-xs text-gray-600">
                                            TD:
                                            {{ $visit->nursingAssessment->blood_pressure ?? '-' }}
                                        </p>

                                        <p class="text-xs text-gray-600 mt-1">
                                            BB:
                                            {{ $visit->nursingAssessment->weight ?? '-' }}
                                            kg
                                        </p>

                                        <p class="text-xs text-gray-600 mt-1">
                                            Suhu:
                                            {{ $visit->nursingAssessment->temperature ?? '-' }}
                                            °C
                                        </p>

                                    @else

                                        <span class="text-gray-400 text-xs">
                                            Belum diperiksa
                                        </span>

                                    @endif

                                </td>


                                {{-- DIAGNOSA DOKTER --}}

                                <td class="px-6 py-4">

                                    @if($visit->examination)

                                        <p class="text-gray-700 text-xs leading-relaxed">

                                            {{ $visit->examination->diagnosis ?? 'Belum ada diagnosis' }}

                                        </p>

                                    @else

                                        <span class="text-gray-400 text-xs">
                                            Belum diperiksa dokter
                                        </span>

                                    @endif

                                </td>


                                {{-- RESEP --}}

                                <td class="px-6 py-4">

                                    @if($visit->examination && $visit->examination->prescription)

                                        <p class="text-gray-700 text-xs leading-relaxed max-w-xs">

                                            {{ $visit->examination->prescription }}

                                        </p>

                                    @else

                                        <span class="text-gray-400 text-xs">
                                            Belum ada resep
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="7"
                                    class="px-6 py-10 text-center text-gray-400"
                                >
                                    Belum ada data kunjungan.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>



        {{-- FOOTER --}}

        <div class="text-center text-sm text-gray-400 pb-8">

            SIMRS Dashboard Admin

            <span class="mx-2">
                •
            </span>

            Monitoring Sistem Informasi Rumah Sakit

        </div>


    </main>

</body>

</html>