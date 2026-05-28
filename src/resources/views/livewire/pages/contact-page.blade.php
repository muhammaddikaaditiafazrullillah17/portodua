<div>
    <section>
        <span class="badge">Contact</span>

        <h1 class="page-title">
            Hubungi Saya
        </h1>

        <p class="subtitle">
            Form ini terhubung ke database. Setiap pesan yang dikirim akan masuk ke tabel contact_messages dan dapat dikelola melalui admin panel Filament.
        </p>
    </section>

    <section class="section grid grid-2">
        <div class="card">
            <h2 style="margin-top: 0;">
                Kirim Pesan
            </h2>

            @if (session('success'))
                <div
                    class="alert-success"
                    style="margin-bottom: 18px;"
                >
                    {{ session('success') }}
                </div>
            @endif

            <form
                wire:submit="submit"
                class="form-grid"
            >
                <div class="form-group">
                    <label
                        for="name"
                        class="form-label"
                    >
                        Nama
                    </label>

                    <input
                        id="name"
                        type="text"
                        class="form-control"
                        wire:model="name"
                        placeholder="Masukkan nama lengkap"
                    >

                    @error('name')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label
                        for="email"
                        class="form-label"
                    >
                        Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        class="form-control"
                        wire:model="email"
                        placeholder="nama@email.com"
                    >

                    @error('email')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label
                        for="subject"
                        class="form-label"
                    >
                        Subjek
                    </label>

                    <input
                        id="subject"
                        type="text"
                        class="form-control"
                        wire:model="subject"
                        placeholder="Subjek pesan"
                    >

                    @error('subject')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label
                        for="message"
                        class="form-label"
                    >
                        Pesan
                    </label>

                    <textarea
                        id="message"
                        class="form-control"
                        wire:model="message"
                        placeholder="Tulis pesan..."
                    ></textarea>

                    @error('message')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="btn"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove>
                        Kirim Pesan
                    </span>

                    <span wire:loading>
                        Mengirim...
                    </span>
                </button>
            </form>
        </div>

        <aside class="card">
            <h2 style="margin-top: 0;">
                Informasi Kontak
            </h2>

            <div class="info-list">
                <div class="info-item">
                    <span class="info-label">Nama</span>
                    <p class="info-value">
                        {{ $profile?->name ?? 'Nama Kamu' }}
                    </p>
                </div>

                <div class="info-item">
                    <span class="info-label">Email</span>
                    <p class="info-value">
                        {{ $profile?->email ?? '-' }}
                    </p>
                </div>

                <div class="info-item">
                    <span class="info-label">Telepon</span>
                    <p class="info-value">
                        {{ $profile?->phone ?? '-' }}
                    </p>
                </div>

                <div class="info-item">
                    <span class="info-label">Lokasi</span>
                    <p class="info-value">
                        {{ $profile?->location ?? '-' }}
                    </p>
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

            <div style="margin-top: 28px;">
                <span class="badge badge-soft">
                    Admin Panel
                </span>

                <p class="text-muted">
                    Pesan yang masuk bisa dilihat melalui menu Contact Messages di Filament.
                </p>

                <a
                    href="/admin/contact-messages"
                    class="btn btn-outline"
                    target="_blank"
                >
                    Buka Contact Messages
                </a>
            </div>
        </aside>
    </section>
</div>