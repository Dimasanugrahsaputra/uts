@php
    $fullName = $profile?->full_name
        ?: $profile?->name
        ?: 'Dimas Anugrah Saputra';

    $displayName = $profile?->display_name
        ?: $profile?->name
        ?: 'Dimas';

    $logoText = $profile?->logo_text
        ?: $displayName;

    $role = $profile?->role
        ?: 'Mahasiswa';

    $headline = $profile?->headline
        ?: 'UI/UX Designer';

    $shortBio = $profile?->short_bio
        ?: $profile?->bio
        ?: 'Saya adalah mahasiswa yang memiliki ketertarikan pada pengembangan aplikasi web.';

    $about = $profile?->about
        ?: $profile?->bio
        ?: $shortBio;
@endphp

<div class="portfolio-page">
    <style>
        :root {
            --background: #020617;
            --background-soft: #071025;
            --card: rgba(15, 23, 42, 0.78);
            --card-solid: #0f172a;
            --border: #243147;
            --border-light: #334155;
            --text: #f8fafc;
            --muted: #94a3b8;
            --cyan: #22d3ee;
            --cyan-light: #67e8f9;
            --blue: #3b82f6;
            --purple: #8b5cf6;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family:
                Inter,
                ui-sans-serif,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        textarea {
            font: inherit;
        }

        img {
            display: block;
            max-width: 100%;
        }

        .portfolio-page {
            min-height: 100vh;
            overflow-x: hidden;
            background:
                radial-gradient(
                    circle at 80% 15%,
                    rgba(34, 211, 238, 0.08),
                    transparent 28%
                ),
                var(--background);
        }

        .container {
            width: min(1180px, calc(100% - 40px));
            margin-inline: auto;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 50;
            border-bottom: 1px solid rgba(51, 65, 85, 0.55);
            background: rgba(2, 6, 23, 0.93);
            backdrop-filter: blur(18px);
        }

        .navbar-inner {
            min-height: 84px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .brand {
            font-size: 29px;
            font-weight: 900;
            letter-spacing: -0.04em;
        }

        .brand-accent {
            color: var(--cyan);
        }

        .navigation {
            display: flex;
            align-items: center;
            gap: 34px;
        }

        .navigation a {
            color: #cbd5e1;
            font-size: 15px;
            font-weight: 700;
            transition: color 180ms ease;
        }

        .navigation a:hover {
            color: var(--cyan);
        }

        section {
            scroll-margin-top: 84px;
        }

        .hero {
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background:
                radial-gradient(
                    circle at 74% 44%,
                    rgba(34, 211, 238, 0.14),
                    transparent 28%
                ),
                radial-gradient(
                    circle at 18% 78%,
                    rgba(59, 130, 246, 0.14),
                    transparent 32%
                );
        }

        .hero-inner {
            position: relative;
            min-height: calc(100vh - 84px);
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(330px, 0.85fr);
            align-items: center;
            gap: 70px;
            padding-block: 72px;
        }

        .headline-badge {
            display: inline-flex;
            align-items: center;
            min-height: 46px;
            padding: 0 20px;
            border: 1px solid rgba(34, 211, 238, 0.48);
            border-radius: 999px;
            background: rgba(34, 211, 238, 0.05);
            color: var(--cyan-light);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.34em;
            text-transform: uppercase;
        }

        .hero-title {
            max-width: 720px;
            margin: 32px 0 0;
            color: var(--text);
            font-size: clamp(54px, 6.2vw, 88px);
            font-weight: 900;
            line-height: 1.06;
            letter-spacing: -0.055em;
        }

        .hero-title-accent {
            display: block;
            color: var(--cyan);
        }

        .hero-headline {
            max-width: 660px;
            margin: 26px 0 0;
            color: var(--cyan-light);
            font-size: 24px;
            font-weight: 800;
            line-height: 1.5;
        }

        .hero-description {
            max-width: 660px;
            margin: 14px 0 0;
            color: #cbd5e1;
            font-size: 18px;
            line-height: 1.8;
        }

        .button-group {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 34px;
        }

        .button {
            min-height: 56px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 30px;
            border: 1px solid transparent;
            border-radius: 14px;
            font-weight: 800;
            transition:
                transform 180ms ease,
                border-color 180ms ease,
                background 180ms ease;
        }

        .button:hover {
            transform: translateY(-2px);
        }

        .button-primary {
            background: var(--cyan);
            color: #020617;
            box-shadow: 0 14px 35px rgba(34, 211, 238, 0.2);
        }

        .button-primary:hover {
            background: var(--cyan-light);
        }

        .button-secondary {
            border-color: var(--border-light);
            background: rgba(15, 23, 42, 0.42);
            color: var(--text);
        }

        .button-secondary:hover {
            border-color: var(--cyan);
            color: var(--cyan);
        }

        .social-list {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .social-link,
        .social-label {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            padding: 0 16px;
            border: 1px solid var(--border);
            border-radius: 999px;
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 700;
            transition:
                color 180ms ease,
                border-color 180ms ease;
        }

        .social-link:hover {
            border-color: var(--cyan);
            color: var(--cyan);
        }

        .hero-image-column {
            display: flex;
            justify-content: flex-end;
        }

        .avatar-frame {
            position: relative;
            width: min(100%, 390px);
            aspect-ratio: 4 / 5;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 9px solid var(--cyan);
            border-right-color: var(--blue);
            border-bottom-color: var(--purple);
            border-radius: 42px;
            background:
                linear-gradient(
                    145deg,
                    rgba(15, 23, 42, 1),
                    rgba(7, 16, 37, 1)
                );
            box-shadow:
                0 0 80px rgba(34, 211, 238, 0.2),
                0 30px 80px rgba(0, 0, 0, 0.3);
        }

        .avatar-image {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            object-position: center;
        }

        .avatar-initial {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--cyan);
            font-size: 112px;
            font-weight: 900;
        }

        .content-section {
            padding-block: 100px;
        }

        .content-section-alt {
            border-top: 1px solid rgba(51, 65, 85, 0.55);
            border-bottom: 1px solid rgba(51, 65, 85, 0.55);
            background: rgba(7, 16, 37, 0.62);
        }

        .section-label {
            margin: 0;
            color: var(--cyan);
            font-size: 13px;
            font-weight: 900;
            letter-spacing: 0.3em;
            text-transform: uppercase;
        }

        .section-title {
            margin: 14px 0 0;
            font-size: clamp(36px, 5vw, 52px);
            font-weight: 900;
            line-height: 1.16;
            letter-spacing: -0.04em;
        }

        .section-description {
            max-width: 820px;
            margin: 24px 0 0;
            color: #cbd5e1;
            font-size: 18px;
            line-height: 1.9;
            white-space: pre-line;
        }

        .section-header {
            margin-bottom: 48px;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        .card {
            height: 100%;
            padding: 28px;
            border: 1px solid var(--border);
            border-radius: 22px;
            background: var(--card);
            box-shadow: 0 18px 50px rgba(0, 0, 0, 0.14);
            transition:
                transform 180ms ease,
                border-color 180ms ease;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: rgba(34, 211, 238, 0.6);
        }

        .card-title {
            margin: 0;
            font-size: 23px;
            font-weight: 850;
        }

        .card-description {
            margin: 16px 0 0;
            color: var(--muted);
            line-height: 1.75;
        }

        .skill-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .skill-percentage {
            color: var(--cyan);
            font-size: 18px;
            font-weight: 900;
        }

        .progress-track {
            width: 100%;
            height: 10px;
            margin-top: 24px;
            overflow: hidden;
            border-radius: 999px;
            background: #1e293b;
        }

        .progress-value {
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(
                90deg,
                var(--cyan),
                var(--blue),
                var(--purple)
            );
        }

        .project-card {
            display: flex;
            flex-direction: column;
        }

        .project-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            border-radius: 15px;
            background: rgba(34, 211, 238, 0.1);
            color: var(--cyan);
            font-size: 25px;
            font-weight: 900;
        }

        .project-description {
            flex: 1;
        }

        .project-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 26px;
        }

        .small-button {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 17px;
            border: 1px solid var(--border-light);
            border-radius: 10px;
            color: var(--text);
            font-size: 14px;
            font-weight: 800;
            transition:
                color 180ms ease,
                border-color 180ms ease,
                background 180ms ease;
        }

        .small-button-primary {
            border-color: var(--cyan);
            background: var(--cyan);
            color: #020617;
        }

        .small-button:hover {
            border-color: var(--cyan);
            color: var(--cyan);
        }

        .small-button-primary:hover {
            color: #020617;
            background: var(--cyan-light);
        }

        .progress-list {
            display: grid;
            gap: 22px;
        }

        .progress-card {
            padding: 30px;
            border: 1px solid var(--border);
            border-radius: 22px;
            background: var(--card);
        }

        .progress-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
        }

        .progress-card-title {
            margin: 0;
            font-size: 22px;
            font-weight: 850;
        }

        .status {
            display: inline-flex;
            margin-top: 9px;
            color: var(--cyan);
            font-size: 14px;
            font-weight: 800;
        }

        .progress-number {
            flex-shrink: 0;
            color: var(--cyan);
            font-size: 27px;
            font-weight: 900;
        }

        .empty-state {
            padding: 50px 24px;
            border: 1px dashed var(--border-light);
            border-radius: 22px;
            color: var(--muted);
            text-align: center;
        }

        .contact-box {
            padding: 56px;
            overflow: hidden;
            border: 1px solid rgba(34, 211, 238, 0.3);
            border-radius: 30px;
            background:
                radial-gradient(
                    circle at 90% 10%,
                    rgba(59, 130, 246, 0.14),
                    transparent 30%
                ),
                linear-gradient(
                    135deg,
                    rgba(34, 211, 238, 0.1),
                    rgba(59, 130, 246, 0.04)
                );
        }

        .footer {
            padding-block: 34px;
            border-top: 1px solid rgba(51, 65, 85, 0.55);
            color: #64748b;
            text-align: center;
            font-size: 14px;
        }

        @media (max-width: 980px) {
            .hero-inner {
                grid-template-columns: 1fr;
                gap: 60px;
            }

            .hero-image-column {
                justify-content: center;
            }

            .card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 740px) {
            .container {
                width: min(100% - 28px, 1180px);
            }

            .navbar-inner {
                min-height: 72px;
            }

            .brand {
                font-size: 24px;
            }

            .navigation {
                display: none;
            }

            .hero-inner {
                min-height: auto;
                padding-block: 62px;
            }

            .headline-badge {
                font-size: 11px;
                letter-spacing: 0.22em;
            }

            .hero-title {
                font-size: clamp(45px, 14vw, 64px);
            }

            .hero-headline {
                font-size: 20px;
            }

            .hero-description {
                font-size: 16px;
            }

            .button {
                width: 100%;
            }

            .avatar-frame {
                width: min(100%, 340px);
            }

            .content-section {
                padding-block: 76px;
            }

            .card-grid {
                grid-template-columns: 1fr;
            }

            .contact-box {
                padding: 34px 24px;
            }

            .progress-card-header {
                flex-direction: column;
            }
        }
    </style>

    <header class="navbar">
        <div class="container navbar-inner">
            <a href="#home" class="brand">
                {{ $logoText }}
                <span class="brand-accent">Portfolio</span>
            </a>

            <nav class="navigation">
                <a href="#about">About</a>
                <a href="#skills">Skills</a>
                <a href="#projects">Projects</a>
                <a href="#progress">Progress</a>
                <a href="#contact">Contact</a>
            </nav>
        </div>
    </header>

    <main>
        <section id="home" class="hero">
            <div class="container hero-inner">
                <div>
                    <span class="headline-badge">
                        {{ $role }}
                    </span>

                    <h1 class="hero-title">
                        Hi, I'm
                        <span class="hero-title-accent">
                            {{ $fullName }}
                        </span>
                    </h1>

                    <p class="hero-headline">
                        {{ $headline }}
                    </p>

                    <p class="hero-description">
                        {{ $shortBio }}
                    </p>

                    <div class="button-group">
                        <a href="#projects" class="button button-primary">
                            View Projects
                        </a>

                        <a href="#contact" class="button button-secondary">
                            Contact Me
                        </a>
                    </div>

                    <div class="social-list">
                        @if (filled($profile?->github_url))
                            <a
                                href="{{ $profile->github_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="social-link"
                            >
                                GitHub
                            </a>
                        @endif

                        @if (filled($profile?->instagram_url))
                            <a
                                href="{{ $profile->instagram_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="social-link"
                            >
                                Instagram
                            </a>
                        @endif

                        @if (filled($profile?->email))
                            <a
                                href="mailto:{{ $profile->email }}"
                                class="social-link"
                            >
                                {{ $profile->email }}
                            </a>
                        @endif

                        @if (filled($profile?->phone))
                            <a
                                href="tel:{{ preg_replace('/[^0-9+]/', '', $profile->phone) }}"
                                class="social-link"
                            >
                                {{ $profile->phone }}
                            </a>
                        @endif

                        @if (filled($profile?->location))
                            <span class="social-label">
                                {{ $profile->location }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="hero-image-column">
                    <div class="avatar-frame">
                        @if (filled($avatarUrl))
                            <img
                                src="{{ $avatarUrl }}"
                                alt="{{ $fullName }}"
                                class="avatar-image"
                            >
                        @else
                            <span class="avatar-initial">
                                {{ $profileInitial }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="content-section content-section-alt">
            <div class="container">
                <p class="section-label">
                    About Me
                </p>

                <h2 class="section-title">
                    Tentang {{ $displayName }}
                </h2>

                <p class="section-description">
                    {{ $about }}
                </p>
            </div>
        </section>

        <section id="skills" class="content-section">
            <div class="container">
                <div class="section-header">
                    <p class="section-label">
                        My Skills
                    </p>

                    <h2 class="section-title">
                        Skills & Expertise
                    </h2>
                </div>

                @if ($skills->isNotEmpty())
                    <div class="card-grid">
                        @foreach ($skills as $skill)
                            @php
                                $skillName = $skill->title
                                    ?: $skill->name
                                    ?: 'Skill';

                                $skillLevel = min(
                                    max((int) ($skill->level ?? 0), 0),
                                    100
                                );
                            @endphp

                            <article class="card">
                                <div class="skill-heading">
                                    <h3 class="card-title">
                                        {{ $skillName }}
                                    </h3>

                                    @if ($skillLevel > 0)
                                        <span class="skill-percentage">
                                            {{ $skillLevel }}%
                                        </span>
                                    @endif
                                </div>

                                @if (filled($skill->description))
                                    <p class="card-description">
                                        {{ $skill->description }}
                                    </p>
                                @endif

                                @if ($skillLevel > 0)
                                    <div class="progress-track">
                                        <div
                                            class="progress-value"
                                            style="width: {{ $skillLevel }}%"
                                        ></div>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        Data skill belum tersedia.
                    </div>
                @endif
            </div>
        </section>

        <section id="projects" class="content-section content-section-alt">
            <div class="container">
                <div class="section-header">
                    <p class="section-label">
                        My Projects
                    </p>

                    <h2 class="section-title">
                        Featured Projects
                    </h2>
                </div>

                @if ($projects->isNotEmpty())
                    <div class="card-grid">
                        @foreach ($projects as $project)
                            @php
                                $projectTitle = $project->title
                                    ?: $project->name
                                    ?: 'Project';

                                $projectUrl = $project->url
                                    ?: $project->link;

                                $repositoryUrl = $project->github_url
                                    ?: $project->repository_url;
                            @endphp

                            <article class="card project-card">
                                <div class="project-icon">
                                    {{ strtoupper(substr($projectTitle, 0, 1)) }}
                                </div>

                                <h3 class="card-title">
                                    {{ $projectTitle }}
                                </h3>

                                <p class="card-description project-description">
                                    {{ $project->description ?: 'Deskripsi project belum tersedia.' }}
                                </p>

                                <div class="project-actions">
                                    @if (filled($projectUrl) && $projectUrl !== '#')
                                        <a
                                            href="{{ $projectUrl }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="small-button small-button-primary"
                                        >
                                            Live Demo
                                        </a>
                                    @endif

                                    @if (filled($repositoryUrl))
                                        <a
                                            href="{{ $repositoryUrl }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="small-button"
                                        >
                                            Repository
                                        </a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        Data project belum tersedia.
                    </div>
                @endif
            </div>
        </section>

        <section id="progress" class="content-section">
            <div class="container">
                <div class="section-header">
                    <p class="section-label">
                        Project Progress
                    </p>

                    <h2 class="section-title">
                        Current Progress
                    </h2>
                </div>

                @if ($projectProgresses->isNotEmpty())
                    <div class="progress-list">
                        @foreach ($projectProgresses as $item)
                            @php
                                $progressTitle = $item->title
                                    ?: $item->name
                                    ?: 'Project';

                                $percentage = min(
                                    max(
                                        (int) (
                                            $item->percentage
                                            ?? $item->progress
                                            ?? 0
                                        ),
                                        0
                                    ),
                                    100
                                );
                            @endphp

                            <article class="progress-card">
                                <div class="progress-card-header">
                                    <div>
                                        <h3 class="progress-card-title">
                                            {{ $progressTitle }}
                                        </h3>

                                        @if (filled($item->status))
                                            <span class="status">
                                                {{ $item->status }}
                                            </span>
                                        @endif
                                    </div>

                                    <span class="progress-number">
                                        {{ $percentage }}%
                                    </span>
                                </div>

                                @if (filled($item->description))
                                    <p class="card-description">
                                        {{ $item->description }}
                                    </p>
                                @endif

                                <div class="progress-track">
                                    <div
                                        class="progress-value"
                                        style="width: {{ $percentage }}%"
                                    ></div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        Data progress belum tersedia.
                    </div>
                @endif
            </div>
        </section>

        <section id="contact" class="content-section content-section-alt">
            <div class="container">
                <div class="contact-box">
                    <p class="section-label">
                        Contact
                    </p>

                    <h2 class="section-title">
                        Mari bekerja sama
                    </h2>

                    <p class="section-description">
                        Hubungi saya melalui email, WhatsApp, atau media sosial.
                    </p>

                    <div class="button-group">
                        @if (filled($profile?->email))
                            <a
                                href="mailto:{{ $profile->email }}"
                                class="button button-primary"
                            >
                                {{ $profile->email }}
                            </a>
                        @endif

                        @if (filled($whatsappNumber))
                            <a
                                href="https://wa.me/{{ $whatsappNumber }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="button button-secondary"
                            >
                                WhatsApp
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            © {{ now()->year }} {{ $fullName }}. All rights reserved.
        </div>
    </footer>
</div>