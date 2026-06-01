{{-- landing_page/index.blade.php --}}
{{-- Route: Route::get('/', [TokoController::class, 'index'])->name('toko.index'); --}}
{{-- Controller wajib kirim: $products (koleksi), $kategoris (koleksi), $stats (array) --}}

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Karomah — Belanja Mudah, Pesan Antar ke Pintu</title>
    <meta name="description"
        content="Toko Karomah menghadirkan produk pilihan langsung ke tanganmu. Pesan online, pilih pickup atau pesan antar.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">

    {{-- CSRF untuk form --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --cream: #FAF6F0;
            --warm-white: #FFFDF9;
            --ink: #1A1208;
            --ink-muted: #5C4F3A;
            --ink-light: #9C8E7A;
            --accent: #D4541A;
            --accent-light: #F5A87C;
            --accent-bg: #FEF0E8;
            --gold: #C8962A;
            --gold-bg: #FDF5E0;
            --green: #2A7A4A;
            --green-bg: #E6F5EE;
            --border: #EAE0D0;
            --border-strong: #D4C8B4;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ─── NAV ─── */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 2rem;
            background: rgba(250, 246, 240, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            transition: box-shadow 0.3s;
        }

        nav.scrolled {
            box-shadow: 0 4px 24px rgba(26, 18, 8, 0.08);
        }

        .nav-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 900;
            color: var(--ink);
            letter-spacing: -0.02em;
            text-decoration: none;
        }

        .nav-logo span {
            color: var(--accent);
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--ink-muted);
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .nav-right {
            display: flex;
            gap: 0.7rem;
            align-items: center;
        }

        .btn-outline {
            background: transparent;
            color: var(--ink);
            border: 1.5px solid var(--border-strong);
            padding: 0.55rem 1.2rem;
            border-radius: 100px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.88rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-outline:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .btn-dark {
            background: var(--ink);
            color: var(--cream);
            border: none;
            padding: 0.6rem 1.4rem;
            border-radius: 100px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-dark:hover {
            background: var(--accent);
            transform: translateY(-1px);
        }

        /* Keranjang badge di nav --jika sudah login */
        .nav-cart {
            position: relative;
            text-decoration: none;
            color: var(--ink);
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.88rem;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 100px;
            border: 1.5px solid var(--border);
            transition: border-color 0.2s;
        }

        .nav-cart:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .nav-cart-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: var(--accent);
            color: white;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            font-size: 0.65rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ─── HERO ─── */
        .hero {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            padding: 7rem 2rem 4rem;
            max-width: 1200px;
            margin: 0 auto;
            gap: 4rem;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--accent-bg);
            color: var(--accent);
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.35rem 1rem;
            border-radius: 100px;
            border: 1px solid #F5C4A8;
            margin-bottom: 1.5rem;
        }

        .hero-badge::before {
            content: '●';
            font-size: 0.5rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: 0.3
            }
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.8rem, 5vw, 4.2rem);
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -0.03em;
            margin-bottom: 1.5rem;
        }

        .hero h1 em {
            font-style: italic;
            color: var(--accent);
        }

        .hero-desc {
            font-size: 1.05rem;
            color: var(--ink-muted);
            max-width: 440px;
            margin-bottom: 2.5rem;
            font-weight: 400;
            line-height: 1.7;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
            border: none;
            padding: 0.9rem 2rem;
            border-radius: 100px;
            font-family: 'DM Sans', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(212, 84, 26, 0.3);
        }

        .btn-secondary {
            background: transparent;
            color: var(--ink);
            border: 1.5px solid var(--border-strong);
            padding: 0.85rem 1.8rem;
            border-radius: 100px;
            font-family: 'DM Sans', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: border-color 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary:hover {
            border-color: var(--ink);
        }

        .hero-stats {
            display: flex;
            gap: 2rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border);
        }

        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 900;
            color: var(--ink);
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--ink-light);
            font-weight: 500;
            margin-top: 0.1rem;
        }

        /* ─── HERO VISUAL (produk showcase) ─── */
        .hero-visual {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .delivery-badge {
            position: absolute;
            top: -12px;
            right: 12px;
            background: var(--gold-bg);
            border: 1px solid #E8D49A;
            border-radius: 12px;
            padding: 0.6rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.82rem;
            font-weight: 600;
            color: #7A5A10;
            box-shadow: 0 4px 16px rgba(200, 150, 42, 0.15);
        }

        .product-card-big {
            background: var(--warm-white);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 1.2rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.2rem;
            transition: transform 0.2s;
        }

        .product-card-big:hover {
            transform: translateX(4px);
        }

        .product-icon {
            width: 56px;
            height: 56px;
            background: var(--accent-bg);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            flex-shrink: 0;
        }

        .product-info {
            flex: 1;
            min-width: 0;
        }

        .product-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--ink);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .product-price {
            color: var(--accent);
            font-weight: 700;
            font-size: 0.95rem;
            margin-top: 0.1rem;
        }

        .product-tag {
            font-size: 0.68rem;
            font-weight: 600;
            background: var(--green-bg);
            color: var(--green);
            padding: 0.15rem 0.6rem;
            border-radius: 100px;
            margin-top: 0.25rem;
            display: inline-block;
        }

        .product-tag.low {
            background: var(--gold-bg);
            color: #7A5A10;
        }

        /* Tombol pesan di hero card: cek login dari Blade */
        .add-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--accent);
            color: white;
            border: none;
            font-size: 1.3rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform 0.15s;
        }

        .add-btn:hover {
            transform: scale(1.1);
        }

        .add-btn-ghost {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--accent-bg);
            color: var(--accent);
            border: 1.5px solid #F5C4A8;
            font-size: 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.15s;
        }

        .add-btn-ghost:hover {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
        }

        /* ─── SECTIONS ─── */
        .section {
            padding: 5rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-full {
            padding: 5rem 2rem;
            background: var(--warm-white);
        }

        .section-full>.inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-tag {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 0.75rem;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 3vw, 2.6rem);
            font-weight: 900;
            letter-spacing: -0.02em;
            line-height: 1.15;
            margin-bottom: 1rem;
        }

        .section-subtitle {
            color: var(--ink-muted);
            font-size: 1rem;
            max-width: 520px;
        }

        /* ─── PRODUK GRID ─── */
        .filter-bar {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.4rem 1rem;
            border-radius: 100px;
            border: 1.5px solid var(--border);
            background: transparent;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            color: var(--ink-muted);
            transition: all 0.2s;
            text-decoration: none;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: var(--ink);
            color: var(--cream);
            border-color: var(--ink);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 1.2rem;
            margin-top: 2.5rem;
        }

        .pcard {
            background: var(--warm-white);
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .pcard:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(26, 18, 8, 0.08);
        }

        .pcard-img {
            height: 150px;
            background: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            border-bottom: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .pcard-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            inset: 0;
        }

        .pcard-body {
            padding: 1rem 1.2rem 1.2rem;
        }

        .pcard-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.3rem;
        }

        .pcard-cat {
            font-size: 0.7rem;
            color: var(--ink-light);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .badge-stok {
            font-size: 0.68rem;
            padding: 0.12rem 0.5rem;
            border-radius: 6px;
        }

        .stok-ok {
            background: var(--green-bg);
            color: var(--green);
        }

        .stok-low {
            background: var(--gold-bg);
            color: #7A5A10;
        }

        .stok-empty {
            background: #FEE2E2;
            color: #991B1B;
        }

        .pcard-name {
            font-weight: 600;
            font-size: 0.92rem;
            margin-bottom: 0.8rem;
            color: var(--ink);
            line-height: 1.3;
        }

        .pcard-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .pcard-price {
            font-weight: 700;
            color: var(--ink);
            font-size: 0.97rem;
        }

        /* Tombol tambah di grid: tergantung status login */
        .pcard-add {
            background: var(--ink);
            color: var(--cream);
            border: none;
            padding: 0.4rem 0.9rem;
            border-radius: 100px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            transition: background 0.15s;
            text-decoration: none;
            display: inline-block;
        }

        .pcard-add:hover {
            background: var(--accent);
        }

        .pcard-add:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        /* ─── CARA PESAN ─── */
        .steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-top: 3rem;
            position: relative;
        }

        .steps::before {
            content: '';
            position: absolute;
            top: 31px;
            left: 12%;
            right: 12%;
            height: 1px;
            background: var(--border);
            z-index: 0;
        }

        .step {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .step-num {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--warm-white);
            border: 2px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 1rem;
            transition: border-color 0.2s, transform 0.2s;
        }

        .step:hover .step-num {
            border-color: var(--accent);
            transform: scale(1.08);
        }

        .step-title {
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 0.4rem;
        }

        .step-desc {
            font-size: 0.83rem;
            color: var(--ink-muted);
            line-height: 1.5;
        }

        /* ─── DELIVERY SECTION ─── */
        .delivery-section {
            background: var(--ink);
            padding: 5rem 2rem;
        }

        .delivery-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5rem;
            align-items: center;
        }

        .delivery-inner .section-title {
            color: #FFF;
        }

        .delivery-inner .section-subtitle {
            color: rgba(255, 255, 255, 0.6);
        }

        .delivery-feature {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .df-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .df-title {
            font-weight: 600;
            color: #fff;
            font-size: 0.95rem;
        }

        .df-desc {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.55);
            margin-top: 0.2rem;
        }

        /* CTA Box pengiriman */
        .delivery-cta-box {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 24px;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .delivery-cta-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 900;
            color: #fff;
            line-height: 1.2;
        }

        .delivery-cta-desc {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.6;
        }

        .delivery-cta-btn {
            background: var(--accent);
            color: white;
            border: none;
            padding: 1rem 1.8rem;
            border-radius: 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.2s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .delivery-cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(212, 84, 26, 0.35);
        }

        .delivery-note {
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.35);
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        /* ─── TESTIMONIAL ─── */
        .testimonials {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.2rem;
            margin-top: 3rem;
        }

        .tcard {
            background: var(--warm-white);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 1.5rem;
        }

        .tcard-stars {
            color: var(--gold);
            font-size: 0.9rem;
            margin-bottom: 0.8rem;
        }

        .tcard-text {
            font-size: 0.88rem;
            color: var(--ink-muted);
            line-height: 1.6;
            margin-bottom: 1rem;
            font-style: italic;
        }

        .tcard-author {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .tcard-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--accent-bg);
            border: 2px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .tcard-name {
            font-weight: 600;
            font-size: 0.88rem;
        }

        .tcard-loc {
            font-size: 0.75rem;
            color: var(--ink-light);
        }

        /* ─── FLASH MESSAGE ─── */
        .flash {
            position: fixed;
            top: 5rem;
            right: 1.5rem;
            z-index: 200;
            padding: 0.8rem 1.4rem;
            border-radius: 12px;
            font-size: 0.88rem;
            font-weight: 500;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            animation: slideIn 0.3s ease, fadeOut 0.3s ease 3s forwards;
            pointer-events: none;
        }

        .flash-success {
            background: var(--green-bg);
            color: var(--green);
            border: 1px solid #B2DFCC;
        }

        .flash-error {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
            }

            to {
                opacity: 0;
            }
        }

        /* ─── MODAL LOGIN ─── */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 300;
            background: rgba(26, 18, 8, 0.5);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
        }

        .modal-backdrop.open {
            opacity: 1;
            pointer-events: all;
        }

        .modal-box {
            background: var(--warm-white);
            border-radius: 24px;
            padding: 2rem;
            width: 100%;
            max-width: 360px;
            text-align: center;
            position: relative;
            transform: scale(0.95) translateY(12px);
            transition: transform 0.25s;
            box-shadow: 0 24px 64px rgba(26, 18, 8, 0.18);
        }

        .modal-backdrop.open .modal-box {
            transform: scale(1) translateY(0);
        }

        .modal-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--accent-bg);
            margin: 0 auto 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .modal-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            font-weight: 900;
            margin-bottom: 0.5rem;
        }

        .modal-desc {
            font-size: 0.88rem;
            color: var(--ink-muted);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .modal-actions {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .modal-btn-primary {
            display: block;
            width: 100%;
            padding: 0.8rem;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s;
        }

        .modal-btn-primary:hover {
            background: #BB4515;
        }

        .modal-btn-secondary {
            display: block;
            width: 100%;
            padding: 0.75rem;
            background: transparent;
            color: var(--ink);
            border: 1.5px solid var(--border-strong);
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: border-color 0.15s;
        }

        .modal-btn-secondary:hover {
            border-color: var(--ink);
        }

        .modal-skip {
            background: none;
            border: none;
            color: var(--ink-light);
            font-size: 0.82rem;
            cursor: pointer;
            margin-top: 0.25rem;
            font-family: 'DM Sans', sans-serif;
            transition: color 0.15s;
        }

        .modal-skip:hover {
            color: var(--ink);
        }

        .modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            color: var(--ink-light);
            cursor: pointer;
            padding: 0.25rem;
            border-radius: 6px;
            transition: color 0.15s;
        }

        .modal-close:hover {
            color: var(--ink);
        }

        /* ─── FOOTER ─── */
        footer {
            background: var(--ink);
            color: rgba(255, 255, 255, 0.6);
            padding: 3rem 2rem 2rem;
        }

        .footer-inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 900;
            color: #fff;
            margin-bottom: 0.8rem;
        }

        .footer-brand span {
            color: var(--accent-light);
        }

        .footer-desc {
            font-size: 0.85rem;
            line-height: 1.7;
        }

        .footer-heading {
            font-weight: 600;
            color: #fff;
            font-size: 0.88rem;
            margin-bottom: 1rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.5rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: #fff;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
                gap: 2rem;
                padding-top: 5rem;
            }

            .steps {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps::before {
                display: none;
            }

            .delivery-inner {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 2rem;
            }

            .testimonials {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            nav {
                padding: 0.9rem 1rem;
            }

            .nav-links {
                display: none;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.8rem;
            }
        }

        /* pagination */
        .custom-pagination {
            margin-top: 2rem;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .custom-pagination a,
        .custom-pagination span {
            min-width: 40px;
            height: 40px;
            padding: 0 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid #ddd;
            transition: 0.2s ease;
        }

        .custom-pagination a {
            color: #333;
            background: #fff;
        }

        .custom-pagination a:hover {
            background: #f3f4f6;
        }

        .custom-pagination .active {
            background: #111827;
            color: white;
            border-color: #111827;
        }

        .custom-pagination .disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>
</head>

<body>

    {{-- ── FLASH MESSAGES ─────────────────────────────────────────── --}}
    @if (session('success'))
        <div class="flash flash-success">✓ {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="flash flash-error">{{ session('error') }}</div>
    @endif

    {{-- ── NAVBAR ──────────────────────────────────────────────────── --}}
    <nav id="navbar">
        <a class="nav-logo" href="{{ route('toko.index') }}">
            Toko<span>Karomah</span>
        </a>

        <ul class="nav-links">
            <li><a href="#produk">Produk</a></li>
            <li><a href="#cara-pesan">Cara Pesan</a></li>
            <li><a href="#pesan-antar">Pesan Antar</a></li>
            <li><a href="#ulasan">Ulasan</a></li>
        </ul>

        <div class="nav-right">
            @auth
                {{-- Sudah login: tampilkan ikon keranjang + nama --}}
                <a href="{{ route('pembeli.keranjang') }}" class="nav-cart">
                    🛒 Keranjang
                    @if ($jumlahKeranjang > 0)
                        <span class="nav-cart-badge">{{ $jumlahKeranjang }}</span>
                    @endif
                </a>
                <div style="position:relative">
                    <button class="btn-outline" onclick="toggleDropdown()"
                        style="display:flex;align-items:center;gap:0.4rem">
                        {{ Str::limit(auth()->user()->name, 12) }}
                        <svg style="width:14px;height:14px" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div id="userDropdown"
                        style="display:none;position:absolute;right:0;top:calc(100% + 8px);
                     background:var(--warm-white);border:1px solid var(--border);border-radius:14px;
                     padding:0.5rem;min-width:160px;box-shadow:0 8px 24px rgba(26,18,8,0.1);z-index:200">
                        <a href="{{ route('pembeli.pesanan.index') }}"
                            style="display:block;padding:0.6rem 1rem;
                       font-size:0.85rem;color:var(--ink-muted);text-decoration:none;border-radius:8px;
                       transition:background 0.15s"
                            onmouseover="this.style.background='var(--cream)'"
                            onmouseout="this.style.background='transparent'">📦 Pesanan Saya</a>
                        <a href="{{ route('pembeli.alamat.index') }}"
                            style="display:block;padding:0.6rem 1rem;
                       font-size:0.85rem;color:var(--ink-muted);text-decoration:none;border-radius:8px;
                       transition:background 0.15s"
                            onmouseover="this.style.background='var(--cream)'"
                            onmouseout="this.style.background='transparent'">📍 Alamat Saya</a>
                        <hr style="border:none;border-top:1px solid var(--border);margin:0.3rem 0">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                style="width:100%;text-align:left;padding:0.6rem 1rem;
                               font-size:0.85rem;color:#991B1B;background:none;border:none;cursor:pointer;
                               border-radius:8px;font-family:'DM Sans',sans-serif;transition:background 0.15s"
                                onmouseover="this.style.background='#FEE2E2'"
                                onmouseout="this.style.background='transparent'">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn-outline">Masuk</a>
                <a href="{{ route('register') }}" class="btn-dark">Daftar</a>
            @endauth
        </div>
    </nav>

    {{-- ── HERO ─────────────────────────────────────────────────────── --}}
    <section>
        <div class="hero">
            <div>
                <div class="hero-badge">🟢 Pengiriman Tersedia Sekarang</div>
                <h1>Belanja Lebih <em>Mudah,</em><br>Antar ke<br>Pintumu</h1>
                <p class="hero-desc">
                    Toko Karomah menghadirkan produk pilihan langsung ke tanganmu.
                    Pesan online, pilih pickup atau pesan antar, bayar kapan saja.
                </p>
                <div class="hero-actions">
                    <a href="#produk" class="btn-primary">🛒 Belanja Sekarang</a>
                    <a href="#cara-pesan" class="btn-secondary">Lihat Cara Pesan</a>
                </div>
                <div class="hero-stats">
                    <div>
                        <div class="stat-num">{{ $stats['total_produk'] ?? '500' }}+</div>
                        <div class="stat-label">Produk Tersedia</div>
                    </div>
                    <div>
                        <div class="stat-num">{{ $stats['total_pembeli'] ?? '0' }}</div>
                        <div class="stat-label">Pelanggan Terdaftar</div>
                    </div>
                    <div>
                        <div class="stat-num">{{ $stats['total_pesanan'] ?? '0' }}</div>
                        <div class="stat-label">Pesanan Selesai</div>
                    </div>
                </div>
            </div>

            {{-- Produk showcase — ambil 3 produk unggulan dari DB --}}
            <div class="hero-visual">
                <div class="delivery-badge">🚚 Estimasi tiba 30–60 menit</div>
                @foreach ($produkUnggulan as $p)
                    <div class="product-card-big">
                        <div class="product-icon">
                            {{-- Tabel products invora_db tidak punya kolom foto, pakai emoji berdasarkan kategori --}}
                            {{ ['🛒', '📦', '🧴', '💧', '📝', '🍜', '🧹', '💡', '🎒', '🛍️'][$p->kategori_id % 10] ?? '🛒' }}
                        </div>
                        <div class="product-info">
                            <div class="product-name">{{ $p->nama }}</div>
                            <div class="product-price">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                            @if ($p->stok <= 0)
                                <span class="product-tag" style="background:#FEE2E2;color:#991B1B">✕ Habis</span>
                            @elseif($p->stock_status === 'normal')
                                <span class="product-tag">✓ Stok Tersedia</span>
                            @else
                                <span class="product-tag low">⚠ Stok Terbatas</span>
                            @endif
                        </div>
                        {{-- Tombol cek login --}}
                        @auth
                            <form method="POST" action="{{ route('pembeli.keranjang.tambah') }}" style="flex-shrink:0">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $p->id }}">
                                <input type="hidden" name="jumlah" value="1">
                                <button type="submit" class="add-btn" title="Tambah ke keranjang"
                                    @if ($p->stok <= 0) disabled style="opacity:0.4;cursor:not-allowed" @endif>+</button>
                            </form>
                        @else
                            <button type="button" class="add-btn-ghost" onclick="bukaMOdalLogin()"
                                title="Login untuk memesan">
                                <svg width="16" height="16" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0
                                                                         00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </button>
                        @endauth
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ── PRODUK GRID ──────────────────────────────────────────────── --}}
    <section class="section-full" id="produk">
        <div class="inner">
            <div class="section-tag">Produk Pilihan</div>
            <div
                style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem;margin-bottom:0">
                <h2 class="section-title">Kebutuhan Sehari-hari<br>Lengkap di Sini</h2>
                {{-- Filter kategori — link ke route dengan query param --}}
                <div class="filter-bar">
                    <a href="{{ route('toko.index') }}"
                        class="filter-btn {{ !request('kategori') ? 'active' : '' }}">Semua</a>
                    @foreach ($kategoris as $kat)
                        <a href="{{ route('toko.index', ['kategori' => $kat->id]) }}"
                            class="filter-btn {{ request('kategori') == $kat->id ? 'active' : '' }}">
                            {{ $kat->nama }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="product-grid">
                @forelse($products as $produk)
                    <div class="pcard">
                        {{-- Tabel products invora_db tidak punya kolom foto --}}
                        <div class="pcard-img">
                            {{ ['🛒', '📦', '🧴', '💧', '📝', '🍜', '🧹', '💡', '🎒', '🛍️'][$produk->kategori_id % 10] ?? '🛍️' }}
                        </div>
                        <div class="pcard-body">
                            <div class="pcard-meta">
                                <span class="pcard-cat">{{ $produk->kategori->nama ?? '—' }}</span>
                                {{-- stock_status: normal | low | reorder | critical --}}
                                @if ($produk->stok <= 0)
                                    <span class="badge-stok stok-empty">Habis</span>
                                @elseif($produk->stock_status === 'normal')
                                    <span class="badge-stok stok-ok">Stok OK</span>
                                @elseif($produk->stock_status === 'low')
                                    <span class="badge-stok stok-low">Terbatas</span>
                                @else
                                    <span class="badge-stok stok-low">Hampir Habis</span>
                                @endif
                            </div>
                            <div class="pcard-name">{{ $produk->nama }}</div>
                            <div class="pcard-bottom">
                                <div class="pcard-price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</div>

                                {{-- TOMBOL PESAN — cek status login di Blade, bukan JS --}}
                                @auth
                                    @if ($produk->stok > 0)
                                        <form method="POST" action="{{ route('pembeli.keranjang.tambah') }}">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $produk->id }}">
                                            <input type="hidden" name="jumlah" value="1">
                                            <button type="submit" class="pcard-add">+ Pesan</button>
                                        </form>
                                    @else
                                        <button class="pcard-add" disabled>Habis</button>
                                    @endif
                                @else
                                    {{-- Belum login: buka modal --}}
                                    <button type="button" class="pcard-add" onclick="bukaMOdalLogin()">+ Pesan</button>
                                @endauth
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="grid-column:1/-1;text-align:center;padding:4rem 1rem;color:var(--ink-light)">
                        <div style="font-size:3rem;margin-bottom:1rem">📦</div>
                        <p>Belum ada produk tersedia saat ini.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($products->hasPages())
                <div class="custom-pagination">

                    {{-- Tombol Previous --}}
                    @if ($products->onFirstPage())
                        <span class="disabled">‹</span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}">‹</a>
                    @endif

                    {{-- Nomor Halaman --}}
                    @for ($i = 1; $i <= $products->lastPage(); $i++)
                        @if ($i == $products->currentPage())
                            <span class="active">{{ $i }}</span>
                        @else
                            <a href="{{ $products->url($i) }}">{{ $i }}</a>
                        @endif
                    @endfor

                    {{-- Tombol Next --}}
                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}">›</a>
                    @else
                        <span class="disabled">›</span>
                    @endif

                </div>
            @endif
        </div>
    </section>

    {{-- ── CARA PESAN ───────────────────────────────────────────────── --}}
    <section class="section" id="cara-pesan">
        <div class="section-tag">Mudah & Cepat</div>
        <h2 class="section-title">Cara Memesan di Toko Karomah</h2>
        <p class="section-subtitle">Pesan dalam 4 langkah mudah, tidak perlu keluar rumah.</p>
        <div class="steps">
            <div class="step">
                <div class="step-num">🔍</div>
                <div class="step-title">Cari Produk</div>
                <div class="step-desc">Temukan produk yang kamu butuhkan dari ratusan pilihan kami</div>
            </div>
            <div class="step">
                <div class="step-num">🛒</div>
                <div class="step-title">Tambah Keranjang</div>
                <div class="step-desc">Login, pilih produk, dan tambahkan ke keranjang belanjamu</div>
            </div>
            <div class="step">
                <div class="step-num">📍</div>
                <div class="step-title">Pilih Pengiriman</div>
                <div class="step-desc">Pilih pesan antar ke rumah atau ambil langsung di toko</div>
            </div>
            <div class="step">
                <div class="step-num">✅</div>
                <div class="step-title">Konfirmasi & Bayar</div>
                <div class="step-desc">Selesaikan pesanan dan tunggu konfirmasi dari kami</div>
            </div>
        </div>
    </section>

    {{-- ── PESAN ANTAR ──────────────────────────────────────────────── --}}
    <section class="delivery-section" id="pesan-antar">
        <div class="delivery-inner">
            <div>
                <div class="section-tag" style="color:var(--accent-light)">Layanan Pengiriman</div>
                <h2 class="section-title">Pesan Antar<br>Sampai ke Pintu</h2>
                <p class="section-subtitle">Kami mengantar langsung ke alamatmu dengan aman dan tepat waktu.</p>

                <div class="delivery-feature">
                    <div class="df-icon">🚚</div>
                    <div>
                        <div class="df-title">Pengiriman Same Day</div>
                        <div class="df-desc">Pesan sebelum jam 14.00, tiba di hari yang sama</div>
                    </div>
                </div>
                <div class="delivery-feature">
                    <div class="df-icon">📦</div>
                    <div>
                        <div class="df-title">Pantau Status Pesanan</div>
                        <div class="df-desc">Cek status pesananmu kapan saja di halaman "Pesanan Saya"</div>
                    </div>
                </div>
                <div class="delivery-feature">
                    <div class="df-icon">💳</div>
                    <div>
                        <div class="df-title">Bayar COD atau Online</div>
                        <div class="df-desc">Bayar di tempat, transfer bank, atau e-wallet via Midtrans</div>
                    </div>
                </div>
                <div class="delivery-feature">
                    <div class="df-icon">🔄</div>
                    <div>
                        <div class="df-title">Garansi Produk</div>
                        <div class="df-desc">Barang tidak sesuai? Hubungi kami dan kami tangani</div>
                    </div>
                </div>
            </div>

            {{-- CTA Pesan — arahkan ke login/checkout tergantung status --}}
            <div class="delivery-cta-box">
                <div class="delivery-cta-title">
                    Siap Pesan<br>Sekarang?
                </div>
                <div class="delivery-cta-desc">
                    Masuk ke akun, pilih produk, dan kami antar ke pintumu.
                    Gratis ongkos kirim untuk area terdekat!
                </div>
                @auth
                    <a href="{{ route('pembeli.keranjang') }}" class="delivery-cta-btn">
                        🛒 Lihat Keranjang Saya
                    </a>
                    <a href="#produk" class="delivery-cta-btn"
                        style="background:rgba(255,255,255,0.08);margin-top:-0.4rem">
                        Pilih Produk Dulu
                    </a>
                @else
                    <a href="{{ route('login') }}" class="delivery-cta-btn">
                        Masuk & Mulai Belanja
                    </a>
                    <a href="{{ route('register') }}" class="delivery-cta-btn"
                        style="background:rgba(255,255,255,0.08);margin-top:-0.4rem">
                        Daftar Gratis
                    </a>
                @endauth
                <div class="delivery-note">
                    🔒 Akun diperlukan untuk melakukan pemesanan
                </div>
            </div>
        </div>
    </section>

    {{-- ── ULASAN ───────────────────────────────────────────────────── --}}
    <section class="section" id="ulasan">
        <div class="section-tag">Ulasan Pelanggan</div>
        <h2 class="section-title">Mereka Sudah Puas,<br>Giliranmu!</h2>
        <div class="testimonials">
            <div class="tcard">
                <div class="tcard-stars">★★★★★</div>
                <div class="tcard-text">"Pesan jam 10 pagi, barang sampai jam 11 kurang. Produknya lengkap, harga juga
                    masuk akal. Langganan tetap nih!"</div>
                <div class="tcard-author">
                    <div class="tcard-avatar">👩</div>
                    <div>
                        <div class="tcard-name">Sari Wulandari</div>
                        <div class="tcard-loc">📍 Pelanggan Setia</div>
                    </div>
                </div>
            </div>
            <div class="tcard">
                <div class="tcard-stars">★★★★★</div>
                <div class="tcard-text">"Akhirnya ada toko yang bisa COD dan tetap tepat waktu. Penjualnya juga ramah
                    banget. Recommended 100%!"</div>
                <div class="tcard-author">
                    <div class="tcard-avatar">👨</div>
                    <div>
                        <div class="tcard-name">Budi Hartono</div>
                        <div class="tcard-loc">📍 Pelanggan Setia</div>
                    </div>
                </div>
            </div>
            <div class="tcard">
                <div class="tcard-stars">★★★★☆</div>
                <div class="tcard-text">"Produknya lengkap banget, satu toko bisa beli banyak kebutuhan. Proses
                    pesannya juga mudah sekali!"</div>
                <div class="tcard-author">
                    <div class="tcard-avatar">👩</div>
                    <div>
                        <div class="tcard-name">Dewi Rahayu</div>
                        <div class="tcard-loc">📍 Pelanggan Setia</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── FOOTER ───────────────────────────────────────────────────── --}}
    <footer>
        <div class="footer-inner">
            <div class="footer-grid">
                <div>
                    <div class="footer-brand">Toko<span>Karomah</span></div>
                    <p class="footer-desc">Platform belanja kebutuhan sehari-hari dengan pengiriman cepat. Kami hadir
                        untuk memudahkan hidupmu.</p>
                </div>
                <div>
                    <div class="footer-heading">Belanja</div>
                    <ul class="footer-links">
                        <li><a href="{{ route('toko.index') }}">Semua Produk</a></li>
                        @foreach ($kategoris->take(3) as $kat)
                            <li><a href="{{ route('toko.index', ['kategori' => $kat->id]) }}">{{ $kat->nama }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <div class="footer-heading">Layanan</div>
                    <ul class="footer-links">
                        <li><a href="#cara-pesan">Cara Pesan</a></li>
                        @auth
                            <li><a href="{{ route('pembeli.pesanan.index') }}">Lacak Pesanan</a></li>
                            <li><a href="{{ route('pembeli.alamat.index') }}">Alamat Saya</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Lacak Pesanan</a></li>
                        @endauth
                        <li><a href="#pesan-antar">Info Pengiriman</a></li>
                    </ul>
                </div>
                <div>
                    <div class="footer-heading">Akun</div>
                    <ul class="footer-links">
                        @auth
                            <li><a href="{{ route('pembeli.pesanan.index') }}">Pesanan Saya</a></li>
                            <li><a href="{{ route('pembeli.alamat.index') }}">Alamat Saya</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                                    @csrf
                                    <button type="submit"
                                        style="background:none;border:none;
                                    color:rgba(255,255,255,0.5);font-size:0.85rem;cursor:pointer;
                                    font-family:'DM Sans',sans-serif;padding:0;transition:color 0.2s"
                                        onmouseover="this.style.color='#fff'"
                                        onmouseout="this.style.color='rgba(255,255,255,0.5)'">Keluar</button>
                                </form>
                            </li>
                        @else
                            <li><a href="{{ route('login') }}">Masuk</a></li>
                            <li><a href="{{ route('register') }}">Daftar Akun</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© {{ date('Y') }} Toko Karomah. Semua hak dilindungi.</span>
                <span>Toko Karomah, Mulyorejo</span>
            </div>
        </div>
    </footer>

    {{-- ── MODAL LOGIN REQUIRED ────────────────────────────────────── --}}
    @guest
        <div class="modal-backdrop" id="modalLogin">
            <div class="modal-box">
                <button class="modal-close" onclick="tutupModalLogin()" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <div class="modal-icon">🔒</div>
                <div class="modal-title">Login Dulu, Yuk!</div>
                <div class="modal-desc">
                    Kamu perlu masuk ke akun terlebih dahulu sebelum bisa memesan produk di Toko Karomah.
                </div>
                <div class="modal-actions">
                    <a href="{{ route('login') }}" class="modal-btn-primary">Masuk ke Akun</a>
                    <a href="{{ route('register') }}" class="modal-btn-secondary">Daftar Akun Baru</a>
                    <button class="modal-skip" onclick="tutupModalLogin()">Lanjut Lihat-Lihat Dulu</button>
                </div>
            </div>
        </div>
    @endguest

    <script>
        // ── Navbar shadow on scroll
        window.addEventListener('scroll', () => {
            document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 10);
        });

        // ── User dropdown
        function toggleDropdown() {
            const d = document.getElementById('userDropdown');
            d.style.display = d.style.display === 'none' ? 'block' : 'none';
        }
        document.addEventListener('click', (e) => {
            const d = document.getElementById('userDropdown');
            if (d && !e.target.closest('[onclick="toggleDropdown()"]') && !d.contains(e.target)) {
                d.style.display = 'none';
            }
        });

        // ── Modal Login
        function bukaMOdalLogin() {
            const m = document.getElementById('modalLogin');
            if (!m) return; // user sudah login, modal tidak ada di DOM
            m.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function tutupModalLogin() {
            const m = document.getElementById('modalLogin');
            if (!m) return;
            m.classList.remove('open');
            document.body.style.overflow = '';
        }
        // Tutup modal dengan klik backdrop
        document.addEventListener('click', (e) => {
            if (e.target.id === 'modalLogin') tutupModalLogin();
        });
        // Tutup dengan Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') tutupModalLogin();
        });

        // ── Auto-hide flash message
        document.querySelectorAll('.flash').forEach(el => {
            setTimeout(() => el.remove(), 3500);
        });
    </script>

</body>

</html>
