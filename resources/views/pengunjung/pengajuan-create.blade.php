@extends('layouts.pengunjung')

@section('title', 'Ajukan Film Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-slate-400">
        <a href="{{ route('pengunjung.dashboard') }}" class="hover:text-[#003F85]">Dashboard</a>
        <span>/</span>
        <span class="text-[#2C2C33] font-semibold">Ajukan Film</span>
    </div>

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-extrabold text-[#2C2C33] tracking-tight">Formulir Pengajuan Klasifikasi Film (e-SIAS LSF)</h1>
        <p class="text-xs text-slate-500 mt-1">
            Mendukung unggahan materi film <b>10 KB – 25 GB</b> dengan durasi hingga <b>3 jam (03:00:00)</b> sesuai UU No. 33 Tahun 2009.
        </p>
    </div>

    @if($errors->any())
    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-[#C8282E] space-y-1">
        <p class="font-bold">Periksa kembali data pengajuan Anda:</p>
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Card Form --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs p-6 md:p-8">
        <form id="submissionForm" action="{{ route('pengunjung.ajukan.store') }}" method="POST" class="space-y-6">
            @csrf

            <input type="hidden" name="uploaded_file_name" id="uploadedFileName" value="{{ old('uploaded_file_name') }}">
            <input type="hidden" name="uploaded_file_size" id="uploadedFileSize" value="{{ old('uploaded_file_size') }}">
            <input type="hidden" name="uploaded_storage_path" id="uploadedStoragePath" value="{{ old('uploaded_storage_path') }}">
            <input type="hidden" name="uploaded_sha256" id="uploadedSha256" value="{{ old('uploaded_sha256') }}">

            {{-- Judul & Perusahaan --}}
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Judul Film <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           placeholder="Contoh: Lembayung Nusantara"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Perusahaan / Rumah Produksi <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="organization" value="{{ old('organization', auth()->user()->organization) }}" required
                           placeholder="Contoh: PT. Produksi Film Nusantara"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                </div>
            </div>

            {{-- Produser/Sutradara, Tahun, Negara, Bahasa --}}
            <div class="grid md:grid-cols-4 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Produser / Sutradara</label>
                    <input type="text" name="producer_director" value="{{ old('producer_director') }}" placeholder="Nama Produser / Sutradara"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tahun Produksi</label>
                    <input type="number" name="production_year" value="{{ old('production_year', date('Y')) }}" min="1900" max="2100"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Bahasa Utama</label>
                    <input type="text" name="language" value="{{ old('language', 'Indonesia') }}"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">
                </div>
            </div>

            {{-- Medium, Genre, Negara Asal --}}
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Medium Penayangan <span class="text-red-500">*</span>
                    </label>
                    <select name="medium" required class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">
                        <option value="Layar Lebar" {{ old('medium') === 'Layar Lebar' ? 'selected' : '' }}>Layar Lebar (Bioskop)</option>
                        <option value="Televisi" {{ old('medium') === 'Televisi' ? 'selected' : '' }}>Televisi (TV Siaran)</option>
                        <option value="JTI" {{ old('medium') === 'JTI' ? 'selected' : '' }}>JTI (Streaming / OTT)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Genre Film <span class="text-red-500">*</span>
                    </label>
                    <select name="genre" required class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">
                        @foreach(['Drama', 'Action', 'Horror', 'Comedy', 'Romance', 'Animasi', 'Dokumenter', 'Thriller', 'Lainnya'] as $g)
                        <option value="{{ $g }}" {{ old('genre') === $g ? 'selected' : '' }}>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Negara Asal</label>
                    <input type="text" name="origin_country" value="{{ old('origin_country', 'Indonesia') }}"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">
                </div>
            </div>

            {{-- Spesifikasi Teknis Format & Durasi hingga 3 Jam --}}
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Durasi Film (JJ:MM:DD · Maks 03:00:00) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="duration" id="durationField" value="{{ old('duration', '01:45:00') }}" required
                           pattern="^\d{1,2}:\d{2}:\d{2}$" placeholder="02:30:00"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Format Berkas <span class="text-red-500">*</span>
                    </label>
                    <select name="format" id="formatField" required class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">
                        @foreach(['MP4', 'MKV', 'MOV', 'AVI', 'WEBM', 'M4V', 'MXF'] as $fmt)
                        <option value="{{ $fmt }}" {{ old('format') === $fmt ? 'selected' : '' }}>{{ $fmt }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Resolusi Video</label>
                    <select name="resolution" class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">
                        <option value="1920x1080 FHD">1920x1080 FHD</option>
                        <option value="3840x2160 4K UHD">3840x2160 4K UHD</option>
                        <option value="4096x2160 DCI 4K">4096x2160 DCI 4K</option>
                        <option value="1280x720 HD">1280x720 HD</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Codec Video</label>
                    <select name="video_codec" class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">
                        <option value="H.264 / AVC">H.264 / AVC</option>
                        <option value="H.265 / HEVC">H.265 / HEVC</option>
                        <option value="Apple ProRes 422">Apple ProRes 422</option>
                        <option value="VP9 / AV1">VP9 / AV1</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Audio Codec</label>
                    <select name="audio_codec" class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">
                        <option value="AAC 48kHz Stereo">AAC 48kHz Stereo</option>
                        <option value="Dolby Digital AC3 5.1">Dolby Digital AC3 5.1</option>
                        <option value="PCM 24-bit">PCM 24-bit</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Frame Rate</label>
                    <select name="frame_rate" class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">
                        <option value="24 fps">24 fps (Sinema)</option>
                        <option value="25 fps">25 fps (PAL TV)</option>
                        <option value="30 fps">30 fps</option>
                        <option value="60 fps">60 fps</option>
                    </select>
                </div>
            </div>

            {{-- Pilihan Model AI Pra-Screening --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Model AI Pra-Screening Penyensoran <span class="text-red-500">*</span>
                </label>
                <select name="ai_model" required class="w-full px-4 py-2.5 bg-slate-50 border border-[#003F85]/50 rounded-xl text-xs font-semibold text-[#003F85]">
                    @foreach($aiModels as $mKey => $m)
                    <option value="{{ $mKey }}" {{ old('ai_model', 'gemini-2.5-pro') === $mKey ? 'selected' : '' }}>
                        {{ $m['name'] }} — Akurasi {{ $m['overall_accuracy'] }}% ({{ $m['context_window'] }})
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Sinopsis --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Sinopsis Singkat Film</label>
                <textarea name="synopsis" rows="3" placeholder="Ringkasan alur cerita film untuk membantu penelaahan Subkomisi LSF..."
                          class="w-full p-4 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">{{ old('synopsis') }}</textarea>
            </div>

            {{-- Upload Chunked File Video (10 KB - 25 GB) --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Berkas Video Materi Sensor (Min 10 KB – Maks 25 GB) <span class="text-red-500">*</span>
                </label>
                <div id="pengajuanError" class="hidden mb-3 p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-[#C8282E] font-semibold"></div>
                <div class="border-2 border-dashed border-[#C1CDD4] rounded-2xl p-8 text-center bg-slate-50/50 hover:bg-slate-50 transition-colors">
                    <div class="w-12 h-12 rounded-2xl bg-white border border-slate-200 shadow-xs flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="upload-cloud" class="w-6 h-6 text-[#003F85]"></i>
                    </div>
                    <p class="text-xs font-semibold text-[#2C2C33]" id="uploadFileLabel">
                        {{ old('uploaded_file_name') ? 'Berkas terunggah: ' . old('uploaded_file_name') : 'Pilih berkas video materi film (10 KB – 25 GB)' }}
                    </p>
                    <p class="text-[11px] text-slate-400 mt-1">MP4, MKV, MOV, AVI, WEBM, M4V, MXF · Upload chunked aman untuk durasi hingga 3 jam</p>
                    <input type="file" class="hidden" id="fileInput" accept=".mp4,.mkv,.mov,.avi,.webm,.m4v,.mxf,video/*">
                    <button type="button" onclick="document.getElementById('fileInput').click()"
                            class="mt-3 px-4 py-1.5 rounded-xl border border-[#003F85] text-[#003F85] text-xs font-semibold hover:bg-[#003F85] hover:text-white transition-colors cursor-pointer">
                        Pilih &amp; Unggah Berkas Video
                    </button>

                    <div id="uploadProgressWrap" class="hidden mt-4 text-left max-w-md mx-auto">
                        <div class="flex justify-between text-[11px] font-semibold text-[#003F85] mb-1">
                            <span id="uploadProgressMsg">Mengunggah chunk...</span>
                            <span id="uploadProgressPct">0%</span>
                        </div>
                        <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden">
                            <div id="uploadProgressBar" class="bg-[#003F85] h-full rounded-full transition-all" style="width:0%"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Persetujuan --}}
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <label class="flex items-start gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" required class="rounded border-[#C1CDD4] text-[#003F85] focus:ring-0 mt-0.5">
                    <span>
                        Saya menyatakan bahwa materi film yang diajukan adalah karya orisinal/memiliki izin edar resmi, serta menyetujui seluruh ketentuan penyensoran berdasarkan UU No. 33 Tahun 2009.
                    </span>
                </label>
            </div>

            {{-- Tombol Submit --}}
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('pengunjung.dashboard') }}"
                   class="px-5 py-2.5 rounded-xl border border-[#C1CDD4] text-slate-600 text-xs font-semibold hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" id="submitBtn"
                        class="px-6 py-2.5 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition-colors cursor-pointer">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Kirim Pengajuan &amp; Analisis AI</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@section('scripts')
    const MIN_BYTES = {{ \App\Models\Video::MIN_UPLOAD_BYTES }};
    const MAX_BYTES = {{ \App\Models\Video::MAX_UPLOAD_BYTES }};
    const ALLOWED_EXTS = @json(\App\Models\Video::ALLOWED_EXTENSIONS);

    const fileInput = document.getElementById('fileInput');
    const errBox = document.getElementById('pengajuanError');
    const wrap = document.getElementById('uploadProgressWrap');
    const bar = document.getElementById('uploadProgressBar');
    const pctEl = document.getElementById('uploadProgressPct');
    const msgEl = document.getElementById('uploadProgressMsg');
    const labelEl = document.getElementById('uploadFileLabel');
    const submitBtn = document.getElementById('submitBtn');

    function showErr(m) {
        errBox.innerText = m;
        errBox.classList.remove('hidden');
    }

    fileInput.addEventListener('change', async (e) => {
        if (!e.target.files.length) return;
        const file = e.target.files[0];
        errBox.classList.add('hidden');

        const ext = (file.name.split('.').pop() || '').toLowerCase();
        if (!ALLOWED_EXTS.includes(ext)) {
            showErr('Format tidak valid. Gunakan: ' + ALLOWED_EXTS.join(', ').toUpperCase());
            return;
        }
        if (file.size < MIN_BYTES || file.size > MAX_BYTES) {
            showErr('Ukuran berkas harus antara 10 KB hingga 25 GB.');
            return;
        }

        // Auto-pilih format & deteksi durasi jika browser bisa membaca metadata
        const fmtSelect = document.getElementById('formatField');
        if ([...fmtSelect.options].some(o => o.value === ext.toUpperCase())) {
            fmtSelect.value = ext.toUpperCase();
        }
        const vidUrl = URL.createObjectURL(file);
        const vid = document.createElement('video');
        vid.preload = 'metadata';
        vid.onloadedmetadata = () => {
            URL.revokeObjectURL(vidUrl);
            if (vid.duration && isFinite(vid.duration)) {
                const sec = Math.min(10800, Math.round(vid.duration));
                const h = String(Math.floor(sec / 3600)).padStart(2, '0');
                const m = String(Math.floor((sec % 3600) / 60)).padStart(2, '0');
                const s = String(sec % 60).padStart(2, '0');
                document.getElementById('durationField').value = `${h}:${m}:${s}`;
            }
        };
        vid.src = vidUrl;

        wrap.classList.remove('hidden');
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-50');

        const chunkSize = file.size > 1073741824 ? (10 * 1024 * 1024) : (5 * 1024 * 1024);
        const totalChunks = Math.ceil(file.size / chunkSize) || 1;
        const fileId = 'pgj_' + Date.now();

        for (let i = 0; i < totalChunks; i++) {
            const chunk = file.slice(i * chunkSize, Math.min(file.size, (i + 1) * chunkSize));
            const fd = new FormData();
            fd.append('chunk_index', i);
            fd.append('total_chunks', totalChunks);
            fd.append('total_size', file.size);
            fd.append('file_id', fileId);
            fd.append('file_name', file.name);
            fd.append('chunk_data', chunk, `part_${i}`);
            fd.append('_token', '{{ csrf_token() }}');

            const res = await fetch('{{ route("api.upload.chunk") }}', {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: fd
            });
            if (!res.ok) {
                const j = await res.json().catch(() => ({}));
                showErr(j.message || 'Gagal mengunggah berkas.');
                wrap.classList.add('hidden');
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50');
                return;
            }
            const pct = Math.round(((i + 1) / totalChunks) * 90);
            bar.style.width = pct + '%';
            pctEl.innerText = pct + '%';
            msgEl.innerText = `Mengunggah partisi ${i + 1} / ${totalChunks}...`;
        }

        const completeRes = await fetch('{{ route("api.upload.complete") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                file_id: fileId,
                file_name: file.name,
                total_size: file.size,
                total_chunks: totalChunks,
                duration: document.getElementById('durationField').value,
                skip_create: true
            })
        });
        const done = await completeRes.json().catch(() => ({}));
        if (!completeRes.ok) {
            showErr(done.message || 'Gagal memvalidasi berkas.');
            wrap.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50');
            return;
        }

        document.getElementById('uploadedFileName').value = file.name;
        document.getElementById('uploadedFileSize').value = done.file_size_bytes;
        document.getElementById('uploadedStoragePath').value = done.storage_path;
        document.getElementById('uploadedSha256').value = done.sha256_hash;

        bar.style.width = '100%';
        pctEl.innerText = '100%';
        msgEl.innerText = 'Unggahan selesai & SHA-256 terverifikasi!';
        labelEl.innerText = `Siap dikirim: ${file.name} (${done.file_size_formatted})`;
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50');
    });
@endsection
