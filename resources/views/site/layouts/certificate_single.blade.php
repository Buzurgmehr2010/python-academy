<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Официальный сертификат Python Academy">
    <title>{{ __('Сертификат') }} #{{ $code }} — Python Academy</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&family=Great+Vibes&display=swap" rel="stylesheet">
    
    <style>
        /* === RESET & BASE === */
        * { box-sizing: border-box; margin: 0; padding: 0; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        
        :root {
            --cert-bg: #fffef9;
            --cert-border: #c9a961;
            --cert-border-dark: #8b7542;
            --cert-text: #1a1a1a;
            --cert-text-muted: #5a5a5a;
            --cert-gold: #c9a961;
            --cert-gold-solid: #c9a961;
            --cert-shadow: 0 25px 80px rgba(0,0,0,0.15);
            --cert-radius: 4px;
        }
        
        body {
            font-family: 'Manrope', 'Segoe UI', sans-serif;
            background: #f5f7fa;
            color: var(--cert-text);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 2rem;
            line-height: 1.5;
        }
        
        /* === CERTIFICATE CONTAINER (A4 Landscape) === */
        .certificate {
            position: relative;
            width: 297mm;
            height: 210mm;
            max-width: 95vw;
            max-height: 90vh;
            background: var(--cert-bg);
            border: 3px solid var(--cert-border);
            border-radius: var(--cert-radius);
            box-shadow: var(--cert-shadow);
            padding: 25mm 35mm;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            page-break-inside: avoid;
        }
        
        /* === ORNATE BORDER === */
        .certificate::before {
            content: "";
            position: absolute;
            inset: 15mm;
            border: 2px solid var(--cert-border);
            border-radius: calc(var(--cert-radius) - 2px);
            pointer-events: none;
        }
        
        .certificate::after {
            content: "";
            position: absolute;
            inset: 20mm;
            border: 1px solid var(--cert-border-dark);
            border-radius: calc(var(--cert-radius) - 4px);
            opacity: 0.4;
            pointer-events: none;
        }
        
        /* Corner ornaments */
        .certificate .corner {
            position: absolute;
            width: 15mm;
            height: 15mm;
            border: 3px solid var(--cert-border);
            pointer-events: none;
        }
        .certificate .corner.tl { top: 15mm; left: 15mm; border-right: none; border-bottom: none; border-radius: 6px 0 0 0; }
        .certificate .corner.tr { top: 15mm; right: 15mm; border-left: none; border-bottom: none; border-radius: 0 6px 0 0; }
        .certificate .corner.bl { bottom: 15mm; left: 15mm; border-right: none; border-top: none; border-radius: 0 0 0 6px; }
        .certificate .corner.br { bottom: 15mm; right: 15mm; border-left: none; border-top: none; border-radius: 0 0 6px 0; }
        
        /* === WATERMARK === */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-family: 'Cormorant Garamond', serif;
            font-size: 180pt;
            font-weight: 700;
            color: rgba(201, 169, 97, 0.04);
            letter-spacing: 0.1em;
            pointer-events: none;
            white-space: nowrap;
            z-index: 0;
        }
        
        /* === HEADER === */
        .cert-header {
            text-align: center;
            margin-bottom: 12mm;
            position: relative;
            z-index: 1;
        }
        
        .cert-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6mm;
            margin-bottom: 4mm;
        }
        
        .cert-logo-icon {
            width: 12mm;
            height: 12mm;
            background: var(--cert-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10pt;
            color: #1a1a1a;
            font-weight: 700;
        }
        
        .cert-logo-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 13pt;
            font-weight: 700;
            color: var(--cert-text);
            letter-spacing: 0.05em;
        }
        
        .cert-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24pt;
            font-weight: 700;
            color: var(--cert-text);
            margin: 8mm 0 4mm;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            position: relative;
            display: inline-block;
        }
        
        .cert-title::after {
            content: "";
            position: absolute;
            bottom: -6mm;
            left: 50%;
            transform: translateX(-50%);
            width: 30mm;
            height: 1.5pt;
            background: var(--cert-gold);
        }
        
        .cert-subtitle {
            font-size: 9pt;
            color: var(--cert-text-muted);
            margin-top: 10mm;
            font-weight: 500;
        }
        
        /* === RECIPIENT === */
        .cert-recipient {
            text-align: center;
            margin: 15mm 0 18mm;
            position: relative;
            z-index: 1;
        }
        
        .cert-recipient-label {
            font-size: 8pt;
            color: var(--cert-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.15em;
            margin-bottom: 6mm;
        }
        
        .cert-recipient-name {
            font-family: 'Great Vibes', cursive;
            font-size: 32pt;
            color: var(--cert-gold-solid);
            font-weight: 400;
            line-height: 1.1;
            margin: 0;
        }
        
        /* === BODY TEXT === */
        .cert-body {
            text-align: center;
            font-size: 9.5pt;
            color: var(--cert-text);
            line-height: 1.8;
            margin: 12mm 0 16mm;
            padding: 0 15mm;
            position: relative;
            z-index: 1;
        }
        
        .cert-body strong {
            color: var(--cert-border-dark);
            font-weight: 700;
            text-decoration: underline;
            text-decoration-color: var(--cert-border-dark);
            text-decoration-thickness: 1pt;
            text-underline-offset: 3pt;
        }
        
        /* === STATS === */
        .cert-stats {
            display: flex;
            justify-content: center;
            gap: 25mm;
            margin: 15mm 0;
            position: relative;
            z-index: 1;
        }
        
        .cert-stat {
            text-align: center;
            padding: 8mm 12mm;
            background: rgba(201, 169, 97, 0.06);
            border: 1pt solid rgba(201, 169, 97, 0.3);
            border-radius: 8pt;
            min-width: 35mm;
        }
        
        .cert-stat-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 17pt;
            font-weight: 700;
            color: var(--cert-text);
            margin-bottom: 2mm;
        }
        
        .cert-stat-label {
            font-size: 6.5pt;
            color: var(--cert-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        
        /* === FOOTER === */
        .cert-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: auto;
            padding-top: 12mm;
            border-top: 0.5pt solid rgba(201, 169, 97, 0.3);
            position: relative;
            z-index: 1;
        }
        
        /* Signature block */
        .cert-signature {
            text-align: center;
            flex: 1;
        }
        
        .cert-signature-line {
            width: 45mm;
            height: 0.5pt;
            background: var(--cert-border);
            margin: 0 auto 6mm;
            position: relative;
        }
        
        .cert-signature-line::after {
            content: "";
            position: absolute;
            bottom: -1.5pt;
            left: 50%;
            transform: translateX(-50%);
            width: 15mm;
            height: 1.5pt;
            background: var(--cert-gold);
        }
        
        .cert-signature-name {
            font-family: 'Great Vibes', cursive;
            font-size: 14pt;
            color: var(--cert-gold-solid);
            margin-bottom: 2mm;
        }
        
        .cert-signature-title {
            font-size: 7pt;
            color: var(--cert-text-muted);
            font-weight: 500;
        }
        
        /* Seal / Badge */
        .cert-seal {
            position: relative;
            width: 28mm;
            height: 28mm;
            margin: 0 18mm;
        }
        
        .cert-seal-outer {
            position: absolute;
            inset: 0;
            border: 2.5pt solid var(--cert-border);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .cert-seal-inner {
            width: 23mm;
            height: 23mm;
            border: 1.5pt solid var(--cert-border-dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(201, 169, 97, 0.08);
        }
        
        .cert-seal-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 5.5pt;
            font-weight: 600;
            text-align: center;
            color: var(--cert-text);
            line-height: 1.3;
        }
        
        .cert-seal-icon {
            position: absolute;
            font-size: 16pt;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        
        /* Verification block */
        .cert-verify {
            text-align: right;
            flex: 1;
        }
        
        .cert-verify-label {
            font-size: 6pt;
            color: var(--cert-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 4mm;
        }
        
        .cert-verify-code {
            font-family: 'SF Mono', 'Fira Code', monospace;
            font-size: 7.5pt;
            font-weight: 600;
            color: var(--cert-text);
            background: rgba(201, 169, 97, 0.08);
            padding: 4mm 6mm;
            border-radius: 5pt;
            display: inline-block;
            margin-bottom: 6mm;
            letter-spacing: 0.05em;
            border: 0.5pt solid rgba(201, 169, 97, 0.3);
        }
        
        .cert-verify-qr {
            width: 18mm;
            height: 18mm;
            background: #fff;
            border: 1.5pt solid var(--cert-border);
            border-radius: 6pt;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            font-size: 14pt;
        }
        
        .cert-verify-note {
            font-size: 5.5pt;
            color: var(--cert-text-muted);
            margin-top: 4mm;
            line-height: 1.4;
        }
        
        .cert-verify-note strong {
            color: var(--cert-border-dark);
            font-weight: 700;
        }
        
        /* === DATE === */
        .cert-date {
            text-align: center;
            font-size: 8pt;
            color: var(--cert-text-muted);
            margin-top: 8mm;
            position: relative;
            z-index: 1;
        }
        
        .cert-date strong {
            color: var(--cert-text);
            font-weight: 600;
        }
        
        /* === PRINT BUTTON === */
        .print-btn {
            position: fixed;
            bottom: 15mm;
            right: 15mm;
            padding: 7mm 12mm;
            background: var(--cert-border);
            color: #fff;
            border: none;
            border-radius: 8pt;
            font-weight: 700;
            font-size: 7.5pt;
            cursor: pointer;
            box-shadow: 0 6mm 18mm rgba(201, 169, 97, 0.35);
            transition: all 0.2s ease;
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 4mm;
        }
        
        .print-btn:hover {
            transform: translateY(-1.5mm);
            box-shadow: 0 9mm 24mm rgba(201, 169, 97, 0.5);
            background: var(--cert-border-dark);
        }
        
        /* === PRINT STYLES — OPTIMIZED FOR PDF === */
        @media print {
            @page {
                size: A4 landscape;
                margin: 0;
            }
            
            html, body {
                width: 297mm;
                height: 210mm;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                color: #000 !important;
                display: block !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* Принудительно светлая тема для печати */
            :root {
                --cert-bg: #fffef9 !important;
                --cert-border: #c9a961 !important;
                --cert-border-dark: #8b7542 !important;
                --cert-text: #1a1a1a !important;
                --cert-text-muted: #5a5a5a !important;
                --cert-gold: #c9a961 !important;
                --cert-gold-solid: #c9a961 !important;
            }
            
            body {
                background: #fff !important;
                padding: 0 !important;
                display: block !important;
            }
            
            .print-btn,
            .theme-toggle,
            .cert-toast {
                display: none !important;
            }
            
            .certificate {
                width: 297mm !important;
                height: 210mm !important;
                max-width: none !important;
                max-height: none !important;
                margin: 0 !important;
                padding: 25mm 35mm !important;
                box-shadow: none !important;
                border: 2pt solid var(--cert-border) !important;
                page-break-inside: avoid !important;
                transform: none !important;
                opacity: 1 !important;
            }
            
            .certificate::before {
                inset: 15mm !important;
                border: 1.5pt solid var(--cert-border) !important;
            }
            
            .certificate::after {
                inset: 20mm !important;
                border: 0.5pt solid var(--cert-border-dark) !important;
                opacity: 0.3 !important;
            }
            
            .corner {
                width: 15mm !important;
                height: 15mm !important;
                border-width: 2pt !important;
            }
            
            .watermark {
                opacity: 0.02 !important;
                color: #c9a961 !important;
            }
            
            /* Имя получателя — сплошной цвет для печати */
            .cert-recipient-name {
                color: var(--cert-gold-solid) !important;
                -webkit-text-fill-color: var(--cert-gold-solid) !important;
                background: none !important;
                text-shadow: none !important;
            }
            
            /* Убираем градиенты для надёжной печати */
            .cert-title::after,
            .cert-signature-line::after,
            .cert-seal-icon {
                background: var(--cert-gold-solid) !important;
                color: var(--cert-gold-solid) !important;
            }
            
            .cert-logo-icon {
                background: var(--cert-gold-solid) !important;
            }
            
            /* Статистика — упрощённые стили */
            .cert-stat {
                background: rgba(201, 169, 97, 0.04) !important;
                border: 0.5pt solid rgba(201, 169, 97, 0.2) !important;
            }
            
            .cert-verify-code {
                background: rgba(201, 169, 97, 0.06) !important;
                border: 0.5pt solid rgba(201, 169, 97, 0.2) !important;
            }
            
            .cert-verify-qr {
                background: #fff !important;
                border: 1pt solid var(--cert-border) !important;
            }
            
            /* Гарантируем, что всё на одной странице */
            .cert-header,
            .cert-recipient,
            .cert-body,
            .cert-stats,
            .cert-footer,
            .cert-date {
                page-break-inside: avoid !important;
            }
        }
        
        /* === RESPONSIVE (только для экрана) === */
        @media (max-width: 1200px) and not print {
            .certificate {
                width: 95vw;
                height: auto;
                min-height: 70vh;
                padding: 15mm 20mm;
            }
            .cert-title { font-size: 18pt; }
            .cert-recipient-name { font-size: 24pt; }
            .cert-stats { gap: 12mm; flex-wrap: wrap; }
            .cert-stat { min-width: 30mm; padding: 6mm 9mm; }
            .cert-stat-value { font-size: 14pt; }
            .cert-footer { flex-direction: column; gap: 12mm; align-items: center; }
            .cert-signature, .cert-verify { text-align: center; }
            .cert-seal { margin: 8mm 0; }
        }
        
        @media (max-width: 600px) and not print {
            body { padding: 8mm; }
            .certificate { padding: 12mm 15mm; }
            .cert-title { font-size: 14pt; }
            .cert-recipient-name { font-size: 18pt; }
            .cert-body { font-size: 8.5pt; padding: 0; }
            .cert-stats { gap: 8mm; }
            .cert-stat { min-width: 25mm; }
            .cert-stat-value { font-size: 12pt; }
            .corner { width: 10mm; height: 10mm; }
            .watermark { font-size: 90pt; }
        }
    </style>
</head>
<body>
    <!-- Основной контейнер сертификата -->
    <div class="certificate">
        <!-- Декоративные углы -->
        <div class="corner tl"></div>
        <div class="corner tr"></div>
        <div class="corner bl"></div>
        <div class="corner br"></div>
        
        <!-- Водяной знак -->
        <div class="watermark">PYTHON</div>
        
        <!-- Заголовок -->
        <header class="cert-header">
            <div class="cert-logo">
                <div class="cert-logo-icon">🐍</div>
                <div class="cert-logo-text">Python Academy</div>
            </div>
            <h1 class="cert-title">{{ __('Сертификат') }}</h1>
            <p class="cert-subtitle">{{ __('об успешном завершении интерактивного курса') }}</p>
        </header>
        
        <!-- Получатель -->
        <section class="cert-recipient">
            <div class="cert-recipient-label">{{ __('Сертификат подтверждает, что') }}</div>
            <h2 class="cert-recipient-name">{{ $userName }}</h2>
        </section>
        
        <!-- Текст -->
        <div class="cert-body">
            {{ __('успешно выполнил(а) все') }} <strong>55 {{ __('практических заданий') }}</strong> {{ __('тренажёра по Python, продемонстрировав навыки работы с алгоритмами, структурами данных и основами профессиональной разработки.') }}
        </div>
        
        <!-- Статистика -->
        <div class="cert-stats">
            <div class="cert-stat">
                <div class="cert-stat-value">55/55</div>
                <div class="cert-stat-label">{{ __('Заданий') }}</div>
            </div>
            <div class="cert-stat">
                <div class="cert-stat-value">{{ $totalPoints }}</div>
                <div class="cert-stat-label">{{ __('Баллов') }}</div>
            </div>
            <div class="cert-stat">
                <div class="cert-stat-value">{{ \Carbon\Carbon::parse($completedAt)->locale(app()->getLocale())->isoFormat('MMM YYYY') }}</div>
                <div class="cert-stat-label">{{ __('Завершено') }}</div>
            </div>
        </div>
        
        <!-- Футер: подписи, печать, проверка -->
        <footer class="cert-footer">
            <!-- Подпись -->
            <div class="cert-signature">
                <div class="cert-signature-line"></div>
                <div class="cert-signature-name">Александр Петров</div>
                <div class="cert-signature-title">{{ __('Руководитель программы') }}</div>
            </div>
            
            <!-- Печать -->
            <div class="cert-seal">
                <div class="cert-seal-outer">
                    <div class="cert-seal-inner">
                        <div class="cert-seal-text">
                            {{ __('ОФИЦИАЛЬНЫЙ') }}<br>
                            <span style="font-size: 11pt; display: block; margin: 3mm 0; font-weight: 700;">✓</span>
                            {{ __('СЕРТИФИКАТ') }}
                        </div>
                    </div>
                </div>
                <div class="cert-seal-icon">🏆</div>
            </div>
            
            <!-- Проверка -->
            <div class="cert-verify">
                <div class="cert-verify-label">{{ __('Код проверки') }}</div>
                <div class="cert-verify-code">{{ $code }}</div>
                <div class="cert-verify-qr" title="{{ __('Отсканируйте для проверки') }}">🔲</div>
                <div class="cert-verify-note">
                    {{ __('Проверьте подлинность:') }}<br>
                    <strong>python-academy.ru/verify</strong>
                </div>
            </div>
        </footer>
        
        <!-- Дата выдачи -->
        <div class="cert-date">
            {{ __('Выдан') }} <strong>{{ $issuedAt }}</strong> • {{ __('Python Academy') }} • © {{ date('Y') }}
        </div>
    </div>
    
    <!-- Кнопка печати -->
    <button class="print-btn" onclick="window.print()">
        <span><h2> {{ __('Сохранить в PDF') }}</h2></span>
    </button>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Плавное появление для экрана
            const cert = document.querySelector('.certificate');
            if (cert && !window.matchMedia('print').matches) {
                cert.style.opacity = '0';
                cert.style.transform = 'scale(0.98)';
                cert.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                setTimeout(() => {
                    cert.style.opacity = '1';
                    cert.style.transform = 'scale(1)';
                }, 100);
            }
            
            // Горячая клавиша: Ctrl/Cmd + P
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                    e.preventDefault();
                    window.print();
                }
            });
        });
    </script>
</body>
</html>