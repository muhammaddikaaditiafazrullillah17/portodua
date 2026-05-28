<div>
    <section class="hero">
        <div>
            <span class="badge">Laravel Portfolio Website</span>

            <h1 class="title">
                {{ $profile?->name ?? 'Nama Kamu' }}
            </h1>

            <p class="subtitle">
                {{ $profile?->title ?? 'Laravel Developer | Filament v3 | Livewire' }}
            </p>

            <p class="text-muted">
                {{ $profile?->bio ?? 'Website portfolio personal berbasis Laravel, Livewire, Blade, Filament v3, MariaDB, dan Docker.' }}
            </p>

            <div class="btn-group" style="margin-top: 26px;">
                <a href="{{ route('projects.index') }}" class="btn">
                    Lihat Project
                </a>

                <a href="{{ route('contact') }}" class="btn btn-outline">
                    Hubungi Saya
                </a>
            </div>
        </div>

        <div class="card hero-card">
            <span class="badge badge-soft">Profil Singkat</span>

            <div class="info-list">
                <div class="info-item">
                    <span class="info-label">Email</span>
                    <p class="info-value">{{ $profile?->email ?? '-' }}</p>
                </div>

                <div class="info-item">
                    <span class="info-label">Lokasi</span>
                    <p class="info-value">{{ $profile?->location ?? '-' }}</p>
                </div>

                <div class="info-item">
                    <span class="info-label">Role</span>
                    <p class="info-value">{{ $profile?->title ?? '-' }}</p>
                </div>
            </div>

            <div class="btn-group" style="margin-top: 24px;">
                @if ($profile?->github_url)
                    <a
                        href="{{ $profile->github_url }}"
                        class="btn btn-outline"
                        target="_blank"
                    >
                        GitHub
                    </a>
                @endif

                @if ($profile?->linkedin_url)
                    <a
                        href="{{ $profile->linkedin_url }}"
                        class="btn btn-outline"
                        target="_blank"
                    >
                        LinkedIn
                    </a>
                @endif
            </div>
        </div>
    </section>

    @if ($finalProject)
        <section class="section">
            <div class="card">
                <div class="section-header" style="margin-bottom: 0;">
                    <div>
                        <span class="badge">Project Akhir</span>

                        <h2 class="section-title" style="margin-top: 14px;">
                            {{ $finalProject->title }}
                        </h2>

                        <p class="section-desc">
                            {{ $finalProject->short_description }}
                        </p>
                    </div>

                    <a
                        href="{{ route('projects.show', $finalProject) }}"
                        class="btn"
                    >
                        Detail Project Akhir
                    </a>
                </div>

                <div class="skill-item" style="margin-top: 24px;">
                    <div class="skill-top">
                        <strong>Status: {{ $finalProject->status_label }}</strong>
                        <span>{{ $finalProject->progress_percent }}%</span>
                    </div>

                    <div class="progress">
                        <div
                            class="progress-bar"
                            style="width: {{ $finalProject->progress_percent }}%;"
                        ></div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="section-header">
            <div>
                <h2 class="section-title">Stack Keahlian</h2>
                <p class="section-desc">
                    Teknologi yang digunakan dalam pengembangan website portfolio dan project.
                </p>
            </div>
        </div>

        <div class="grid grid-3">
            @forelse ($skills as $category => $items)
                <div class="card">
                    <h3 style="margin-top: 0;">
                        {{ $category }}
                    </h3>

                    <div class="skill-list">
                        @foreach ($items as $skill)
                            <div class="skill-item">
                                <div class="skill-top">
                                    <strong>{{ $skill->name }}</strong>
                                    <span>{{ $skill->level }}%</span>
                                </div>

                                <div class="progress">
                                    <div
                                        class="progress-bar"
                                        style="width: {{ $skill->level }}%;"
                                    ></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="card empty-state">
                    <h3>Belum ada data skill</h3>
                    <p class="text-muted">
                        Silakan tambahkan data skill dari admin panel.
                    </p>
                </div>
            @endforelse
        </div>
    </section>

    <section class="section">
        <div class="section-header">
            <div>
                <h2 class="section-title">Project Unggulan</h2>
                <p class="section-desc">
                    Beberapa project yang pernah atau sedang dibuat.
                </p>
            </div>

            <a href="{{ route('projects.index') }}" class="btn btn-outline">
                Semua Project
            </a>
        </div>

        <div class="grid grid-3">
            @forelse ($featuredProjects as $project)
                <article class="card project-card">
                    <div class="btn-group">
                        <span class="badge">
                            {{ $project->status_label }}
                        </span>

                        @if ($project->is_final_project)
                            <span class="badge badge-soft">
                                Project Akhir
                            </span>
                        @endif
                    </div>

                    <h3 class="project-title">
                        {{ $project->title }}
                    </h3>

                    <p class="project-desc">
                        {{ $project->short_description }}
                    </p>

                    <div class="tag-list">
                        @foreach (($project->tech_stack ?? []) as $stack)
                            <span class="tag">{{ $stack }}</span>
                        @endforeach
                    </div>

                    <div class="skill-item mt-auto">
                        <div class="skill-top">
                            <strong>Progress</strong>
                            <span>{{ $project->progress_percent }}%</span>
                        </div>

                        <div class="progress">
                            <div
                                class="progress-bar"
                                style="width: {{ $project->progress_percent }}%;"
                            ></div>
                        </div>
                    </div>

                    <a
                        href="{{ route('projects.show', $project) }}"
                        class="btn btn-outline"
                    >
                        Lihat Detail
                    </a>
                </article>
            @empty
                <div class="card empty-state">
                    <h3>Belum ada project unggulan</h3>
                    <p class="text-muted">
                        Aktifkan field featured dari admin panel.
                    </p>
                </div>
            @endforelse
        </div>
    </section>
</div>