@extends('layouts.app')

@section('title', 'Tambah Defect')

@section('content')
<style>
    /* DEFECT FORM STYLING - 50 LINES */
    .form-wrapper { max-width: 700px; margin: 0 auto; }
    .form-title { 
        font-size: 26px; font-weight: 700; color: #1e293b; 
        display: flex; align-items: center; gap: 12px; margin-bottom: 10px; 
    }
    .form-title i { color: #ef4444; font-size: 24px; }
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
        outline: none; border-color: #ef4444; background: white; 
        box-shadow: 0 0 0 4px rgba(239,68,68,0.1); 
    }
    .form-textarea { resize: vertical; min-height: 100px; }
    .severity-levels { 
        display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); 
        gap: 15px; margin-top: 10px; 
    }
    .severity-option { 
        padding: 12px; border-radius: 8px; border: 2px solid #e2e8f0; 
        cursor: pointer; transition: all 0.3s; text-align: center; 
        background: #f8fafc; 
    }
    .severity-option:hover { transform: translateY(-2px); }
    .severity-option.selected { border-color: #ef4444; background: #fef2f2; }
    .severity-icon { font-size: 20px; margin-bottom: 5px; }
    .severity-label { font-weight: 600; font-size: 13px; }
    .severity-desc { font-size: 11px; color: #64748b; margin-top: 3px; }
    .category-badges { 
        display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px; 
    }
    .category-badge { 
        padding: 8px 16px; border-radius: 20px; font-size: 13px; 
        cursor: pointer; transition: all 0.3s; border: 2px solid #e2e8f0; 
        background: #f8fafc; 
    }
    .category-badge.selected { 
        border-color: #ef4444; background: #fef2f2; 
        font-weight: 600; color: #dc2626; 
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
    .btn-danger { 
        background: linear-gradient(135deg, #ef4444, #dc2626); color: white; 
        box-shadow: 0 4px 12px rgba(239,68,68,0.3); 
    }
    .btn-danger:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(239,68,68,0.4); }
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
    @media (max-width: 768px) { 
        .severity-levels { grid-template-columns: 1fr; } 
        .category-badges { flex-direction: column; } 
        .form-actions { flex-direction: column; } 
        .btn { width: 100%; justify-content: center; } 
    }
</style>

<script>
    // DEFECT FORM ENHANCEMENTS - 40 LINES
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-generate defect code
        const kodeInput = document.querySelector('input[name="kode_defect"]');
        const namaInput = document.querySelector('input[name="nama_defect"]');
        
        namaInput?.addEventListener('blur', function() {
            if (this.value && !kodeInput.value) {
                const prefix = 'DF-';
                const words = this.value.toUpperCase().match(/\b\w/g);
                let code = prefix + '001';
                
                if (words && words.length >= 2) {
                    code = prefix + words.slice(0,2).join('');
                }
                
                kodeInput.value = code;
                
                // Show suggestion
                const suggestion = document.createElement('div');
                suggestion.className = 'info-text';
                suggestion.innerHTML = `<i class="fas fa-lightbulb"></i> Kode otomatis dibuat dari nama defect`;
                kodeInput.parentElement.appendChild(suggestion);
            }
        });
        
        // Category badge selection
        const categorySelect = document.querySelector('select[name="kategori_defect"]');
        const categoryOptions = ['Visual', 'Dimensi', 'Fungsi', 'Material', 'Assembly'];
        const badgesContainer = document.createElement('div');
        badgesContainer.className = 'category-badges';
        
        categoryOptions.forEach(cat => {
            const badge = document.createElement('div');
            badge.className = 'category-badge';
            badge.textContent = cat;
            badge.dataset.value = cat;
            
            badge.addEventListener('click', function() {
                document.querySelectorAll('.category-badge').forEach(b => {
                    b.classList.remove('selected');
                });
                this.classList.add('selected');
                categorySelect.value = this.dataset.value;
            });
            
            badgesContainer.appendChild(badge);
        });
        
        categorySelect.parentElement.appendChild(badgesContainer);
        categorySelect.style.display = 'none';
        
        // Set initial selected badge
        if (categorySelect.value) {
            const initialBadge = badgesContainer.querySelector(`[data-value="${categorySelect.value}"]`);
            if (initialBadge) initialBadge.classList.add('selected');
        }
        
        // Severity levels
        const severityContainer = document.createElement('div');
        severityContainer.className = 'severity-levels';
        severityContainer.innerHTML = `
            <div class="severity-option" data-severity="low">
                <div class="severity-icon" style="color:#10b981"><i class="fas fa-info-circle"></i></div>
                <div class="severity-label">Low</div>
                <div class="severity-desc">Minor Issue</div>
            </div>
            <div class="severity-option" data-severity="medium">
                <div class="severity-icon" style="color:#f59e0b"><i class="fas fa-exclamation"></i></div>
                <div class="severity-label">Medium</div>
                <div class="severity-desc">Moderate Issue</div>
            </div>
            <div class="severity-option" data-severity="high">
                <div class="severity-icon" style="color:#ef4444"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="severity-label">High</div>
                <div class="severity-desc">Major Issue</div>
            </div>
            <div class="severity-option" data-severity="critical">
                <div class="severity-icon" style="color:#991b1b"><i class="fas fa-skull-crossbones"></i></div>
                <div class="severity-label">Critical</div>
                <div class="severity-desc">Critical Issue</div>
            </div>
        `;
        
        // Add severity container after kategori field
        const kategoriGroup = categorySelect.closest('.form-group');
        kategoriGroup.parentElement.insertBefore(severityContainer, kategoriGroup.nextSibling);
        
        // Severity selection
        severityContainer.querySelectorAll('.severity-option').forEach(option => {
            option.addEventListener('click', function() {
                severityContainer.querySelectorAll('.severity-option').forEach(opt => {
                    opt.classList.remove('selected');
                });
                this.classList.add('selected');
            });
        });
        
        // Character counter for keterangan
        const textarea = document.querySelector('textarea[name="keterangan"]');
        const charCounter = document.createElement('div');
        charCounter.className = 'char-count';
        charCounter.textContent = '0/500 karakter';
        textarea.parentElement.appendChild(charCounter);
        
        textarea.addEventListener('input', function() {
            const length = this.value.length;
            charCounter.textContent = `${length}/500 karakter`;
            charCounter.style.color = length > 450 ? '#ef4444' : '#94a3b8';
        });
        
        // Form submission
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            submitBtn.disabled = true;
        });
    });
