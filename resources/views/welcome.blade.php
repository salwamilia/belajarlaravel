<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#101510">
	<title>Belajar Laravel</title>
	<style>
		:root {
			color-scheme: dark;
			--page: #101510;
			--surface: #171e18;
			--text: #f0f3ed;
			--muted: #a4afa4;
			--accent: #b7ee76;
			--line: #303a31;
		}

		* { box-sizing: border-box; }

		body {
			min-height: 100vh;
			margin: 0;
			background: var(--page);
			color: var(--text);
			font-family: "Instrument Sans", "Segoe UI", sans-serif;
		}

		a { color: inherit; text-decoration: none; }

		.site-header {
			border-bottom: 1px solid var(--line);
		}

		.nav, .main, .footer {
			width: min(1080px, calc(100% - 48px));
			margin: 0 auto;
		}

		.nav {
			min-height: 76px;
			display: flex;
			align-items: center;
			justify-content: space-between;
		}

		.brand {
			display: inline-flex;
			align-items: center;
			gap: 12px;
			font-size: 15px;
			font-weight: 700;
		}

		.brand-mark {
			display: grid;
			width: 34px;
			aspect-ratio: 1;
			place-items: center;
			border-radius: 9px;
			background: var(--accent);
			color: var(--page);
			font-family: Georgia, serif;
			font-size: 21px;
		}

		.nav-link {
			color: var(--muted);
			font-size: 14px;
		}

		.nav-link:hover, .text-link:hover { color: var(--accent); }

		.main { padding: 88px 0 96px; }

		.intro {
			max-width: 720px;
			padding-bottom: 72px;
		}

		.eyebrow {
			margin: 0 0 20px;
			color: var(--accent);
			font-size: 12px;
			font-weight: 700;
			letter-spacing: 1.4px;
			text-transform: uppercase;
		}

		h1 {
			max-width: 700px;
			margin: 0;
			font-family: Georgia, "Times New Roman", serif;
			font-size: clamp(42px, 7vw, 72px);
			font-weight: 400;
			line-height: 1.04;
		}

		h1 span { color: var(--accent); }

		.lead {
			max-width: 560px;
			margin: 24px 0 30px;
			color: var(--muted);
			font-size: 17px;
			line-height: 1.7;
		}

		.actions {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: 22px;
		}

		.button {
			display: inline-flex;
			min-height: 46px;
			align-items: center;
			justify-content: center;
			padding: 0 18px;
			border: 1px solid var(--accent);
			border-radius: 5px;
			background: var(--accent);
			color: var(--page);
			font-size: 14px;
			font-weight: 700;
		}

		.button:hover { background: #c9f49a; }

		.text-link {
			color: var(--text);
			font-size: 14px;
		}

		.topics {
			display: grid;
			grid-template-columns: 1fr 1fr;
			border-top: 1px solid var(--line);
		}

		.topic {
			display: flex;
			gap: 18px;
			padding: 24px 20px 24px 0;
			border-bottom: 1px solid var(--line);
		}

		.topic:nth-child(odd) { margin-right: 28px; }
		.topic:nth-child(even) { padding-left: 28px; border-left: 1px solid var(--line); }

		.topic-number {
			flex: 0 0 auto;
			color: var(--accent);
			font-family: Georgia, serif;
			font-size: 16px;
		}

		.topic h2 { margin: 0 0 6px; font-size: 15px; font-weight: 600; }
		.topic p { margin: 0; color: var(--muted); font-size: 13px; line-height: 1.6; }

		.footer {
			padding: 20px 0 28px;
			border-top: 1px solid var(--line);
			color: var(--muted);
			font-size: 12px;
		}

		@media (max-width: 640px) {
			.nav, .main, .footer { width: min(100% - 36px, 540px); }
			.main { padding: 64px 0 72px; }
			.intro { padding-bottom: 56px; }
			.lead { font-size: 15px; }
			.topics { grid-template-columns: 1fr; }
			.topic:nth-child(odd) { margin-right: 0; }
			.topic:nth-child(even) { padding-left: 0; border-left: 0; }
		}
	</style>
</head>
<body>
	<header class="site-header">
		<nav class="nav" aria-label="Navigasi utama">
			<a class="brand" href="/">
				<span class="brand-mark" aria-hidden="true">L</span>
				<span>Belajar Laravel</span>
			</a>
			<a class="nav-link" href="{{ route('product.index') }}">Daftar produk</a>
		</nav>
	</header>

	<main class="main">
		<section class="intro">
			<p class="eyebrow">Catatan belajar · Laravel 12</p>
			<h1>Bangun aplikasi web, <span>selangkah demi selangkah.</span></h1>
			<p class="lead">
				Ruang belajar untuk memahami Laravel dari dasar: mengatur route,
				mengolah data, dan membangun fitur yang siap digunakan.
			</p>
			<div class="actions">
				<a class="button" href="{{ route('product.index') }}">Lihat contoh produk</a>
				<a class="text-link" href="#">Tentang halaman ini</a>
			</div>
		</section>

		<section class="topics" aria-label="Topik yang dipelajari">
			<article class="topic">
				<span class="topic-number">01</span>
				<div>
					<h2>Routing dan halaman</h2>
					<p>Menghubungkan URL ke controller dan tampilan Blade.</p>
				</div>
			</article>
			<article class="topic">
				<span class="topic-number">02</span>
				<div>
					<h2>Model dan database</h2>
					<p>Menyusun migration, relasi, dan akses data dengan Eloquent.</p>
				</div>
			</article>
			<article class="topic">
				<span class="topic-number">03</span>
				<div>
					<h2>Form dan validasi</h2>
					<p>Menerima input dengan aturan validasi yang jelas.</p>
				</div>
			</article>
			<article class="topic">
				<span class="topic-number">04</span>
				<div>
					<h2>Fitur CRUD</h2>
					<p>Membuat alur tambah, lihat, ubah, dan hapus data.</p>
				</div>
			</article>
		</section>
	</main>

	<footer class="footer">Belajar Laravel dengan membangun sesuatu yang nyata.</footer>
</body>
</html>
