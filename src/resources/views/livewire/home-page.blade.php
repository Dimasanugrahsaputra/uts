<div>
    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #020617;
            color: #f8fafc;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: min(1180px, 90%);
            margin: 0 auto;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(2, 6, 23, 0.9);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(148, 163, 184, 0.14);
        }

        .navbar-inner {
            height: 86px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 30px;
            font-weight: 900;
            color: #ffffff;
            letter-spacing: 0.5px;
        }

        .nav-menu {
            display: flex;
            gap: 32px;
            color: #cbd5e1;
            font-size: 16px;
            font-weight: 700;
        }

        .nav-menu a:hover {
            color: #22d3ee;
        }

        .hero {
            min-height: calc(100vh - 86px);
            display: flex;
            align-items: center;
            background:
                radial-gradient(circle at 78% 55%, rgba(34, 211, 238, 0.14), transparent 30%),
                radial-gradient(circle at 20% 80%, rgba(59, 130, 246, 0.16), transparent 35%),
                #020617;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            align-items: center;
            gap: 70px;
            padding: 90px 0;
        }

        .badge {
            display: inline-flex;
            padding: 12px 20px;
            border: 1px solid rgba(34, 211, 238, 0.4);
            border-radius: 999px;
            background: rgba(34, 211, 238, 0.08);
            color: #67e8f9;
            font-weight: 900;
            letter-spacing: 5px;
            text-transform: uppercase;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .hero h1 {
            font-size: clamp(52px, 7vw, 90px);
            line-height: 1.05;
            margin: 0 0 26px;
            color: #ffffff;
        }

        .hero h1 span {
            color: #22d3ee;
        }

        .hero-description {
            color: #dbeafe;
            font-size: 22px;
            line-height: 1.8;
            max-width: 760px;
            margin-bottom: 38px;
        }

        .hero-buttons {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
        }

        .btn-primary,
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 58px;
            padding: 0 30px;
            border-radius: 16px;
            font-size: 17px;
            font-weight: 900;
            transition: 0.2s;
        }

        .btn-primary {
            background: #22d3ee;
            color: #020617;
            box-shadow: 0 18px 50px rgba(34, 211, 238, 0.22);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            background: #67e8f9;
        }

        .btn-secondary {
            border: 1px solid rgba(148, 163, 184, 0.28);
            color: #ffffff;
            background: rgba(15, 23, 42, 0.35);
        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            border-color: #22d3ee;
            color: #22d3ee;
        }

        .social-links {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 28px;
        }

        .social-links a,
        .social-links span {
            padding: 10px 16px;
            border-radius: 999px;
            color: #cbd5e1;
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(148, 163, 184, 0.18);
            font-size: 14px;
            font-weight: 700;
        }

        .social-links a:hover {
            color: #020617;
            background: #22d3ee;
        }

        .profile-wrapper {
            display: flex;
            justify-content: center;
        }

        .profile-card {
            width: 370px;
            height: 460px;
            padding: 10px;
            border-radius: 34px;
            background: linear-gradient(145deg, #22d3ee, #2563eb, #7c3aed);
            box-shadow: 0 30px 90px rgba(34, 211, 238, 0.2);
        }

        .profile-inner {
            width: 100%;
            height: 100%;
            border-radius: 28px;
            overflow: hidden;
            background: #0f172a;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .profile-inner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .profile-placeholder {
            width: 100%;
            height: 100%;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 120px;
            font-weight: 900;
            color: #22d3ee;
            background: linear-gradient(145deg, #0f172a, #020617);
        }

        .section {
            padding: 110px 0;
        }

        .section-title {
            margin-bottom: 50px;
        }

        .section-subtitle {
            color: #22d3ee;
            font-size: 15px;
            font-weight: 900;
            letter-spacing: 6px;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .section-title h2 {
            font-size: clamp(34px, 4vw, 54px);
            margin: 0;
            color: #ffffff;
        }

        .about-box {
            padding: 34px;
            border-radius: 28px;
            background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(148, 163, 184, 0.16);
            color: #cbd5e1;
            font-size: 20px;
            line-height: 1.8;
        }

        .profile-detail {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-top: 24px;
        }

        .profile-detail-item {
            padding: 18px;
            border-radius: 18px;
            background: rgba(2, 6, 23, 0.5);
            border: 1px solid rgba(148, 163, 184, 0.14);
        }

        .profile-detail-item strong {
            display: block;
            color: #22d3ee;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .profile-detail-item span,
        .profile-detail-item a {
            color: #e2e8f0;
            word-break: break-word;
        }

        .profile-detail-item a:hover {
            color: #22d3ee;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .card {
            padding: 30px;
            border-radius: 26px;
            background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(148, 163, 184, 0.16);
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-6px);
            border-color: rgba(34, 211, 238, 0.55);
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.22);
        }

        .card h3 {
            font-size: 25px;
            margin: 0 0 16px;
            color: #ffffff;
        }

        .card p {
            color: #cbd5e1;
            font-size: 17px;
            line-height: 1.75;
            margin: 0;
        }

        .project-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .project-card {
            min-height: 280px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .project-link {
            margin-top: 26px;
            display: inline-flex;
            width: fit-content;
            padding: 14px 24px;
            border-radius: 14px;
            border: 1px solid rgba(148, 163, 184, 0.25);
            font-weight: 900;
            color: #ffffff;
        }

        .project-link:hover {
            color: #020617;
            background: #22d3ee;
            border-color: #22d3ee;
        }

        .progress-item {
            margin-bottom: 28px;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 12px;
            font-weight: 900;
            color: #ffffff;
            font-size: 18px;
        }

        .progress-bar {
            height: 14px;
            border-radius: 999px;
            background: #1e293b;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #22d3ee, #2563eb);
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 28px;
        }

        .contact-info {
            padding: 34px;
            border-radius: 28px;
            background: linear-gradient(145deg, rgba(34, 211, 238, 0.16), rgba(37, 99, 235, 0.1));
            border: 1px solid rgba(34, 211, 238, 0.2);
        }

        .contact-info h3 {
            font-size: 32px;
            margin: 0 0 16px;
        }

        .contact-info p {
            color: #cbd5e1;
            font-size: 18px;
            line-height: 1.8;
        }

        .form-card {
            padding: 34px;
            border-radius: 28px;
            background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(148, 163, 184, 0.16);
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-weight: 900;
            color: #e2e8f0;
        }

        .form-control {
            width: 100%;
            border: 1px solid rgba(148, 163, 184, 0.22);
            background: #020617;
            color: #ffffff;
            border-radius: 15px;
            padding: 16px 18px;
            font-size: 16px;
            outline: none;
        }

        .form-control:focus {
            border-color: #22d3ee;
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .error {
            color: #fb7185;
            font-size: 14px;
            margin-top: 7px;
        }

        .success-alert {
            padding: 16px 18px;
            border-radius: 16px;
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.25);
            color: #86efac;
            margin-bottom: 18px;
            font-weight: 700;
        }

        .footer {
            padding: 34px 0;
            border-top: 1px solid rgba(148, 163, 184, 0.14);
            color: #94a3b8;
            text-align: center;
        }

        @media (max-width: 980px) {
            .hero-grid,
            .contact-grid {
                grid-template-columns: 1fr;
            }

            .hero-grid {
                text-align: center;
            }

            .hero-buttons,
            .social-links {
                justify-content: center;
            }

            .profile-card {
                width: 300px;
                height: 370px;
            }

            .grid,
            .project-grid,
            .profile-detail {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .navbar-inner {
                height: auto;
                padding: 22px 0;
                align-items: flex-start;
                flex-direction: column;
                gap: 18px;
            }

            .nav-menu {
                gap: 16px;
                flex-wrap: wrap;
                font-size: 14px;
            }

            .hero {
                min-height: auto;
            }

            .hero-grid {
                padding: 70px 0;
            }
        }
    </style>

    <header class="navbar">
        <div class="container navbar-inner">
            <a href="#home" class="logo">Dimas Portfolio</a>

            <nav class="nav-menu">
                <a href="#about">About</a>
                <a href="#skills">Skills</a>
                <a href="#projects">Projects</a>
                <a href="#progress">Progress</a>
                <a href="#contact">Contact</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero" id="home">
            <div class="container hero-grid">
                <div>
                    <div class="badge">
                        {{ $profile?->headline ?? 'UI/UX Designer' }}
                    </div>

                    <h1>
                        Hi, I'm <span>{{ $profile?->full_name ?? 'Dimas Anugrah Saputra' }}</span>
                    </h1>

                    <p class="hero-description">
                        {{ $profile?->short_bio ?? 'Saya Adalah UI/UX' }}
                    </p>

                    <div class="hero-buttons">
                        <a href="#projects" class="btn-primary">View Projects</a>
                        <a href="#contact" class="btn-secondary">Contact Me</a>
                    </div>

                    <div class="social-links">
                        @if ($profile?->github_url)
                            <a href="{{ $profile->github_url }}" target="_blank">GitHub</a>
                        @endif

                        @if ($profile?->instagram_url)
                            <a href="{{ $profile->instagram_url }}" target="_blank">Instagram</a>
                        @endif

                        @if ($profile?->email)
                            <a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>
                        @endif

                        @if ($profile?->phone)
                            <a href="tel:{{ $profile->phone }}">{{ $profile->phone }}</a>
                        @endif

                        @if ($profile?->location)
                            <span>{{ $profile->location }}</span>
                        @endif
                    </div>
                </div>

                <div class="profile-wrapper">
                    <div class="profile-card">
                        <div class="profile-inner">
                            <img
                                src="{{ asset($profile?->avatar_path ?? 'images/profile.jpg') }}"
                                alt="Foto Profil Dimas"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >
                            <div class="profile-placeholder">D</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="about">
            <div class="container">
                <div class="section-title">
                    <div class="section-subtitle">About</div>
                    <h2>About Me</h2>
                </div>

                <div class="about-box">
                    {{ $profile?->about ?? 'Saya Adalah Mahasiswa Semester 4 Universitas Esa Unggul' }}

                    <div class="profile-detail">
                        <div class="profile-detail-item">
                            <strong>Email</strong>
                            <a href="mailto:{{ $profile?->email ?? 'mikoavrel@gmail.com' }}">
                                {{ $profile?->email ?? 'mikoavrel@gmail.com' }}
                            </a>
                        </div>

                        <div class="profile-detail-item">
                            <strong>No Telepon</strong>
                            <a href="tel:{{ $profile?->phone ?? '089501907751' }}">
                                {{ $profile?->phone ?? '089501907751' }}
                            </a>
                        </div>

                        <div class="profile-detail-item">
                            <strong>Lokasi</strong>
                            <span>{{ $profile?->location ?? 'Tangerang' }}</span>
                        </div>

                        <div class="profile-detail-item">
                            <strong>GitHub</strong>
                            <a href="{{ $profile?->github_url ?? 'https://github.com/Dimasanugrahsaputra' }}" target="_blank">
                                GitHub Profile
                            </a>
                        </div>

                        <div class="profile-detail-item">
                            <strong>Instagram</strong>
                            <a href="{{ $profile?->instagram_url ?? 'https://www.instagram.com/dmsangrhh' }}" target="_blank">
                                Instagram Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="skills">
            <div class="container">
                <div class="section-title">
                    <div class="section-subtitle">Skills</div>
                    <h2>My Skills</h2>
                </div>

                <div class="grid">
                    @forelse ($skills as $skill)
                        <div class="card">
                            <h3>{{ $skill->name }}</h3>
                            <p>{{ $skill->description }}</p>
                        </div>
                    @empty
                        <div class="card">
                            <h3>Belum ada skill</h3>
                            <p>Silakan isi data skill dari admin Filament.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="section" id="projects">
            <div class="container">
                <div class="section-title">
                    <div class="section-subtitle">Projects</div>
                    <h2>My Projects</h2>
                </div>

                <div class="grid project-grid">
                    @forelse ($projects as $project)
                        <div class="card project-card">
                            <div>
                                <h3>{{ $project->title }}</h3>
                                <p>{{ $project->description }}</p>
                            </div>

                            @if ($project->link)
                                <a href="{{ $project->link }}" target="_blank" class="project-link">
                                    View Project
                                </a>
                            @endif
                        </div>
                    @empty
                        <div class="card">
                            <h3>Belum ada project</h3>
                            <p>Silakan isi data project dari admin Filament.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="section" id="progress">
            <div class="container">
                <div class="section-title">
                    <div class="section-subtitle">Progress</div>
                    <h2>Project Progress</h2>
                </div>

                <div class="card">
                    @forelse ($progresses as $progress)
                        <div class="progress-item">
                            <div class="progress-header">
                                <span>{{ $progress->title }}</span>
                                <span>{{ $progress->percentage }}%</span>
                            </div>

                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $progress->percentage }}%"></div>
                            </div>

                            @if ($progress->description)
                                <p style="margin-top: 12px;">{{ $progress->description }}</p>
                            @endif
                        </div>
                    @empty
                        <p>Belum ada data progress. Silakan isi dari admin Filament.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="section" id="contact">
            <div class="container">
                <div class="section-title">
                    <div class="section-subtitle">Contact</div>
                    <h2>Contact Me</h2>
                </div>

                <div class="contact-grid">
                    <div class="contact-info">
                        <h3>Let's Work Together</h3>
                        <p>
                            Silakan kirim pesan melalui form ini. Data pesan akan masuk ke admin panel Filament
                            pada menu Contacts.
                        </p>

                        <p>
                            Email: {{ $profile?->email ?? 'mikoavrel@gmail.com' }}<br>
                            No Telepon: {{ $profile?->phone ?? '089501907751' }}<br>
                            Lokasi: {{ $profile?->location ?? 'Tangerang' }}
                        </p>
                    </div>

                    <div class="form-card">
                        @if (session()->has('success'))
                            <div class="success-alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form wire:submit.prevent="sendMessage">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control" wire:model="name" placeholder="Your Name">
                                @error('name')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control" wire:model="email" placeholder="Your Email">
                                @error('email')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Message</label>
                                <textarea class="form-control" wire:model="message" placeholder="Your Message"></textarea>
                                @error('message')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn-primary" style="border: none; cursor: pointer;">
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            © {{ date('Y') }} {{ $profile?->full_name ?? 'Dimas Anugrah Saputra' }}. All rights reserved.
        </div>
    </footer>
</div>