</script>

<div class="form-wrapper">
    <!-- HEADER -->
    <div class="form-title">
        <i class="fas fa-exclamation-triangle"></i>
        Tambah Defect Baru
    </div>
    <p class="form-subtitle">Identifikasi dan catat defect produksi dengan detail</p>

    <!-- FORM CARD -->
    <div class="form-card">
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

        <!-- FORM -->
        <form action="{{ route('defect.store') }}" method="POST">
            @csrf

            <!-- KODE DEFECT -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-barcode"></i>Kode Defect
                </label>
                <input type="text"
                       name="kode_defect"
                       value="{{ old('kode_defect') }}"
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
                       value="{{ old('nama_defect') }}"
                       class="form-input"
                       placeholder="Contoh: Scratch, Crack, Misalignment"
                       required>
                <div class="info-text">
                    <i class="fas fa-info-circle"></i> Isi nama untuk auto-generate kode
                </div>
            </div>

            <!-- KATEGORI DEFECT -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-layer-group"></i>Kategori Defect
                </label>
                <select name="kategori_defect" class="form-select">
                    <option value="Visual" {{ old('kategori_defect') == 'Visual' ? 'selected' : '' }}>Visual</option>
                    <option value="Dimensi" {{ old('kategori_defect') == 'Dimensi' ? 'selected' : '' }}>Dimensi</option>
                    <option value="Fungsi" {{ old('kategori_defect') == 'Fungsi' ? 'selected' : '' }}>Fungsi</option>
                    <option value="Material" {{ old('kategori_defect') == 'Material' ? 'selected' : '' }}>Material</option>
                    <option value="Assembly" {{ old('kategori_defect') == 'Assembly' ? 'selected' : '' }}>Assembly</option>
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
                          placeholder="Deskripsikan defect secara detail (lokasi, penyebab, dampak)...">{{ old('keterangan') }}</textarea>
                <div class="info-text">
                    <i class="fas fa-info-circle"></i> Deskripsi lengkap membantu analisis
                </div>
            </div>

            <!-- FORM ACTIONS -->
            <div class="form-actions">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-save"></i>Simpan Defect
                </button>
                <a href="{{ route('defect.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection