<div>
    <section>
        <span class="badge">Showcase / Project</span>

        <h1 class="page-title">
            Daftar Project
        </h1>

        <p class="subtitle">
            Halaman ini menampilkan daftar project yang pernah atau sedang dibuat. Status dan progress project dapat diperbarui secara dinamis melalui admin panel Filament.
        </p>
    </section>

    <section class="section">
        <div class="card">
            <div class="filter-row">
                <input
                    type="text"
                    class="form-control"
                    placeholder="Cari project..."
                    wire:model.live.debounce.350ms="search"
                >

                <select
                    class="form-control"
                    wire:model.live="status"
                >
                    <option value="">Semua Status</option>
                    <option value="planning">Planning</option>
                    <option value="in_progress">In Progress</option>
                    <option value="testing">Testing</option>
                    <option value="completed">Completed</option>
                </select>

                <button
                    type="button"
                    class="btn btn-outline"
                    wire:click="resetFilter"
                >
                    Reset
                </button>
            </div>

            <div class="grid grid-3">
                @forelse ($projects as $project)
                    <article class="card project-card" style="box-shadow: none;">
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

                        <h2 class="project-title">
                            {{ $project->title }}
                        </h2>

                        <p class="project-desc">
                            {{ $project->short_description }}
                        </p>

                        <div class="tag-list">
                            @foreach (($project->tech_stack ?? []) as $stack)
                                <span class="tag">
                                    {{ $stack }}
                                </span>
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
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <h3>Project tidak ditemukan</h3>
                        <p class="text-muted">
                            Coba ubah kata kunci pencarian atau reset filter.
                        </p>
                    </div>
                @endforelse
            </div>

            <div class="pagination-wrapper">
                {{ $projects->links() }}
            </div>
        </div>
    </section>
</div>