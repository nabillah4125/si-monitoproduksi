@extends('layouts.app')

@section('title', 'Edit Defect')

@section('content')
<style>
    /* EDIT DEFECT FORM STYLING - 50 LINES */
    .form-wrapper { max-width: 700px; margin: 0 auto; }
    .form-title { 
        font-size: 26px; font-weight: 700; color: #1e293b; 
        display: flex; align-items: center; gap: 12px; margin-bottom: 10px; 
    }
    .form-title i { color: #f59e0b; font-size: 24px; }
    .form-subtitle { color: #64748b; font-size: 14px; margin-bottom: 30px; }
    .form-card { 
        background: white; padding: 30px; border-radius: 12px; 
        box-shadow: 0 8px 25px rgba(0,0,0,0.08); border: 1px solid #e2e8f0; 
    }
    .form-group { margin-bottom: 25px; }
    .form-label { 
        display: block; font-weight: 600; color: #475569; margin-bottom: 8px; 
        font-size: 14px; display: flex; align-items: center; gap: 8px; 
    }
    .form-label i { color: #ef4444; width: 16px; }
    .form-input, .form-select, .form-textarea { 
        width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; 
        border-radius: 8px; font-size: 14px; color: #1e293b; 
        background: #f8fafc; transition: all 0.3s; 
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus { 
        outline: none; border-color: #f59e0b; background: white; 
        box-shadow: 0 0 0 4px rgba(245,158,11,0.1); 
    }
    .form-textarea { resize: vertical; min-height: 100px; }
    .current-defect-info { 
        background: #f8fafc; padding: 20px; border-radius: 10px; 
        border: 1px solid #e2e8f0; margin-bottom: 25px; 
        border-left: 4px solid #ef4444; 
    }
    .info-title { 
        font-weight: 600; color: #475569; margin-bottom: 15px; 
        display: flex; align-items: center; gap: 8px; 
    }
    .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
    
    .info-label { font-size: 12px; color: #64748b; margin-bottom: 5px; }
    .info-value { font-weight: 700; color: #1e293b; font-size: 15px; }
    .defect-badge { 
        display: inline-block; padding: 6px 12px; border-radius: 20px; 
        font-size: 12px; font-weight: 600; margin-top: 5px; 
    }
    .category-badge { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }
    .category-badges { 
        display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px; 
    }
    .category-option { 
        padding: 8px 16px; border-radius: 20px; font-size: 13px; 
        cursor: pointer; transition: all 0.3s; border: 2px solid #e2e8f0; 
        background: #f8fafc; 
    }
    .category-option.selected { 
        border-color: #f59e0b; background: #fef3c7; 
        font-weight: 600; color: #92400e; 
    }
    .error-container { 
        background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; 
        padding: 20px; margin-bottom: 25px; 
    }
    .error-title { 
        font-weight: 700; color: #991b1b; margin-bottom: 10px; 
        display: flex; align-items: center; gap: 8px; 
    }
    .error-list { list-style: none; padding-left: 0; }
    .error-list li { 
        color: #dc2626; margin-bottom: 8px; font-size: 13px; 
        padding-left: 20px; position: relative; 
    }
    .error-list li::before { 
        content: '⚠'; position: absolute; left: 0; 
        color: #ef4444; font-size: 14px; 
    }
    .form-actions { display: flex; gap: 15px; margin-top: 30px; }
    .btn { 
        padding: 12px 24px; border-radius: 8px; font-weight: 600; 
        cursor: pointer; transition: all 0.3s; border: none; 
        display: flex; align-items: center; gap: 8px; 
    }
    .btn-warning { 
        background: linear-gradient(135deg, #f59e0b, #d97706); color: white; 
        box-shadow: 0 4px 12px rgba(245,158,11,0.3); 
    }
    .btn-warning:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(245,158,11,0.4); }
    .btn-secondary { 
        background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; 
        text-decoration: none; 
    }
    .btn-secondary:hover { background: #e2e8f0; transform: translateY(-2px); }
    .info-text { font-size: 12px; color: #64748b; margin-top: 5px; }
    .char-count { 
        font-size: 11px; color: #94a3b8; text-align: right; 
        margin-top: 5px; 
    }
    .change-indicator { 
        font-size: 11px; padding: 3px 8px; border-radius: 10px; 
        background: #fef3c7; color: #92400e; margin-left: 8px; 
        display: none; 
    }
    @media (max-width: 768px) { 
        .info-grid { grid-template-columns: 1fr; } 
        .category-badges { flex-direction: column; } 
        .form-actions { flex-direction: column; } 
        .btn { width: 100%; justify-content: center; } 
    }
</style>

<script>
    // EDIT DEFECT ENHANCEMENTS - 40 LINES
    document.addEventListener('DOMContentLoaded', function() {
        const kodeInput = document.querySelector('input[name="kode_defect"]');
        const namaInput = document.querySelector('input[name="nama_defect"]');
        const kategoriSelect = document.querySelector('select[name="kategori_defect"]');
        const keteranganTextarea = document.querySelector('textarea[name="keterangan"]');
        
        const originalValues = {
            kode: kodeInput.value,
            nama: namaInput.value,
            kategori: kategoriSelect.value,
            keterangan: keteranganTextarea.value
        };
        
        // Create category badges
        const categoryOptions = ['Visual', 'Dimensi', 'Fungsi', 'Material', 'Assembly'];
        const badgesContainer = document.createElement('div');
        badgesContainer.className = 'category-badges';
        
        categoryOptions.forEach(cat => {
            const badge = document.createElement('div');
            badge.className = 'category-option';
            badge.textContent = cat;
            badge.dataset.value = cat;
            
            badge.addEventListener('click', function() {
                document.querySelectorAll('.category-option').forEach(b => {
                    b.classList.remove('selected');
                });
                this.classList.add('selected');
                kategoriSelect.value = this.dataset.value;
                checkChanges();
            });
            
            badgesContainer.appendChild(badge);
        });
        
        kategoriSelect.parentElement.appendChild(badgesContainer);
        kategoriSelect.style.display = 'none';
        
        // Set initial selected badge
        const initialCategory = originalValues.kategori || 'Visual';
        const initialBadge = badgesContainer.querySelector(`[data-value="${initialCategory}"]`);
        if (initialBadge) initialBadge.classList.add('selected');
        
        // Character counter
        const charCounter = document.createElement('div');
        charCounter.className = 'char-count';
        charCounter.textContent = `${keteranganTextarea.value.length}/500 karakter`;
        keteranganTextarea.parentElement.appendChild(charCounter);
        
        keteranganTextarea.addEventListener('input', function() {
            const length = this.value.length;
            charCounter.textContent = `${length}/500 karakter`;
            charCounter.style.color = length > 450 ? '#ef4444' : '#94a3b8';
            checkChanges();
        });
        
        // Change indicators
        function addChangeIndicator(input) {
            const indicator = document.createElement('span');
            indicator.className = 'change-indicator';
            indicator.textContent = 'Berubah';
            indicator.title = 'Nilai telah diubah dari data asli';
            input.parentElement.appendChild(indicator);
            
            input.addEventListener('input', checkChanges);
            input.addEventListener('change', checkChanges);
        }
        
        [kodeInput, namaInput].forEach(addChangeIndicator);
        
        // Check for changes
        function checkChanges() {
            const hasChanged = 
                kodeInput.value !== originalValues.kode ||
                namaInput.value !== originalValues.nama ||
                kategoriSelect.value !== originalValues.kategori ||
                keteranganTextarea.value !== originalValues.keterangan;
            
            document.querySelectorAll('.change-indicator').forEach(el => {
                el.style.display = hasChanged ? 'inline-block' : 'none';
            });
            
            return hasChanged;
        }
        
        // Form submission
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            if (!checkChanges()) {
                e.preventDefault();
                if (confirm('Tidak ada perubahan yang dilakukan. Tetap lanjutkan?')) {
                    // Allow submission
                } else {
                    return false;
                }
            }
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memperbarui...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });
        
        // Initial check
        checkChanges();
    });
</script>

<div class="form-wrapper">
    <!-- HEADER -->
    <div class="form-title">
        <i class="fas fa-edit"></i>
        Edit Data Defect
    </div>
    <p class="form-subtitle">Perbarui informasi defect produksi</p>

    <!-- FORM CARD -->
    <div class="form-card">
        <!-- CURRENT DEFECT INFO -->
        <div class="current-defect-info">
            <div class="info-title">
                <i class="fas fa-exclamation-triangle"></i>Informasi Defect Saat Ini
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Kode Defect</div>
                    <div class="info-value">{{ $defect->kode_defect }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Nama Defect</div>
                    <div class="info-value">{{ $defect->nama_defect }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Kategori</div>
                    <div class="info-value">{{ $defect->kategori_defect }}</div>
                    <span class="defect-badge category-badge">
                        <i class="fas 
                            @if($defect->kategori_defect == 'Visual') fa-eye
                            @elseif($defect->kategori_defect == 'Dimensi') fa-ruler-combined
                            @elseif($defect->kategori_defect == 'Fungsi') fa-cogs
                            @elseif($defect->kategori_defect == 'Material') fa-box
                            @else fa-tools
                            @endif
                        "></i>
                        {{ $defect->kategori_defect }}
                    </span>
                </div>
                <div class="info-item">
                    <div class="info-label">Keterangan</div>
                    <div class="info-value" style="font-weight: normal; font-size: 13px;">
                        {{ Str::limit($defect->keterangan, 100) ?: '-' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- ERROR MESSAGES -->
        @if ($errors->any())
        <div class="error-container">
            <div class="error-title">
                <i class="fas fa-exclamation-circle"></i>
                Terdapat kesalahan
            </div>
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- EDIT FORM -->
        <form action="{{ route('defect.update', $defect->id_defect) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- KODE DEFECT -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-barcode"></i>Kode Defect
                </label>
                <input type="text"
                       name="kode_defect"
                       value="{{ old('kode_defect', $defect->kode_defect) }}"
                       class="form-input"
                       placeholder="DF-001"
                       required>
                <div class="info-text">
                    <i class="fas fa-info-circle"></i> Kode unik identifikasi defect
                </div>
            </div>

            <!-- NAMA DEFECT -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-tag"></i>Nama Defect
                </label>
                <input type="text"
                       name="nama_defect"
                       value="{{ old('nama_defect', $defect->nama_defect) }}"
                       class="form-input"
                       placeholder="Contoh: Scratch, Crack, Misalignment"
                       required>
                <div class="info-text">
                    <i class="fas fa-info-circle"></i> Nama deskriptif untuk defect
                </div>
            </div>

            <!-- KATEGORI DEFECT -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-layer-group"></i>Kategori Defect
                </label>
                <select name="kategori_defect" class="form-select">
                    <option value="Visual" {{ old('kategori_defect', $defect->kategori_defect) == 'Visual' ? 'selected' : '' }}>Visual</option>
                    <option value="Dimensi" {{ old('kategori_defect', $defect->kategori_defect) == 'Dimensi' ? 'selected' : '' }}>Dimensi</option>
                    <option value="Fungsi" {{ old('kategori_defect', $defect->kategori_defect) == 'Fungsi' ? 'selected' : '' }}>Fungsi</option>
                    <option value="Material" {{ old('kategori_defect', $defect->kategori_defect) == 'Material' ? 'selected' : '' }}>Material</option>
                    <option value="Assembly" {{ old('kategori_defect', $defect->kategori_defect) == 'Assembly' ? 'selected' : '' }}>Assembly</option>
                </select>
                <div class="info-text">
                    <i class="fas fa-info-circle"></i> Pilih kategori defect
                </div>
            </div>

            <!-- KETERANGAN -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-file-alt"></i>Keterangan
                </label>
                <textarea name="keterangan"
                          class="form-textarea"
                          placeholder="Deskripsikan defect secara detail (lokasi, penyebab, dampak)...">{{ old('keterangan', $defect->keterangan) }}</textarea>
                <div class="info-text">
                    <i class="fas fa-info-circle"></i> Deskripsi lengkap membantu analisis
                </div>
            </div>

            <!-- FORM ACTIONS -->
            <div class="form-actions">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save"></i>Update Defect
                </button>
                <a href="{{ route('defect.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection