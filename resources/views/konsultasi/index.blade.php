@extends('layouts.user')

@section('title', 'Konsultasi')

@section('content')
<div class="page-header text-white py-5">
    <div class="container position-relative" style="z-index:1;">
        <span class="badge bg-white text-dark badge-rs mb-3 px-3 py-2" style="color: var(--rs-primary) !important;">
            <i class="bi bi-chat-dots"></i> Konsultasi
        </span>
        <h2 class="fw-bold display-5 mb-2">Form Konsultasi Diagnosis</h2>
        <p class="mb-0 lead" style="opacity: 0.9;">The Boys Care — Isi data diri dan jawab pertanyaan dengan jujur sesuai kondisi yang Anda rasakan</p>
    </div>
</div>

<div class="container py-5">
    <form action="{{ route('konsultasi.proses') }}" method="POST" id="formKonsultasi">
        @csrf

        <div class="card content-card shadow-sm mb-4" data-aos="fade-up">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="rounded-3 p-3 me-3" style="background: linear-gradient(135deg, var(--rs-primary), #0A8F7C);">
                        <i class="bi bi-person fs-4 text-white"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0" style="color: var(--rs-dark);">Data Diri Pasien</h5>
                        <p class="text-muted small mb-0">Isi data diri untuk memulai sesi diagnosis</p>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" style="color: var(--rs-dark);">Nama Lengkap <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-person text-muted"></i></span>
                            <input type="text" name="nama_user" class="form-control @error('nama_user') is-invalid @enderror"
                                   value="{{ old('nama_user') }}" required placeholder="Masukkan nama lengkap">
                        </div>
                        @error('nama_user')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" style="color: var(--rs-dark);">Usia <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-calendar text-muted"></i></span>
                            <input type="number" name="usia" class="form-control @error('usia') is-invalid @enderror"
                                   value="{{ old('usia') }}" required min="1" max="150" placeholder="Masukkan usia">
                        </div>
                        @error('usia')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" style="color: var(--rs-dark);">Jenis Kelamin <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-gender-ambiguous text-muted"></i></span>
                            <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        @error('jenis_kelamin')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        @php
            $perStep = 7;
            $steps = $gejalas->chunk($perStep);
            $totalSteps = $steps->count();
            $labels = ['Tidak Pernah', 'Kadang-kadang', 'Sering', 'Sangat Sering'];

            $subscaleColors = [
                'depression' => '#8B5CF6',
                'anxiety' => '#EF4444',
                'stress' => '#F59E0B',
            ];
            $subscaleLabels = [
                'depression' => 'Depresi',
                'anxiety' => 'Kecemasan',
                'stress' => 'Stres',
            ];

            $itemToSubscale = [];
            foreach ($subscaleMap as $subscale => $items) {
                foreach ($items as $item) {
                    $itemToSubscale[$item] = $subscale;
                }
            }
        @endphp

        <div class="card content-card shadow-sm mb-4" id="wizardCard" data-aos="fade-up">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="rounded-3 p-3 me-3" style="background: linear-gradient(135deg, var(--rs-accent), var(--rs-primary));">
                        <i class="bi bi-question-circle fs-4 text-white"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0" style="color: var(--rs-dark);">Pertanyaan Gejala DASS-42</h5>
                        <p class="text-muted small mb-0">Pilih jawaban yang paling sesuai dengan kondisi Anda dalam 2 minggu terakhir</p>
                    </div>
                </div>

                @error('jawaban')
                    <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @enderror

                <div class="d-flex flex-wrap justify-content-end gap-2 mb-3">
                    <span class="badge badge-rs px-3 py-2" style="background: #10B981;">0 = Tidak Pernah</span>
                    <span class="badge badge-rs px-3 py-2" style="background: #F59E0B; color: #000;">1 = Kadang-kadang</span>
                    <span class="badge badge-rs px-3 py-2" style="background: #EF4444;">2 = Sering</span>
                    <span class="badge badge-rs px-3 py-2" style="background: #1E293B;">3 = Sangat Sering</span>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold small" style="color: var(--rs-dark);">
                            <span id="stepIndicator">Langkah 1 dari {{ $totalSteps }}</span>
                        </span>
                        <span class="text-muted small" id="progressPercent">0%</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar" id="progressBar" role="progressbar"
                             style="width: 0%; background: linear-gradient(135deg, var(--rs-primary), var(--rs-accent)); transition: width 0.5s cubic-bezier(0.22, 1, 0.36, 1);">
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mb-4 flex-wrap" id="stepDots">
                    @for($s = 0; $s < $totalSteps; $s++)
                        <button type="button"
                                class="btn btn-sm step-dot {{ $s === 0 ? 'btn-primary' : 'btn-outline-secondary' }}"
                                data-step="{{ $s }}" disabled
                                style="border-radius: 50px; min-width: 40px; font-weight: 700; transition: all 0.3s;">
                            {{ $s + 1 }}
                        </button>
                    @endfor
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge badge-rs px-2 py-1" style="background: {{ $subscaleColors['depression'] }};">Depresi</span>
                        <span class="badge badge-rs px-2 py-1" style="background: {{ $subscaleColors['anxiety'] }};">Kecemasan</span>
                        <span class="badge badge-rs px-2 py-1" style="background: {{ $subscaleColors['stress'] }};">Stres</span>
                    </div>
                    <small class="text-muted" id="answeredCount">0 / {{ count($gejalas) }} terjawab</small>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th width="50" class="ps-3">No</th>
                                <th width="60">Skala</th>
                                <th>Gejala</th>
                                <th width="240" class="text-center">Jawaban</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($gejalas as $index => $gejala)
                                @php
                                    $itemNum = $index + 1;
                                    $subscale = $itemToSubscale[$itemNum] ?? null;
                                    $stepIndex = intdiv($index, $perStep);
                                @endphp
                                <tr class="step-row" data-step="{{ $stepIndex }}" style="{{ $stepIndex > 0 ? 'display: none;' : '' }}">
                                    <td class="ps-3 fw-medium text-muted">{{ $itemNum }}</td>
                                    <td>
                                        @if($subscale)
                                            <span class="badge badge-rs px-2" style="background: {{ $subscaleColors[$subscale] }}; font-size: 10px;">
                                                {{ $subscaleLabels[$subscale] }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-rs me-1" style="background: var(--rs-primary);">{{ $gejala->kode_gejala }}</span>
                                        {{ $gejala->nama_gejala }}
                                    </td>
                                    <td>
                                        <select name="jawaban[{{ $gejala->id }}]"
                                                class="form-select form-select-sm jawaban-select @error('jawaban.' . $gejala->id) is-invalid @enderror"
                                                required
                                                style="border-radius:10px; min-width:150px;">
                                            <option value="">-- Pilih --</option>
                                            @foreach($skala as $key => $value)
                                            <option value="{{ $key }}" {{ old('jawaban.' . $gejala->id) == $key ? 'selected' : '' }}>
                                                {{ $labels[$key] ?? $key }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <button type="button" class="btn btn-outline-secondary" id="prevBtn" style="border-radius: 12px; font-weight: 700; padding: 10px 24px;" disabled>
                        <i class="bi bi-chevron-left"></i> Sebelumnya
                    </button>
                    <span class="text-muted small fw-medium" id="stepProgressText">1 / {{ $totalSteps }}</span>
                    <button type="button" class="btn btn-primary" id="nextBtn" style="border-radius: 12px; font-weight: 700; padding: 10px 24px;">
                        Selanjutnya <i class="bi bi-chevron-right"></i>
                    </button>
                </div>

                <div class="text-muted small mt-3 text-center">
                    <i class="bi bi-info-circle"></i> Pastikan semua pertanyaan telah dijawab
                </div>
            </div>
        </div>

        <div class="text-center mb-5" id="submitSection" style="display: none;">
            <button type="submit" class="btn btn-primary btn-lg px-5 shadow" id="btnSubmit" style="border-radius: 14px;">
                <i class="bi bi-check-lg"></i> Proses Diagnosis
            </button>
            <button type="reset" class="btn btn-outline-secondary btn-lg px-4 ms-2" style="border-radius: 14px;">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('.step-row');
        const stepDots = document.querySelectorAll('.step-dot');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const progressBar = document.getElementById('progressBar');
        const progressPercent = document.getElementById('progressPercent');
        const stepIndicator = document.getElementById('stepIndicator');
        const stepProgressText = document.getElementById('stepProgressText');
        const submitSection = document.getElementById('submitSection');
        const form = document.getElementById('formKonsultasi');
        const answeredCount = document.getElementById('answeredCount');

        const totalSteps = {{ $totalSteps }};
        const stepNames = [
            @for($s = 0; $s < $totalSteps; $s++)
                @php $start = $s * $perStep + 1; $end = min(($s + 1) * $perStep, count($gejalas)); @endphp
                'Pertanyaan {{ $start }}-{{ $end }}',
            @endfor
        ];

        let currentStep = 0;
        let isTransitioning = false;

        function showStep(step, direction) {
            if (isTransitioning) return;
            isTransitioning = true;

            const currentRows = document.querySelectorAll('.step-row[data-step="' + currentStep + '"]');
            const nextRows = document.querySelectorAll('.step-row[data-step="' + step + '"]');

            currentRows.forEach(row => {
                row.style.transition = 'opacity 0.2s ease, transform 0.3s ease';
                row.style.opacity = '0';
                row.style.transform = direction === 'next' ? 'translateX(-20px)' : 'translateX(20px)';
            });

            setTimeout(() => {
                currentRows.forEach(row => {
                    row.style.display = 'none';
                });

                nextRows.forEach(row => {
                    row.style.display = '';
                    row.style.transition = 'opacity 0.4s ease, transform 0.4s cubic-bezier(0.22, 1, 0.36, 1)';
                    row.style.opacity = '0';
                    row.style.transform = direction === 'next' ? 'translateX(20px)' : 'translateX(-20px)';
                });

                requestAnimationFrame(() => {
                    nextRows.forEach(row => {
                        row.style.opacity = '1';
                        row.style.transform = 'translateX(0)';
                    });
                });

                currentStep = step;

                stepDots.forEach((dot, i) => {
                    dot.className = 'btn btn-sm step-dot ' + (i === step ? 'btn-primary' : (i < currentStep ? 'btn-success' : 'btn-outline-secondary'));
                    if (i < currentStep) {
                        dot.innerHTML = '<i class="bi bi-check"></i>';
                    } else {
                        dot.textContent = i + 1;
                    }
                });

                updateProgress();
                updateButtons();
                checkAllAnswered();

                setTimeout(() => {
                    isTransitioning = false;
                }, 400);
            }, 200);
        }

        function updateProgress() {
            const pct = ((currentStep + 1) / totalSteps) * 100;
            progressBar.style.width = pct + '%';
            progressPercent.textContent = Math.round(pct) + '%';
            stepIndicator.textContent = 'Langkah ' + (currentStep + 1) + ' dari ' + totalSteps + ' — ' + stepNames[currentStep];
            stepProgressText.textContent = (currentStep + 1) + ' / ' + totalSteps;
        }

        function updateButtons() {
            prevBtn.disabled = currentStep === 0;
            if (currentStep === totalSteps - 1) {
                nextBtn.innerHTML = 'Selesai <i class="bi bi-check-lg"></i>';
            } else {
                nextBtn.innerHTML = 'Selanjutnya <i class="bi bi-chevron-right"></i>';
            }
        }

        function validateStep(step) {
            const stepRows = document.querySelectorAll('.step-row[data-step="' + step + '"]');
            let valid = true;
            stepRows.forEach(row => {
                const select = row.querySelector('.jawaban-select');
                if (select && !select.value) {
                    select.classList.add('is-invalid');
                    valid = false;
                } else if (select) {
                    select.classList.remove('is-invalid');
                }
            });
            return valid;
        }

        function getTotalAnswered() {
            let count = 0;
            document.querySelectorAll('.jawaban-select').forEach(sel => {
                if (sel.value) count++;
            });
            return count;
        }

        function checkAllAnswered() {
            const total = document.querySelectorAll('.jawaban-select').length;
            const answered = getTotalAnswered();
            answeredCount.textContent = answered + ' / ' + total + ' terjawab';

            if (answered === total) {
                submitSection.style.display = 'block';
                submitSection.style.animation = 'fadeInUp 0.5s ease';
            } else {
                submitSection.style.display = 'none';
            }
        }

        nextBtn.addEventListener('click', function() {
            if (!validateStep(currentStep)) {
                showToast('Harap jawab semua pertanyaan pada langkah ini sebelum melanjutkan.', 'warning');
                return;
            }
            if (currentStep < totalSteps - 1) {
                showStep(currentStep + 1, 'next');
            } else {
                document.getElementById('btnSubmit').click();
            }
        });

        prevBtn.addEventListener('click', function() {
            if (currentStep > 0) {
                showStep(currentStep - 1, 'prev');
            }
        });

        document.querySelectorAll('.jawaban-select').forEach(sel => {
            sel.addEventListener('change', function() {
                this.classList.remove('is-invalid');
                checkAllAnswered();
                this.style.borderColor = this.value ? 'var(--rs-primary)' : '';
            });
        });

        form.addEventListener('submit', function() {
            const btn = document.getElementById('btnSubmit');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses Diagnosis...';
            }
        });

        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .btn-success {
                background: #10B981 !important;
                border-color: #10B981 !important;
                color: #fff !important;
            }
            .step-row {
                transition: opacity 0.4s ease, transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            }
        `;
        document.head.appendChild(style);

        checkAllAnswered();
        showStep(0, 'next');
    });
</script>
@endpush