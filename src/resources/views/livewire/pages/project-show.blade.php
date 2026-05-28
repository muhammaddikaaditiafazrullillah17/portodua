<div>
    <style>
        .diagram-wrapper {
            display: grid;
            gap: 24px;
            margin-top: 24px;
        }

        .flowchart {
            display: grid;
            gap: 16px;
        }

        .flow-row {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            align-items: stretch;
        }

        .flow-box {
            position: relative;
            padding: 18px;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: rgba(2, 6, 23, 0.72);
            min-height: 126px;
        }

        .flow-box h4 {
            margin: 0 0 8px;
            font-size: 16px;
            color: var(--text-main);
        }

        .flow-box p {
            margin: 0;
            color: var(--text-muted);
            font-size: 14px;
        }

        .flow-number {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 30px;
            height: 30px;
            margin-bottom: 12px;
            border-radius: 999px;
            background: var(--primary);
            color: #082f49;
            font-weight: 900;
        }

        .flow-arrow {
            display: flex;
            justify-content: center;
            color: var(--primary);
            font-size: 24px;
            font-weight: 900;
        }

        .erd-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .entity-card {
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            background: rgba(2, 6, 23, 0.72);
        }

        .entity-title {
            padding: 12px 16px;
            background: rgba(56, 189, 248, 0.12);
            border-bottom: 1px solid var(--border);
            color: var(--primary);
            font-weight: 900;
        }

        .entity-body {
            padding: 14px 16px;
            display: grid;
            gap: 8px;
        }

        .entity-field {
            color: var(--text-muted);
            font-size: 14px;
        }

        .entity-field strong {
            color: var(--text-main);
        }

        .relation-note {
            padding: 16px;
            border: 1px dashed var(--border);
            border-radius: 18px;
            color: var(--text-muted);
            background: rgba(15, 23, 42, 0.65);
        }

        @media (max-width: 900px) {
            .flow-row,
            .erd-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section>
        <a
            href="{{ route('projects.index') }}"
            class="btn btn-outline"
        >
            Kembali ke Project
        </a>

        <div class="btn-group" style="margin-top: 24px;">
            <span class="badge">
                {{ $project->status_label }}
            </span>

            @if ($project->is_final_project)
                <span class="badge badge-soft">
                    Project Akhir
                </span>
            @endif
        </div>

        <h1 class="page-title">
            {{ $project->title }}
        </h1>

        <p class="subtitle">
            {{ $project->short_description }}
        </p>
    </section>

    <section class="section grid grid-2">
        <article class="card">
            <h2 style="margin-top: 0;">
                Deskripsi Project
            </h2>

            <div class="article-content">
                @if ($project->description)
                    {!! $project->description !!}
                @else
                    <p>Belum ada deskripsi project.</p>
                @endif
            </div>
        </article>

        <aside class="card">
            <h2 style="margin-top: 0;">
                Progress Project
            </h2>

            <div class="skill-item">
                <div class="skill-top">
                    <strong>Status</strong>
                    <span>{{ $project->status_label }}</span>
                </div>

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

            <div class="info-list">
                <div class="info-item">
                    <span class="info-label">Tanggal Mulai</span>
                    <p class="info-value">
                        {{ $project->started_at?->format('d M Y') ?? '-' }}
                    </p>
                </div>

                <div class="info-item">
                    <span class="info-label">Tanggal Selesai</span>
                    <p class="info-value">
                        {{ $project->completed_at?->format('d M Y') ?? '-' }}
                    </p>
                </div>

                <div class="info-item">
                    <span class="info-label">Kategori</span>
                    <p class="info-value">
                        {{ $project->is_final_project ? 'Project Akhir' : 'Portfolio Project' }}
                    </p>
                </div>
            </div>
        </aside>
    </section>

    <section class="section grid grid-2">
        <div class="card">
            <h2 style="margin-top: 0;">
                Tech Stack
            </h2>

            <div class="tag-list">
                @forelse (($project->tech_stack ?? []) as $stack)
                    <span class="tag">
                        {{ $stack }}
                    </span>
                @empty
                    <span class="text-muted">
                        Belum ada data tech stack.
                    </span>
                @endforelse
            </div>
        </div>

        <div class="card">
            <h2 style="margin-top: 0;">
                Link Project
            </h2>

            <div class="btn-group">
                @if ($project->repository_url)
                    <a
                        href="{{ $project->repository_url }}"
                        class="btn"
                        target="_blank"
                    >
                        Repository
                    </a>
                @endif

                @if ($project->demo_url)
                    <a
                        href="{{ $project->demo_url }}"
                        class="btn btn-outline"
                        target="_blank"
                    >
                        Demo
                    </a>
                @endif

                @if ($project->report_file_url)
                    <a
                        href="{{ $project->report_file_url }}"
                        class="btn btn-outline"
                        target="_blank"
                    >
                        Laporan PDF
                    </a>
                @endif

                @if (! $project->repository_url && ! $project->demo_url && ! $project->report_file_url)
                    <p class="text-muted">
                        Belum ada link repository, demo, atau laporan.
                    </p>
                @endif
            </div>
        </div>
    </section>

    @if ($project->is_final_project)
        <section class="section">
            <div class="card">
                <span class="badge">Laporan Awal Project Akhir</span>

                <h2 class="section-title" style="margin-top: 16px;">
                    Detail Laporan Awal
                </h2>

                <p class="text-muted">
                    Bagian ini bersifat dinamis. Konten utama dapat diperbarui melalui menu Projects di admin panel Filament.
                </p>

                <div class="grid grid-2" style="margin-top: 24px;">
                    <article class="card" style="box-shadow: none;">
                        <h3 style="margin-top: 0;">
                            Analisis Masalah
                        </h3>

                        <div class="article-content">
                            @if ($project->problem_analysis)
                                {!! $project->problem_analysis !!}
                            @else
                                <p>
                                    Belum ada analisis masalah.
                                </p>
                            @endif
                        </div>
                    </article>

                    <article class="card" style="box-shadow: none;">
                        <h3 style="margin-top: 0;">
                            Kebutuhan Sistem
                        </h3>

                        <div class="article-content">
                            @if ($project->system_requirements)
                                {!! $project->system_requirements !!}
                            @else
                                <p>
                                    Belum ada kebutuhan sistem.
                                </p>
                            @endif
                        </div>
                    </article>

                    <article class="card" style="box-shadow: none;">
                        <h3 style="margin-top: 0;">
                            Arsitektur & Tech Stack
                        </h3>

                        <div class="article-content">
                            @if ($project->architecture_explanation)
                                {!! $project->architecture_explanation !!}
                            @else
                                <p>
                                    Project menggunakan Laravel dengan konsep MVC, Livewire dan Blade untuk frontend, Filament v3 untuk admin panel, MariaDB sebagai database, serta Docker sebagai environment development.
                                </p>
                            @endif
                        </div>
                    </article>

                    <article class="card" style="box-shadow: none;">
                        <h3 style="margin-top: 0;">
                            Penjelasan Diagram
                        </h3>

                        <div class="article-content">
                            @if ($project->diagram_description)
                                {!! $project->diagram_description !!}
                            @else
                                <p>
                                    Diagram sistem menjelaskan alur admin mengakses panel, mengelola data, menyimpan data ke database, lalu data ditampilkan kembali ke halaman website.
                                </p>
                            @endif
                        </div>

                        @if ($project->diagram_url)
                            <div style="margin-top: 18px;">
                                <img
                                    src="{{ $project->diagram_url }}"
                                    alt="Diagram {{ $project->title }}"
                                    style="width: 100%; border-radius: 16px; border: 1px solid var(--border);"
                                >
                            </div>
                        @endif
                    </article>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="card">
                <span class="badge">Flowchart Sistem</span>

                <h2 class="section-title" style="margin-top: 16px;">
                    Alur Kerja SIMANIS
                </h2>

                <p class="text-muted">
                    Flowchart ini dibuat langsung menggunakan Blade dan CSS, sehingga tidak perlu upload gambar diagram manual.
                </p>

                <div class="diagram-wrapper">
                    <div class="flowchart">
                        <div class="flow-row">
                            <div class="flow-box">
                                <span class="flow-number">1</span>
                                <h4>Admin Login</h4>
                                <p>
                                    Admin masuk ke panel menggunakan akun yang sudah memiliki role dan permission.
                                </p>
                            </div>

                            <div class="flow-box">
                                <span class="flow-number">2</span>
                                <h4>Akses Dashboard</h4>
                                <p>
                                    Admin melihat ringkasan data project, skill, personal info, dan pesan contact.
                                </p>
                            </div>

                            <div class="flow-box">
                                <span class="flow-number">3</span>
                                <h4>Kelola Data</h4>
                                <p>
                                    Admin melakukan CRUD data melalui resource Filament.
                                </p>
                            </div>

                            <div class="flow-box">
                                <span class="flow-number">4</span>
                                <h4>Simpan Database</h4>
                                <p>
                                    Data tersimpan ke MariaDB melalui model dan migration Laravel.
                                </p>
                            </div>
                        </div>

                        <div class="flow-arrow">
                            ↓
                        </div>

                        <div class="flow-row">
                            <div class="flow-box">
                                <span class="flow-number">5</span>
                                <h4>Frontend Membaca Data</h4>
                                <p>
                                    Livewire mengambil data dari model untuk ditampilkan ke halaman portfolio.
                                </p>
                            </div>

                            <div class="flow-box">
                                <span class="flow-number">6</span>
                                <h4>Pengunjung Melihat Project</h4>
                                <p>
                                    Pengunjung melihat profil, skill, project, dan laporan awal project akhir.
                                </p>
                            </div>

                            <div class="flow-box">
                                <span class="flow-number">7</span>
                                <h4>Kirim Contact</h4>
                                <p>
                                    Pengunjung mengirim pesan melalui form contact yang tersimpan ke database.
                                </p>
                            </div>

                            <div class="flow-box">
                                <span class="flow-number">8</span>
                                <h4>Admin Membaca Pesan</h4>
                                <p>
                                    Pesan masuk dikelola melalui menu Contact Messages di Filament.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="card">
                <span class="badge">ERD Sederhana</span>

                <h2 class="section-title" style="margin-top: 16px;">
                    Rancangan Entity Relationship
                </h2>

                <p class="text-muted">
                    ERD sederhana ini menggambarkan tabel utama yang digunakan dalam website portfolio dan project akhir.
                </p>

                <div class="diagram-wrapper">
                    <div class="erd-grid">
                        <div class="entity-card">
                            <div class="entity-title">
                                users
                            </div>

                            <div class="entity-body">
                                <div class="entity-field"><strong>id</strong> bigint PK</div>
                                <div class="entity-field">name varchar</div>
                                <div class="entity-field">email varchar unique</div>
                                <div class="entity-field">password varchar</div>
                                <div class="entity-field">timestamps</div>
                            </div>
                        </div>

                        <div class="entity-card">
                            <div class="entity-title">
                                personal_infos
                            </div>

                            <div class="entity-body">
                                <div class="entity-field"><strong>id</strong> bigint PK</div>
                                <div class="entity-field">name varchar</div>
                                <div class="entity-field">title varchar</div>
                                <div class="entity-field">bio text</div>
                                <div class="entity-field">email varchar</div>
                                <div class="entity-field">phone varchar</div>
                                <div class="entity-field">location varchar</div>
                            </div>
                        </div>

                        <div class="entity-card">
                            <div class="entity-title">
                                skills
                            </div>

                            <div class="entity-body">
                                <div class="entity-field"><strong>id</strong> bigint PK</div>
                                <div class="entity-field">name varchar</div>
                                <div class="entity-field">category varchar</div>
                                <div class="entity-field">level tinyint</div>
                                <div class="entity-field">sort_order integer</div>
                                <div class="entity-field">is_active boolean</div>
                            </div>
                        </div>

                        <div class="entity-card">
                            <div class="entity-title">
                                projects
                            </div>

                            <div class="entity-body">
                                <div class="entity-field"><strong>id</strong> bigint PK</div>
                                <div class="entity-field">title varchar</div>
                                <div class="entity-field">slug varchar unique</div>
                                <div class="entity-field">description longtext</div>
                                <div class="entity-field">tech_stack json</div>
                                <div class="entity-field">status varchar</div>
                                <div class="entity-field">progress_percent tinyint</div>
                                <div class="entity-field">is_final_project boolean</div>
                            </div>
                        </div>

                        <div class="entity-card">
                            <div class="entity-title">
                                contact_messages
                            </div>

                            <div class="entity-body">
                                <div class="entity-field"><strong>id</strong> bigint PK</div>
                                <div class="entity-field">name varchar</div>
                                <div class="entity-field">email varchar</div>
                                <div class="entity-field">subject varchar</div>
                                <div class="entity-field">message longtext</div>
                                <div class="entity-field">is_read boolean</div>
                                <div class="entity-field">read_at timestamp</div>
                            </div>
                        </div>

                        <div class="entity-card">
                            <div class="entity-title">
                                roles & permissions
                            </div>

                            <div class="entity-body">
                                <div class="entity-field"><strong>id</strong> bigint PK</div>
                                <div class="entity-field">name varchar</div>
                                <div class="entity-field">guard_name varchar</div>
                                <div class="entity-field">model_has_roles pivot</div>
                                <div class="entity-field">role_has_permissions pivot</div>
                            </div>
                        </div>
                    </div>

                    <div class="relation-note">
                        <strong>Relasi utama:</strong>
                        user memiliki role melalui package Spatie Permission.
                        Project, skill, personal info, dan contact message dikelola oleh admin melalui Filament.
                        Data project ditampilkan ke frontend menggunakan Livewire dan Blade.
                    </div>
                </div>
            </div>
        </section>
    @endif
</div>