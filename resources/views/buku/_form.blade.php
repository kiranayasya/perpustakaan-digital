<div class="row g-4">

    {{-- Kolom kiri: data buku + tombol --}}
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-4">
                    <i class="bi bi-info-circle text-brand me-2"></i>Informasi Buku
                </h2>

                {{-- Ringkasan error --}}
                <div class="alert alert-danger {{ $errors->any() ? '' : 'd-none' }}" data-summary role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span data-summary-text>@if ($errors->any())Ada {{ $errors->count() }} isian yang perlu diperbaiki.@endif</span>
                </div>

                <div class="mb-3">
                    <label for="kode_buku" class="form-label">Kode Buku <span class="req">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-upc"></i></span>
                        <input type="text" name="kode_buku" id="kode_buku"
                               class="form-control @error('kode_buku') is-invalid @enderror"
                               value="{{ old('kode_buku', $buku?->kode_buku) }}"
                               placeholder="Contoh: BK-009" maxlength="20" required
                               data-label="Kode buku" data-uppercase
                               data-pattern="^BK-\d{3,}$"
                               data-msg-pattern="Format kode buku harus BK- diikuti angka, contoh: BK-009.">
                    </div>
                    <div class="field-error" data-feedback-for="kode_buku">{{ $errors->first('kode_buku') }}</div>
                    <div class="form-text">Format: BK- diikuti angka, misalnya BK-009.</div>
                </div>

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul <span class="req">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-book"></i></span>
                        <input type="text" name="judul" id="judul"
                               class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul', $buku?->judul) }}"
                               placeholder="Judul lengkap buku"
                               minlength="3" maxlength="255" required
                               data-label="Judul">
                    </div>
                    <div class="field-error" data-feedback-for="judul">{{ $errors->first('judul') }}</div>
                    <div class="form-text">Minimal 3 karakter.</div>
                </div>

                <div class="mb-3">
                    <label for="penulis" class="form-label">Penulis <span class="req">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="penulis" id="penulis"
                               class="form-control @error('penulis') is-invalid @enderror"
                               value="{{ old('penulis', $buku?->penulis) }}"
                               placeholder="Nama penulis"
                               minlength="3" maxlength="255" required
                               data-label="Nama penulis"
                               data-pattern="^[\p{L}\s.'\-,]+$"
                               data-msg-pattern="Nama penulis hanya boleh berisi huruf, spasi, titik, koma, apostrof, dan tanda hubung.">
                    </div>
                    <div class="field-error" data-feedback-for="penulis">{{ $errors->first('penulis') }}</div>
                    <div class="form-text">Hanya huruf, tanpa angka.</div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="tahun_terbit" class="form-label">Tahun Terbit <span class="req">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                            <input type="number" name="tahun_terbit" id="tahun_terbit"
                                   class="form-control @error('tahun_terbit') is-invalid @enderror"
                                   value="{{ old('tahun_terbit', $buku?->tahun_terbit) }}"
                                   min="1000" max="{{ date('Y') }}" step="1" required
                                   data-label="Tahun terbit">
                        </div>
                        <div class="field-error" data-feedback-for="tahun_terbit">{{ $errors->first('tahun_terbit') }}</div>
                        <div class="form-text">1000 sampai {{ date('Y') }}.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="stok" class="form-label">Stok <span class="req">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-stack"></i></span>
                            <input type="number" name="stok" id="stok"
                                   class="form-control @error('stok') is-invalid @enderror"
                                   value="{{ old('stok', $buku?->stok ?? 0) }}"
                                   min="0" max="9999" step="1" required
                                   data-label="Stok">
                        </div>
                        <div class="field-error" data-feedback-for="stok">{{ $errors->first('stok') }}</div>
                        <div class="form-text">Bilangan bulat, 0 sampai 9999.</div>
                    </div>
                </div>
            </div>

            {{-- Tombol di dalam card --}}
            <div class="card-actions">
                <button type="submit" class="btn btn-primary" data-loading="Menyimpan...">
                    <i class="bi bi-check2-circle"></i> {{ $submitLabel }}
                </button>
                <a href="{{ route('buku.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-lg"></i> Batal
                </a>
            </div>
        </div>
    </div>

    {{-- Kolom kanan: cover (di HP tampil paling atas) --}}
    <div class="col-lg-4 order-first order-lg-last">
        <div class="card h-100 cover-card">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-4">
                    <i class="bi bi-image text-brand me-2"></i>Cover Buku
                </h2>

                <div class="cover-drop" id="coverPreview">
                    @if ($buku?->cover)
                        <img src="{{ asset('storage/' . $buku->cover) }}"
                             alt="Cover {{ $buku->judul }}" class="cover-preview-img">
                    @else
                        <div>
                            <i class="bi bi-cloud-arrow-up"></i>
                            <span class="small">Preview cover muncul di sini</span>
                        </div>
                    @endif
                </div>

                <input type="file" name="cover" id="cover" accept=".jpg,.jpeg,.png,.webp"
                       class="form-control @error('cover') is-invalid @enderror"
                       data-label="Cover" data-preview="coverPreview">
                <div class="field-error" data-feedback-for="cover">{{ $errors->first('cover') }}</div>
                <div class="form-text">
                    JPG, PNG, atau WEBP, maksimal 2MB.
                    @if ($buku?->cover) Kosongkan kalau cover nggak mau diganti. @endif
                </div>
            </div>
        </div>
    </div>

</div>