<!-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>C2E | IT GALA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <link rel="stylesheet" media="screen" href="{{asset('css/particles.css')}}">

  <link rel="icon" href="{{asset('img/gala_ed.png')}}" type="image/icon type">
  <link rel="stylesheet" href="{{ mix('css/app.css') }}">
  Scripts 
  <script src="{{ mix('js/app.js') }}" defer></script>

</head>
<body style="background-color: #000000">

particles.js container 
<div id="particles-js" class="h-screen " >
    <div class="flex flex-col items-center justify-center w-full min-h-screen font-bold text-center " style="position:fixed">
        <img src="{{asset('img/logo_acceuil.png')}}" class="w-32 md:w-64 md:h-64 h-32" alt="Logo Gala">
        {{-- <span class="text-white text-7xl" style="font-size:33px">
           IT GALA 2022
        </span>    --}}
        <span class="text-2xl text-gray-200" >
            Bienvenue sur l'application de vote des IT AWARDS.
        </span>
        <br>

        @if (Route::has('login'))

            @auth
                <a  href="{{ url('/dashboard') }}" class="flex pt-2 text-xl text-white px-4 py-2 text-black bg-white border border-white rounded-md shadow-md" href="">
                    Mon espace de vote
                </a>
            @else
                <a  href="{{route('login') }}" class="flex pt-2 text-xl text-white px-4 py-2 text-black bg-white border border-white rounded-md shadow-md" href="">
                    Se connecter
                </a>

            @endauth

        @endif


    </div>
</div>

 scripts
<script src="{{asset('js/particles.js')}}" ></script>
<script src="{{asset('js/app-particles.js')}}"></script>


</body>
</html> -->

