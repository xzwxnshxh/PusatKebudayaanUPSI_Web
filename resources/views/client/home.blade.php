@extends('client.layout')

@section('content')
@php
    $posterCollection = collect($posters ?? []);
    $announcementCollection = collect($announcements ?? []);
@endphp

<div class="page home-page">
    <section class="hero hero-cultural" style="background-image: linear-gradient(90deg, rgba(3,17,38,.94) 0%, rgba(7,30,61,.83) 40%, rgba(7,30,61,.32) 100%), url('{{ asset('client/images/culture_bg.png') }}');">
        <div class="hero-pattern"></div>
        <div class="hero-content">
            <div class="hero-badge">PUSAT KEBUDAYAAN UPSI</div>
            <h2>Tempahan barangan kebudayaan secara digital.</h2>
            <p>Semak poster dan hebahan terkini, lihat kategori barangan, pantau temu janji, peringatan pemulangan dan amaran pemulangan segera dalam satu paparan yang kemas.</p>
            <div class="hero-actions">
                <a href="{{ route('client.items') }}" class="btn btn-primary">Lihat Barangan <span>→</span></a>
                <a href="{{ route('client.status') }}" class="btn btn-secondary">Semak Status <span>→</span></a>
            </div>
        </div>

        <div class="hero-culture-frame">
            <img src="{{ asset('client/images/culture_bg.png') }}" alt="Imej kebudayaan" onerror="this.style.display='none'; this.parentElement.classList.add('no-image');">
            <div class="hero-culture-fallback">
                <span>Warisan</span>
                <strong>Kebudayaan</strong>
            </div>
        </div>
    </section>

    <section class="section poster-announcement-section">
        <div class="home-panel poster-panel">
            <div class="panel-head">
                <span class="panel-icon">🖼️</span>
                <div>
                    <h2>Poster Terkini</h2>
                    <p>Auto slide mengikut poster yang dimuat naik oleh admin.</p>
                </div>
            </div>

            <div class="poster-frame poster-slider" data-poster-slider>
                @forelse($posterCollection as $index => $poster)
                    @php
                        $posterPath = $poster->image_path ?? $poster->image_url ?? $poster->path ?? '';
                    @endphp

                    @if($posterPath)
                        <div class="poster-slide {{ $index === 0 ? 'active' : '' }}">
                            <img src="{{ $helpers->helperImageUrl($posterPath) }}" alt="Poster {{ $index + 1 }}">
                        </div>
                    @endif
                @empty
                    <div class="empty-box poster-empty">
                        Poster akan dipaparkan selepas admin memuat naik.
                    </div>
                @endforelse

                @if($posterCollection->count() > 1)
                    <div class="poster-dots" data-poster-dots>
                        @foreach($posterCollection as $index => $poster)
                            <button type="button" class="poster-dot {{ $index === 0 ? 'active' : '' }}" data-poster-dot="{{ $index }}" aria-label="Poster {{ $index + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="home-panel announcement-panel">
            <div class="panel-head">
                <span class="panel-icon gold">📣</span>
                <div>
                    <h2>Hebahan</h2>
                    <p>Hebahan rasmi daripada admin.</p>
                </div>
            </div>

            <div class="announcement-list">
                @forelse($announcementCollection as $announcement)
                    <div class="announcement-message">{{ $announcement->message ?? '-' }}</div>
                @empty
                    <div class="empty-box">Hebahan daripada admin akan dipaparkan di sini.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <h2>Kategori Sewaan</h2>
                <p>Pilih kategori utama untuk melihat barangan yang tersedia.</p>
            </div>
            <a class="btn btn-outline" href="{{ route('client.items') }}">Lihat semua</a>
        </div>

        <div class="grid grid-2">
            <a href="{{ route('client.items', ['category' => 'pakaian']) }}" class="category-card">
                <div class="icon-square">🧥</div>
                <h3>Pakaian &<br>Aksesori<br>Kebudayaan</h3>
            </a>
            <a href="{{ route('client.items', ['category' => 'muzik']) }}" class="category-card">
                <div class="icon-square">♪</div>
                <h3>Peralatan Muzik<br>Moden /<br>Tradisional</h3>
            </a>
        </div>
    </section>

    <section class="section grid grid-2">
        <div class="card table-card">
            <div class="table-title">
                <div class="icon-square">📅</div>
                <h3>Status Temu Janji</h3>
            </div>

            @if($statusAppointments->isEmpty())
                <div class="empty-box">Tiada temu janji Pending atau Confirmed buat masa ini.</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Tarikh Temu Janji</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($statusAppointments->take(3) as $appointment)
                                @php $status = $helpers->helperDisplayStatus($appointment); @endphp
                                <tr>
                                    <td><strong>{{ $helpers->helperItemNames($appointment) }}</strong></td>
                                    <td>{{ $helpers->helperPickupDate($appointment) }}</td>
                                    <td><span class="badge {{ strtolower(str_replace(' ', '-', $status)) }}">{{ $status }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card table-card return-card">
            <div class="table-title">
                <div class="icon-square">ℹ️</div>
                <h3>Peringatan Pemulangan Barangan</h3>
            </div>

            @if($returnReminderAppointments->isEmpty())
                <div class="empty-box">Tiada barangan yang perlu dipulangkan buat masa ini.</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Tarikh Pulang</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($returnReminderAppointments->take(3) as $appointment)
                                @php $status = $helpers->helperDisplayStatus($appointment); @endphp
                                <tr>
                                    <td><strong>{{ $helpers->helperItemNames($appointment) }}</strong></td>
                                    <td>{{ $helpers->helperReturnDate($appointment) }}</td>
                                    <td><span class="badge {{ strtolower(str_replace(' ', '-', $status)) }}">{{ $status }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>

    <section class="section warning-card">
        <div class="table-title">
            <div class="icon-square danger">⚠️</div>
            <h3>Amaran Pemulangan Barangan SEGERA</h3>
        </div>

        @if(empty($warningRows))
            <div class="empty-box safe-warning">
                Tiada amaran pemulangan segera buat masa ini.
            </div>
        @else
            <div class="warning-note">
                <strong>Sila pulangkan barangan dengan segera mengikut tarikh pemulangan yang telah ditetapkan.</strong>
                <br><br>
                Nota: Jika berlaku kehilangan/kerosakan peralatan yang digunakan, kos ganti rugi akan berdasarkan kos pembelian atau harga terkini (mana yang lebih tinggi).
                <br><br>
                Jika tidak menjelaskan kos ganti rugi dalam masa yang telah ditetapkan, Universiti berhak untuk membuat potongan gaji (staf)/ menahan skrol pengajian (pelajar).
            </div>

            <div class="table-wrap warning-table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Barangan</th>
                            <th>Kuantiti</th>
                            <th>Amaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($warningRows as $row)
                            <tr>
                                <td><strong>{{ $row['name'] ?? 'Barangan' }}</strong></td>
                                <td>{{ $row['quantity'] ?? '-' }}</td>
                                <td><span class="badge urgent">SEGERA</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const slider = document.querySelector('[data-poster-slider]');
        if (!slider) return;

        const slides = Array.from(slider.querySelectorAll('.poster-slide'));
        const dots = Array.from(slider.querySelectorAll('[data-poster-dot]'));

        if (slides.length <= 1) return;

        let currentIndex = 0;

        function showPoster(index) {
            currentIndex = index;

            slides.forEach((slide, slideIndex) => {
                slide.classList.toggle('active', slideIndex === currentIndex);
            });

            dots.forEach((dot, dotIndex) => {
                dot.classList.toggle('active', dotIndex === currentIndex);
            });
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', function () {
                showPoster(index);
            });
        });

        setInterval(function () {
            const nextIndex = (currentIndex + 1) % slides.length;
            showPoster(nextIndex);
        }, 4000);
    });
</script>
@endpush
