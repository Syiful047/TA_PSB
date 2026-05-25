<section class="gallery-section">
    <div class="container">

        <div class="section-title">
            <h2>Galeri Kegiatan</h2>
            <p>Momen berharga dan aktivitas santri di Pondok Pesantren Taman Baru</p>
        </div>

        <div class="gallery-grid">
            @forelse($galeri as $item)
                <div class="gallery-card">
                    <div class="gallery-image-box">
                        <div class="category-badge">Kegiatan</div>
                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->judul }}" loading="lazy">
                    </div>

                    <div class="gallery-content">
                        <h4 class="gallery-title">
                            {{ $item->judul }}
                        </h4>

                        <div class="gallery-desc-wrapper">
                            <p class="desc-text short">
                                {{ \Illuminate\Support\Str::limit($item->deskripsi, 85) }}
                            </p>

                            <p class="desc-text full" style="display: none;">
                                {{ $item->deskripsi }}
                            </p>

                            @if (strlen($item->deskripsi) > 85)
                                <button type="button" class="btn-read-more" onclick="toggleText(this)">
                                    <span>Selengkapnya</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-gallery">
                    <i class="fas fa-images"></i>
                    <p>Galeri sedang dalam proses pembaruan.</p>
                </div>
            @endforelse
        </div>

        @if ($galeri->hasPages())
            <div class="pagination-wrapper">
                <nav class="custom-pagination">

                    <div class="arrow-container">
                        @if ($galeri->onFirstPage())
                            <span class="arrow-btn disabled">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 19.5L8.25 12l7.5-7.5" />
                                </svg>
                            </span>
                        @else
                            <a href="{{ $galeri->previousPageUrl() }}" class="arrow-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 19.5L8.25 12l7.5-7.5" />
                                </svg>
                            </a>
                        @endif
                    </div>

                    <ul class="page-numbers-bar">
                        {{-- Ambil window susunan halaman secara aman --}}
                        @foreach ($galeri->render()->elements as $element)
                            {{-- Elemen Jeda Titik-titik (...) --}}
                            @if (is_string($element))
                                <li class="num-item ellipsis"><span>{{ $element }}</span></li>
                            @endif

                            {{-- Elemen Array Angka Halaman --}}
                            @if (is_array($element))
                                @foreach ($element as $page => $url)
                                    @if ($page == $galeri->currentPage())
                                        <li class="num-item active">
                                            <span class="num-link">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="num-item">
                                            <a href="{{ $url }}" class="num-link">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endforeach
                            @endif
                        @endforeach
                    </ul>

                    <div class="arrow-container">
                        @if ($galeri->hasMorePages())
                            <a href="{{ $galeri->nextPageUrl() }}" class="arrow-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                </svg>
                            </a>
                        @else
                            <span class="arrow-btn disabled">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                </svg>
                            </span>
                        @endif
                    </div>

                </nav>
            </div>
        @endif

    </div>
</section>