<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>IT Gala 2025 - Hollywood Met Gala Black and Gold</title>
		<link
			href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
			rel="stylesheet"
		/>
		<style>
			/* Global Styles */
			* {
				margin: 0;
				padding: 0;
				box-sizing: border-box;
			}

			html {
				scroll-behavior: smooth;
			}

			body {
				font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI",
					Roboto, sans-serif;
				background: #000;
				color: #fff;
				min-height: 100vh;
				overflow-x: hidden;
			}

			.container {
				max-width: 1200px;
				margin: 0 auto;
				padding: 60px 20px;
				position: relative;
			}

			/* Header */
			.header {
				position: fixed;
				top: 0;
				width: 100%;
				padding: 20px 50px;
				display: flex;
				justify-content: space-between;
				align-items: center;
				background: rgba(0, 0, 0, 0.9);
				backdrop-filter: blur(10px);
				z-index: 1000;
				transition: all 0.3s ease;
			}

			.logo {
				font-size: 24px;
				font-weight: 800;
				color: #ffb800;
				letter-spacing: -0.5px;
			}

			.nav {
				display: flex;
				gap: 40px;
			}

			.nav a {
				color: #ffb800;
				text-decoration: none;
				font-weight: 500;
				transition: all 0.3s ease;
				position: relative;
			}

			.nav a:hover {
				color: #fff;
				transform: translateY(-2px);
			}

			.nav a::after {
				content: "";
				position: absolute;
				bottom: -5px;
				left: 0;
				width: 0;
				height: 2px;
				background: linear-gradient(90deg, #ffb800, #ff8c00);
				transition: width 0.3s ease;
			}

			.nav a:hover::after {
				width: 100%;
			}

			/* Hero Section */
			.hero {
				height: 100vh;
				display: flex;
				flex-direction: column;
				justify-content: center;
				align-items: flex-start;
				padding: 0 50px;
				background: linear-gradient(
						135deg,
						rgba(0, 0, 0, 0.8),
						rgba(0, 0, 0, 0.6)
					),
					url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" style="stop-color:%23B8860B;stop-opacity:0.3"/><stop offset="50%" style="stop-color:%23FFD700;stop-opacity:0.2"/><stop offset="100%" style="stop-color:%23DAA520;stop-opacity:0.1"/></linearGradient></defs><polygon fill="url(%23g)" points="0,0 400,300 800,100 1000,400 1000,0"/><polygon fill="url(%23g)" points="200,400 600,700 1000,500 1000,1000 0,1000 0,600"/></svg>');
				background-size: cover;
				background-position: center;
				position: relative;
			}

			.hero::before {
				content: "";
				position: absolute;
				top: 0;
				left: 0;
				right: 0;
				bottom: 0;
				background: radial-gradient(
					circle at 70% 30%,
					rgba(255, 184, 0, 0.1) 0%,
					transparent 50%
				);
			}

			.hero-content {
				max-width: 800px;
				z-index: 2;
				animation: slideInUp 1s ease-out;
			}

			.hero h1 {
				font-size: clamp(2.5rem, 5vw, 3.5rem);
				font-weight: 700;
				line-height: 1.2;
				margin-bottom: 20px;
				background: linear-gradient(135deg, #fff 0%, #f0f0f0 100%);
				-webkit-background-clip: text;
				-webkit-text-fill-color: transparent;
				background-clip: text;
			}

			.gold-text {
				background: linear-gradient(
					135deg,
					#ffb800 0%,
					#ff8c00 50%,
					#daa520 100%
				);
				-webkit-background-clip: text;
				-webkit-text-fill-color: transparent;
				background-clip: text;
				display: block;
				animation: shimmer 3s ease-in-out infinite;
			}
			.hero-overlay {
				position: absolute;
				top: 0;
				left: 0;
				width: 100%;
				height: 100%;
				background: rgba(0, 0, 0, 0.7);
				z-index: -1;
			}

			.hero-content {
				position: relative;
				z-index: 1;
				max-width: 768px;
			}

			.hero-title {
				font-size: 4rem;
				font-weight: bold;
				margin-bottom: 24px;
				text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
			}

			.hero-subtitle {
				display: block;
				margin-top: 8px;
			}

			.hero-description {
				font-size: 20px;
				margin-bottom: 32px;
				color: #d1d5db;
			}

			.hero-buttons {
				display: flex;
				flex-wrap: wrap;
				gap: 16px;
			}
			.hero p {
				font-size: 1.1rem;
				line-height: 1.6;
				margin-bottom: 35px;
				color: #e0e0e0;
				font-weight: 400;
			}

			.cta-buttons {
				display: flex;
				gap: 20px;
				flex-wrap: wrap;
			}

			.btn {
				padding: 15px 30px;
				border: none;
				border-radius: 8px;
				font-size: 1rem;
				font-weight: 600;
				cursor: pointer;
				transition: all 0.3s ease;
				text-decoration: none;
				display: inline-block;
				position: relative;
				overflow: hidden;
			}

			.btn-primary {
				background: linear-gradient(135deg, #ffb800, #ff8c00);
				color: #000;
			}

			.btn-secondary {
				background: transparent;
				color: #ffb800;
				border: 2px solid #ffb800;
			}

			.btn:hover {
				transform: translateY(-3px);
				box-shadow: 0 10px 30px rgba(255, 184, 0, 0.3);
			}

			.btn-primary:hover {
				background: linear-gradient(135deg, #ff8c00, #ffb800);
			}

			.btn-secondary:hover {
				background: #ffb800;
				color: #000;
			}

			/* Section Titles */
			.section-title {
				text-align: center;
				font-size: clamp(2rem, 4vw, 2.8rem);
				font-weight: 700;
				margin-bottom: 50px;
				color: #fff;
			}

			/* Gallery Section */
			.gallery-section {
				padding: 100px 50px;
				background: #111;
			}

			.gallery-grid {
				display: grid;
				grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
				gap: 30px;
				max-width: 1400px;
				margin: 0 auto;
			}

			.gallery-item {
				background: #1a1a1a;
				border-radius: 15px;
				overflow: hidden;
				position: relative;
				transition: all 0.4s ease;
				cursor: pointer;
			}

			.gallery-item:hover {
				transform: translateY(-10px);
				box-shadow: 0 20px 50px rgba(255, 184, 0, 0.2);
			}

			.gallery-item img {
				width: 100%;
				height: 300px;
				object-fit: cover;
				transition: transform 0.4s ease;
			}

			.gallery-item:hover img {
				transform: scale(1.05);
			}

			.gallery-item-content {
				padding: 25px;
			}

			.gallery-item-tag {
				background: linear-gradient(135deg, #ffb800, #ff8c00);
				color: #000;
				padding: 6px 12px;
				border-radius: 20px;
				font-size: 0.875rem;
				font-weight: 600;
				display: inline-block;
				margin-bottom: 15px;
			}

			.gallery-item h3 {
				font-size: 1.3rem;
				font-weight: 600;
				margin-bottom: 10px;
				color: #ffb800;
			}

			.gallery-item p {
				color: #ccc;
				line-height: 1.5;
			}

			.gallery-placeholder {
				background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
				display: flex;
				align-items: center;
				justify-content: center;
				color: #666;
				font-size: 1.2rem;
				height: 300px;
			}

			/* Info Section */
			.info-section {
				background-color: #000;
				padding: 100px 50px;
			}

			.info-grid {
				display: grid;
				grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
				gap: 24px;
				margin-bottom: 48px;
			}

			.info-card {
				background: #111827;
				border: 1px solid rgba(255, 215, 0, 0.2);
				border-radius: 12px;
				padding: 24px;
			}

			.info-card-header {
				margin-bottom: 16px;
			}

			.info-card-title {
				display: flex;
				align-items: center;
				font-size: 18px;
				font-weight: bold;
				margin-bottom: 4px;
				color: #ffb800;
			}

			.info-card-icon {
				width: 20px;
				height: 20px;
				margin-right: 8px;
			}

			.info-card-subtitle {
				color: #9ca3af;
				font-size: 14px;
			}

			.info-card-content {
				color: #fff;
				font-weight: 500;
			}

			/* Timeline */
			.timeline {
				max-width: 512px;
				margin: 48px auto 0;
				position: relative;
			}

			.timeline-line {
				position: absolute;
				left: 16px;
				top: 0;
				bottom: 0;
				width: 4px;
				background: linear-gradient(
					to bottom,
					rgba(255, 215, 0, 0.8),
					rgba(255, 215, 0, 0.3)
				);
				border-radius: 2px;
			}

			.timeline-item {
				display: flex;
				align-items: flex-start;
				margin-bottom: 40px;
				position: relative;
			}

			.timeline-dot {
				width: 32px;
				height: 32px;
				background: #ffd700;
				color: #000;
				border-radius: 50%;
				display: flex;
				align-items: center;
				justify-content: center;
				font-weight: bold;
				border: 4px solid #000;
				flex-shrink: 0;
				position: relative;
				z-index: 10;
			}

			.timeline-content {
				margin-left: 24px;
				flex: 1;
			}

			.timeline-card {
				background: #111827;
				border: 1px solid rgba(255, 215, 0, 0.3);
				border-radius: 12px;
				padding: 20px;
				transition: border-color 0.3s;
			}

			.timeline-card:hover {
				border-color: rgba(255, 215, 0, 0.7);
			}

			.timeline-card h4 {
				font-size: 18px;
				color: white;
				font-weight: 600;
			}

			/* Awards Section */
			.awards-section {
				padding: 100px 50px;
				background: linear-gradient(
					135deg,
					#0f1419 0%,
					#1a2332 50%,
					#0f1419 100%
				);
				position: relative;
			}

			.awards-section .title {
				font-size: 3.5rem;
				font-weight: 700;
				margin-bottom: 20px;
				text-align: center;
				background: linear-gradient(135deg, #ffffff 0%, #f0f0f0 100%);
				-webkit-background-clip: text;
				-webkit-text-fill-color: transparent;
				background-clip: text;
			}

			.awards-section .highlight {
				background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
				-webkit-background-clip: text;
				-webkit-text-fill-color: transparent;
				background-clip: text;
			}

			.awards-section .subtitle {
				font-size: 1.2rem;
				color: #94a3b8;
				max-width: 600px;
				margin: 0 auto 40px;
				line-height: 1.6;
				text-align: center;
			}

			.awards-grid {
				display: grid;
				grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
				gap: 30px;
				margin-top: 40px;
			}

			.section-description {
				font-size: 20px;
				color: #d1d5db;
				text-align: center;
				max-width: 768px;
				margin: 0 auto 48px;
			}

			.award-card {
				background: rgba(30, 41, 59, 0.4);
				border: 1px solid rgba(148, 163, 184, 0.1);
				border-radius: 16px;
				padding: 24px;
				position: relative;
				backdrop-filter: blur(10px);
				transition: all 0.3s ease;
				cursor: pointer;
				overflow: hidden;
			}

			.award-card::before {
				content: "";
				position: absolute;
				top: 0;
				left: 0;
				right: 0;
				bottom: 0;
				background: linear-gradient(
					135deg,
					rgba(251, 191, 36, 0.03) 0%,
					rgba(245, 158, 11, 0.03) 100%
				);
				opacity: 0;
				transition: opacity 0.3s ease;
				z-index: -1;
			}

			.award-card:hover {
				transform: translateY(-6px);
				border-color: rgba(251, 191, 36, 0.3);
				box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
			}

			.award-card:hover::before {
				opacity: 1;
			}

			.golden-gradient {
				background: linear-gradient(135deg, #ffd700, #ffb347, #ffa500);
				-webkit-background-clip: text;
				-webkit-text-fill-color: transparent;
				background-clip: text;
			}

			.bg-golden-gradient {
				background: linear-gradient(135deg, #ffd700, #ffb347, #ffa500);
			}

			.award-title {
				font-size: 1.25rem;
				font-weight: 600;
				color: #fbbf24;
				margin-bottom: 12px;
				transition: color 0.3s ease;
			}

			.award-description {
				color: #cbd5e1;
				line-height: 1.6;
				font-size: 0.875rem;
			}

			/* Decorative Elements */
			.decorative-elements {
				position: absolute;
				width: 100%;
				height: 100%;
				top: 0;
				left: 0;
				pointer-events: none;
				z-index: -1;
			}

			.hero-subtitle {
				display: block;
				margin-top: 8px;
			}

			.floating-circle {
				position: absolute;
				border-radius: 50%;
				background: radial-gradient(
					circle,
					rgba(251, 191, 36, 0.1) 0%,
					transparent 70%
				);
				animation: float 6s ease-in-out infinite;
			}

			.circle-1 {
				width: 200px;
				height: 200px;
				top: 10%;
				left: 5%;
				animation-delay: 0s;
			}

			.circle-2 {
				width: 150px;
				height: 150px;
				top: 60%;
				right: 10%;
				animation-delay: 2s;
			}

			.circle-3 {
				width: 100px;
				height: 100px;
				top: 30%;
				right: 30%;
				animation-delay: 4s;
			}

			.hero-section {
				position: relative;
				height: 90vh;
				overflow: hidden;
				display: flex;
				align-items: center;
			}

			.hero-video {
				position: absolute;
				top: 0;
				left: 0;
				width: 100%;
				height: 100%;
				object-fit: cover;
				z-index: 0;
			}

			.hero-overlay {
				position: absolute;
				top: 0;
				left: 0;
				width: 100%;
				height: 100%;
				background-color: rgba(0, 0, 0, 0.65); /* sombre pour lisibilité */
				z-index: 1;
			}

			.hero-content {
				position: relative;
				z-index: 2;
				padding-left: 60px;
				max-width: 700px;
				color: white;
				font-family: "Poppins", sans-serif;
				text-align: left;
			}

			.hero-title {
				font-size: 4em;
				font-weight: 900;
				margin-bottom: 20px;
				line-height: 1.1;
				width: 40em;
			}

			.hero-subtitle {
				font-size: 3rem;
				font-weight: 900;
				background: linear-gradient(to right, #ffd700, #daa520);
				-webkit-background-clip: text;
				-webkit-text-fill-color: transparent;
				display: block;
				margin-top: 10px;
			}

			.hero-description {
				font-size: 1.3rem;
				margin-bottom: 30px;
				color: #f0f0f0;
			}

			.hero-buttons a {
				padding: 12px 24px;
				font-size: 1rem;
				font-weight: bold;
				text-decoration: none;
				margin-right: 10px;
				border-radius: 6px;
			}

			.btn-primary {
				background-color: #ffb400;
				color: black;
				border: none;
			}

			.btn-outline {
				border: 1px solid #ffb400;
				color: #ffb400;
				background: transparent;
			}

			/* Animations */
			@keyframes slideInUp {
				from {
					opacity: 0;
					transform: translateY(50px);
				}

				to {
					opacity: 1;
					transform: translateY(0);
				}
			}

			@keyframes shimmer {
				0%,
				100% {
					opacity: 1;
				}

				50% {
					opacity: 0.8;
				}
			}

			@keyframes fadeInUp {
				from {
					opacity: 0;
					transform: translateY(30px);
				}

				to {
					opacity: 1;
					transform: translateY(0);
				}
			}

			@keyframes float {
				0%,
				100% {
					transform: translateY(0px) rotate(0deg);
				}

				50% {
					transform: translateY(-20px) rotate(5deg);
				}
			}

			/* Responsive */
			@media (max-width: 768px) {
				body {
					width: 100%;
				}
				.header {
					padding: 15px 20px;
				}

				.nav {
					gap: 20px;
				}

				.hero {
					padding: 0 20px;
				}

				.hero-content {
					padding: 5px;
					width: 100%;
					display: flex;
					flex-direction: column;
					align-items: center;
				}

				.logo {
					font-size: 20px;
				}

				.nav a {
					font-size: 12px;
				}

				.hero-title {
					width: 100%;
					font-size: 32px;
					text-align: center;
				}

				.hero-description {
					font-size: 18px;
					text-align: center;
				}

				.gallery-section,
				.info-section,
				.awards-section {
					padding: 60px 20px;
				}

				.gallery-grid,
				.awards-grid {
					grid-template-columns: 1fr;
				}

				.info-grid {
					grid-template-columns: repeat(2, 1fr);
					gap: 20px;
				}

				.cta-buttons {
					flex-direction: column;
					align-items: stretch;
				}

				.btn {
					text-align: center;
				}

				.container {
					padding: 40px 15px;
				}

				.awards-section .title {
					font-size: 2.5rem;
				}
			}

			@media (max-width: 480px) {
				.info-grid {
					grid-template-columns: 1fr;
				}
			}
		</style>
	</head>

	<body>
		<!-- Header -->
		<header class="header">
			<div class="logo">IT Gala 2025</div>
			<nav class="nav">
				<a href="#accueil">Accueil</a>
				<a href="#galerie">Galerie</a>
				<a href="#awards">IT Awards</a>
			</nav>
		</header>

		<!-- Hero Section -->
		<section class="hero-section">
			<video class="hero-video" autoplay muted loop playsinline>
				<source src="{{asset('img/rty.mp4')}}" type="video/mp4" />
				Votre navigateur ne supporte pas la vidéo HTML5.
			</video>
			<div class="hero-overlay"></div>

			<div class="hero-content">
				<h1 class="hero-title">
					<span class="white-text">Hollywood Met Gala</span><br />
					<span class="hero-subtitle">Black and Gold</span>
				</h1>
				<p class="hero-description">
					Rejoignez-nous pour une soirée exceptionnelle célébrant l'excellence
					et l'élégance à ESATIC.
				</p>
				<div class="hero-buttons">
                    @if (Route::has('login'))

            @auth
                <a  href="{{ url('/dashboard') }}" class="btn btn-primary" href="">
                    Mon espace de vote
                </a>
            @else
            <a href="{{route('login') }}" class="btn btn-primary">Voter Maintenant</a>
                

            @endauth

        @endif
				</div>
			</div>
		</section>

		<!-- Gallery Section -->
		<section id="galerie" class="gallery-section">
			<h2 class="section-title">
				Revivez le <span class="golden-gradient">Gala 2023</span> en image
			</h2>
			<div class="gallery-grid">
				<div class="gallery-item">
					<div class="gallery-placeholder">
						<img src="{{asset('img/7B7A0469.png')}}" alt="Salle de réception" />
					</div>
					<div class="gallery-item-content">
						<span class="gallery-item-tag">Gala 2023</span>
						<h3>Salle de réception</h3>
						<p>Photo prise lors de la grande ouverture du Gala</p>
					</div>
				</div>

				<div class="gallery-item">
					<div class="gallery-placeholder">
						<img src="{{asset('img/7B7A0840.png')}}" alt="Salle de réception" />
					</div>
					<div class="gallery-item-content">
						<span class="gallery-item-tag">IT Awards</span>
						<h3>Club Communication Digitale</h3>
						<p>Photo prise lors de cérémonie de remise des prix aux lauréats</p>
					</div>
				</div>

				<div class="gallery-item">
					<div class="gallery-placeholder">
						<img src="{{asset('img/7B7A0787.png')}}" alt="Salle de réception" />
					</div>
					<div class="gallery-item-content">
						<span class="gallery-item-tag">Prestation d'artiste</span>
						<h3>Lesky</h3>
						<p>Photo prise lors de la performance artistique</p>
					</div>
				</div>

				<div class="gallery-item">
					<div class="gallery-placeholder">
						<img src="{{asset('img/7B7A0618.png')}}" alt="Salle de réception" />
					</div>
					<div class="gallery-item-content">
						<span class="gallery-item-tag">Mots d'ouverture</span>
						<h3>Discours d'ouverture</h3>
						<p>Moments forts de la soirée d'inauguration</p>
					</div>
				</div>

				<div class="gallery-item">
					<div class="gallery-placeholder">
						<img src="{{asset('img/7B7A0864.png')}}" alt="Salle de réception" />
					</div>
					<div class="gallery-item-content">
						<span class="gallery-item-tag">Bal poussière</span>
						<h3>DJ --</h3>
						<p>Photo prise lors de l'animation du bal</p>
					</div>
				</div>

				<div class="gallery-item">
					<div class="gallery-placeholder">
                    <img src="{{asset('img/7B7A0665.png')}}" alt="Salle de réception" />
					</div>
					<div class="gallery-item-content">
						<span class="gallery-item-tag">Défilé</span>
						<h3>2e passage du délifé</h3>
						<p>Passage en tenue de soirée</p>
					</div>
				</div>
			</div>
		</section>

		<!-- Info Section -->
		<section id="info" class="info-section">
			<div class="container">
				<h2 class="section-title">
					Informations sur le <span class="golden-gradient">Gala 2025</span>
				</h2>

				<div class="section-description">
					<p>
						Une soirée exceptionnelle vous attend pour célébrer l'excellence de
						notre communauté IT dans une ambiance hollywoodienne prestigieuse.
					</p>
				</div>

				<div class="info-grid">
					<div class="info-card">
						<div class="info-card-header">
							<div class="info-card-title">
								<svg
									class="info-card-icon"
									fill="currentColor"
									viewBox="0 0 20 20"
								>
									<path
										d="M6 2a1 1 0 000 2h8a1 1 0 100-2H6zM3 6a3 3 0 013-3h8a3 3 0 013 3v8a3 3 0 01-3 3H6a3 3 0 01-3-3V6z"
									/>
								</svg>
								Date
							</div>
							<div class="info-card-subtitle">Quand?</div>
						</div>
						<div class="info-card-content">
							<p>13 Février 2025 - 19h00</p>
						</div>
					</div>

					<div class="info-card">
						<div class="info-card-header">
							<div class="info-card-title">
								<svg
									class="info-card-icon"
									fill="currentColor"
									viewBox="0 0 20 20"
								>
									<path
										d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
									/>
								</svg>
								Lieu
							</div>
							<div class="info-card-subtitle">Où?</div>
						</div>
						<div class="info-card-content">
							<p>Hotel Le Vaisseau</p>
						</div>
					</div>

					<div class="info-card">
						<div class="info-card-header">
							<div class="info-card-title">
								<svg
									class="info-card-icon"
									fill="currentColor"
									viewBox="0 0 20 20"
								>
									<path
										d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"
									/>
								</svg>
								Tickets
							</div>
							<div class="info-card-subtitle">Tarifs</div>
						</div>
						<div class="info-card-content">
							<p>Solo: 12 000 FCFA</p>
							<p>Duo: 22 000 FCFA</p>
							<p>Duo Vip: 30 000 FCFA</p>
						</div>
					</div>

					<div class="info-card">
						<div class="info-card-header">
							<div class="info-card-title">
								<svg
									class="info-card-icon"
									fill="currentColor"
									viewBox="0 0 20 20"
								>
									<path
										d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"
									/>
								</svg>
								Dress Code
							</div>
							<div class="info-card-subtitle">Comment s'habiller?</div>
						</div>
						<div class="info-card-content">
							<p>Tenue de soirée - Black & Gold</p>
						</div>
					</div>
				</div>

				<!-- Timeline -->
				<h3
					class="gold-text"
					style="
						font-size: 24px;
						font-weight: bold;
						text-align: center;
						margin-bottom: 48px;
					"
				>
					Programme d'Activités
				</h3>
				<div class="timeline">
					<div class="timeline-line"></div>

					<div class="timeline-item">
						<div class="timeline-dot">1</div>
						<div class="timeline-content">
							<div class="timeline-card">
								<h4>Grand Bilan de l’année</h4>
							</div>
						</div>
					</div>

					<div class="timeline-item">
						<div class="timeline-dot">2</div>
						<div class="timeline-content">
							<div class="timeline-card">
								<h4>Remise de prix (IT Awards)</h4>
							</div>
						</div>
					</div>

					<div class="timeline-item">
						<div class="timeline-dot">3</div>
						<div class="timeline-content">
							<div class="timeline-card">
								<h4>Défilé</h4>
							</div>
						</div>
					</div>

					<div class="timeline-item">
						<div class="timeline-dot">4</div>
						<div class="timeline-content">
							<div class="timeline-card">
								<h4>Nuit des couronnées</h4>
							</div>
						</div>
					</div>

					<div class="timeline-item">
						<div class="timeline-dot">5</div>
						<div class="timeline-content">
							<div class="timeline-card">
								<h4>Tombola, Quizz et mini jeux</h4>
							</div>
						</div>
					</div>
					<div class="timeline-item">
						<div class="timeline-dot">6</div>
						<div class="timeline-content">
							<div class="timeline-card">
								<h4>Prestation d’artiste</h4>
							</div>
						</div>
					</div>
					<div class="timeline-item">
						<div class="timeline-dot">7</div>
						<div class="timeline-content">
							<div class="timeline-card">
								<h4>Prestation de danse</h4>
							</div>
						</div>
					</div>
                    <div class="timeline-item">
						<div class="timeline-dot">8</div>
						<div class="timeline-content">
							<div class="timeline-card">
								<h4>Cérémonie des roses</h4>
							</div>
						</div>
					</div>
                    <div class="timeline-item">
						<div class="timeline-dot">9</div>
						<div class="timeline-content">
							<div class="timeline-card">
								<h4>La scène d’or : Concours de slam et de chant</h4>
							</div>
						</div>
					</div>
                    <div class="timeline-item">
						<div class="timeline-dot">10</div>
						<div class="timeline-content">
							<div class="timeline-card">
								<h4>Bal poussière</h4>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Awards Section -->
		<section id="awards" class="awards-section">
			<div class="decorative-elements">
				<div class="floating-circle circle-1"></div>
				<div class="floating-circle circle-2"></div>
				<div class="floating-circle circle-3"></div>
			</div>

			<div class="container">
				<h1 class="title">
					Catégories des <span class="highlight">IT Awards</span>
				</h1>
				<p class="subtitle">
					Découvrez les différentes catégories pour lesquelles vous pourrez
					voter lors de cette édition.
				</p>

				<div class="awards-grid">
					<div class="award-card card-animation adjusted">
						<h3 class="award-title">Meilleur(e) Président(e) de promotion</h3>
						<p class="award-description">
							Récompense un(e) président(e) de promotion pour son leadership, sa
							capacité à fédérer et son engagement envers ses camarades.
						</p>
					</div>

					<div class="award-card card-animation adjusted">
						<h3 class="award-title">Meilleure promotion</h3>
						<p class="award-description">
							Récompense la promotion ayant le plus brillé par son esprit
							d’équipe, ses projets collectifs et son implication dans la vie
							estudiantine.
						</p>
					</div>

					<div class="award-card card-animation adjusted">
						<h3 class="award-title">Meilleur Club</h3>
						<p class="award-description">
							Récompense le club qui s’est distingué par son dynamisme, ses
							activités marquantes et son impact positif sur dans la vie
							estudiantine.
						</p>
					</div>

					<div class="award-card card-animation adjusted">
						<h3 class="award-title">Meilleur projet étudiant de l'année</h3>
						<p class="award-description">
							Récompense le projet étudiant le plus innovant, ambitieux et
							porteur de valeur pour l’école ou la société.
						</p>
					</div>

					<div class="award-card card-animation adjusted">
						<h3 class="award-title">Meilleur Fanneur par Promotion</h3>
						<p class="award-description">
							Récompense l’étudiant reconnu pour son assiduité, sa rigueur et
							son investissement exceptionnel dans les révisions et le travail
							personnel.
						</p>
					</div>

					<div class="award-card card-animation adjusted">
						<h3 class="award-title">Meilleur Duo</h3>
						<p class="award-description">
							Récompense deux étudiants dont la complicité, la collaboration ou
							l’amitié a inspiré toute une promotion.
						</p>
					</div>

					<div class="award-card card-animation adjusted">
						<h3 class="award-title">Le Plus Sociable</h3>
						<p class="award-description">
							Récompense l’étudiant le plus accessible, rassembleur et apprécié
							pour sa capacité à créer du lien au sein des étudiants.
						</p>
					</div>

					<div class="award-card card-animation adjusted">
						<h3 class="award-title">Meilleur Footballeur</h3>
						<p class="award-description">
							Récompense l’étudiant s’étant distingué sur le terrain par son
							talent, son esprit d’équipe et ses performances sportives en
							football.
						</p>
					</div>

					<div class="award-card card-animation adjusted">
						<h3 class="award-title">Meilleur Basketteur</h3>
						<p class="award-description">
							Récompense l’étudiant s’étant illustré par ses compétences et son
							engagement lors des compétitions de basketball.
						</p>
					</div>

					<div class="award-card card-animation adjusted">
						<h3 class="award-title">Meilleur Bout-en-train (Badeur)</h3>
						<p class="award-description">
							Récompense l’étudiant dont l’humour, la bonne humeur et la
							capacité à détendre l’atmosphère ont illuminé la vie estudiantine.
						</p>
					</div>
				</div>
			</div>
		</section>
		<script>
			// Smooth scrolling for navigation links
			document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
				anchor.addEventListener("click", function (e) {
					e.preventDefault();
					const target = document.querySelector(this.getAttribute("href"));
					if (target) {
						target.scrollIntoView({
							behavior: "smooth",
							block: "start",
						});
					}
				});
			});

			// Header background on scroll
			window.addEventListener("scroll", () => {
				const header = document.querySelector(".header");
				if (window.scrollY > 100) {
					header.style.background = "rgba(0, 0, 0, 0.95)";
				} else {
					header.style.background = "rgba(0, 0, 0, 0.9)";
				}
			});

			// Intersection Observer for animations
			const observerOptions = {
				threshold: 0.1,
				rootMargin: "0px 0px -50px 0px",
			};

			const observer = new IntersectionObserver((entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						entry.target.style.opacity = "1";
						entry.target.style.transform = "translateY(0)";
					}
				});
			}, observerOptions);

			document.addEventListener("DOMContentLoaded", () => {
				// Animate gallery items, info cards, and award cards
				document
					.querySelectorAll(".gallery-item, .info-card, .award-card")
					.forEach((item, index) => {
						item.style.opacity = "0";
						item.style.transform = "translateY(30px)";
						item.style.transition = "opacity 0.6s ease, transform 0.6s ease";
						item.style.transitionDelay = `${index * 0.1}s`;
						observer.observe(item);
					});

				// Parallax effect for floating elements
				window.addEventListener("mousemove", (e) => {
					const circles = document.querySelectorAll(".floating-circle");
					const x = e.clientX / window.innerWidth;
					const y = e.clientY / window.innerHeight;

					circles.forEach((circle, index) => {
						const speed = (index + 1) * 0.5;
						const xPos = (x - 0.5) * speed * 20;
						const yPos = (y - 0.5) * speed * 20;
						circle.style.transform = `translate(${xPos}px, ${yPos}px)`;
					});
				});

				// Hover effects for buttons
				document.querySelectorAll(".btn").forEach((btn) => {
					btn.addEventListener("mouseenter", function () {
						this.style.transform = "translateY(-3px) scale(1.05)";
					});
					btn.addEventListener("mouseleave", function () {
						this.style.transform = "translateY(0) scale(1)";
					});
				});

				// Click effect on award cards
				document.querySelectorAll(".award-card").forEach((card) => {
					card.addEventListener("click", () => {
						card.style.transform = "scale(0.98) translateY(-8px)";
						setTimeout(() => {
							card.style.transform = "translateY(-8px)";
						}, 150);
					});
				});
			});

			// Optional typewriter effect
			function typeWriter(element, text, speed = 100) {
				let i = 0;
				element.innerHTML = "";
				function type() {
					if (i < text.length) {
						element.innerHTML += text.charAt(i);
						i++;
						setTimeout(type, speed);
					}
				}
				type();
			}
		</script>
	</body>
</html>
