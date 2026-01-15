@extends('layouts.app')

@section('title', 'Tambah Shift')

@section('content')
<style>
    /* SHIFT FORM STYLING - 50 LINES */
    .form-wrapper { max-width: 700px; margin: 0 auto; }
    .form-title { 
        font-size: 26px; font-weight: 700; color: #1e293b; 
        display: flex; align-items: center; gap: 12px; margin-bottom: 10px; 
    }
    .form-title i { color: #3b82f6; font-size: 24px; }
    .form-subtitle { color: #64748b; font-size: 14px; margin-bottom: 30px; }
    .form-card { 
        background: white; padding: 30px; border-radius: 12px; 
        box-shadow: 0 8px 25px rgba(0,0,0,0.08); border: 1px solid #e2e8f0; 
    }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
    .form-group { margin-bottom: 25px; }
    .form-label { 
        display: block; font-weight: 600; color: #475569; margin-bottom: 8px; 
        font-size: 14px; display: flex; align-items: center; gap: 8px; 
    }
    .form-label i { color: #3b82f6; width: 16px; }
    .form-input, .form-select { 
        width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; 
        border-radius: 8px; font-size: 14px; color: #1e293b; 
        background: #f8fafc; transition: all 0.3s; 
    }
    .form-input:focus, .form-select:focus { 
        outline: none; border-color: #3b82f6; background: white; 
        box-shadow: 0 0 0 4px rgba(59,130,246,0.1); 
    }
    .time-container { display: flex; align-items: center; gap: 15px; }
    .time-group { flex: 1; }
    .time-separator { font-size: 20px; color: #94a3b8; font-weight: bold; }
    .duration-display { 
        margin-top: 10px; padding: 10px; background: #f0f9ff; 
        border-radius: 8px; border: 1px solid #bae6fd; 
        display: flex; align-items: center; gap: 10px; 
    }
    .duration-value { 
        font-weight: 700; color: #0369a1; font-size: 16px; 
        background: white; padding: 4px 12px; border-radius: 20px; 
        border: 1px solid #7dd3fc; 
    }
    .shift-preview { 
        background: #f8fafc; padding: 20px; border-radius: 10px; 
        border: 1px solid #e2e8f0; margin-top: 20px; 
    }
    .preview-title { 
        font-weight: 600; color: #475569; margin-bottom: 15px; 
        display: flex; align-items: center; gap: 8px; 
    }
    .preview-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
    .preview-item { text-align: center; }
    .preview-label { font-size: 12px; color: #64748b; margin-bottom: 5px; }
    .preview-value { font-weight: 700; color: #1e293b; font-size: 16px; }
    .shift-type-badge { 
        display: inline-block; padding: 6px 12px; border-radius: 20px; 
        font-size: 12px; font-weight: 600; margin-top: 5px; 
    }
    .badge-pagi { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge-malam { background: #e0e7ff; color: #3730a3; border: 1px solid #c7d2fe; }
    .form-actions { display: flex; gap: 15px; margin-top: 30px; }
    .btn { 
        padding: 12px 24px; border-radius: 8px; font-weight: 600; 
        cursor: pointer; transition: all 0.3s; border: none; 
        display: flex; align-items: center; gap: 8px; 
    }
    .btn-primary { 
        background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; 
        box-shadow: 0 4px 12px rgba(59,130,246,0.3); 
    }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(59,130,246,0.4); }
    .btn-secondary { 
        background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; 
        text-decoration: none; 
    }
    .btn-secondary:hover { background: #e2e8f0; transform: translateY(-2px); }
    .info-text { font-size: 12px; color: #64748b; margin-top: 5px; }
    @media (max-width: 768px) { 
        .form-grid { grid-template-columns: 1fr; } 
        .time-container { flex-direction: column; gap: 10px; } 
        .time-separator { transform: rotate(90deg); } 
        .preview-grid { grid-template-columns: 1fr; } 
        .form-actions { flex-direction: column; } 
        .btn { width: 100%; justify-content: center; } 
    }
</style>

<script>
    // SHIFT FORM ENHANCEMENTS - 40 LINES
    document.addEventListener('DOMContentLoaded', function() {
        const namaInput = document.querySelector('input[name="nama_shift"]');
        const jamMulai = document.querySelector('input[name="jam_mulai"]');
        const jamSelesai = document.querySelector('input[name="jam_selesai"]');
        const durationEl = document.createElement('div');
        const previewEl = document.createElement('div');
        
        // Create duration display
        durationEl.className = 'duration-display';
        durationEl.innerHTML = `
            <i class="fas fa-clock" style="color:#3b82f6"></i>
            <span>Durasi Shift:</span>
            <span class="duration-value">0 jam</span>
            <span style="margin-left:auto; font-size:12px; color:#64748b">
                <i class="fas fa-info-circle"></i> Durasi akan otomatis terhitung
            </span>
        `;
        jamSelesai.parentElement.appendChild(durationEl);
        
        // Create preview container
        previewEl.className = 'shift-preview';
        previewEl.innerHTML = `
            <div class="preview-title">
                <i class="fas fa-eye"></i>Preview Shift
            </div>
            <div class="preview-grid">
                <div class="preview-item">
                    <div class="preview-label">Jenis Shift</div>
                    <div class="preview-value" id="previewType">-</div>
                </div>
                <div class="preview-item">
                    <div class="preview-label">Jam Kerja</div>
                    <div class="preview-value" id="previewHours">-</div>
                </div>
                <div class="preview-item">
                    <div class="preview-label">Durasi</div>
                    <div class="preview-value" id="previewDuration">-</div>
                </div>
            </div>
            <div id="shiftBadge" style="text-align:center; margin-top:15px;"></div>
        `;
        document.querySelector('.form-card').appendChild(previewEl);
        
        // Update preview function
        function updatePreview() {
            const start = jamMulai.value;
            const end = jamSelesai.value;
            const nama = namaInput.value;
            
            if (start && end) {
                // Calculate duration
                const startHour = parseInt(start.split(':')[0]);
                const endHour = parseInt(end.split(':')[0]);
                let duration = endHour - startHour;
                if (duration < 0) duration += 24;
                
                // Update duration display
                durationEl.querySelector('.duration-value').textContent = `${duration} jam`;
                
                // Update preview
                document.getElementById('previewHours').textContent = `${start} - ${end}`;
                document.getElementById('previewDuration').textContent = `${duration} jam`;
                document.getElementById('previewType').textContent = nama || 'Shift Baru';
                
                // Determine shift type
                const badgeEl = document.getElementById('shiftBadge');
                let badgeClass = 'badge-malam';
                let badgeIcon = '<i class="fas fa-moon"></i>';
                let badgeText = 'Shift Malam';
                
                if (startHour < 12) {
                    badgeClass = 'badge-pagi';
                    badgeIcon = '<i class="fas fa-sun"></i>';
                    badgeText = 'Shift Pagi';
                } else if (startHour >= 12 && startHour < 17) {
                    badgeClass = 'badge-malam';
                    badgeIcon = '<i class="fas fa-sun"></i>';
                    badgeText = 'Shift Siang';
                }
                
                badgeEl.innerHTML = `<span class="shift-type-badge ${badgeClass}">${badgeIcon} ${badgeText}</span>`;
            }
        }
        
        // Event listeners
        [jamMulai, jamSelesai, namaInput].forEach(input => {
            input.addEventListener('input', updatePreview);
            input.addEventListener('change', updatePreview);
        });
        
        // Form submission
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const start = jamMulai.value;
            const end = jamSelesai.value;
            
            if (start && end) {
                const startHour = parseInt(start.split(':')[0]);
                const endHour = parseInt(end.split(':')[0]);
                let duration = endHour - startHour;
                if (duration < 0) duration += 24;
                
                if (duration <= 0) {
                    e.preventDefault();
                    alert('Jam selesai harus setelah jam mulai!');
                    return false;
                }
                
                if (duration > 12) {
                    if (!confirm(`Durasi shift ${duration} jam cukup panjang. Lanjutkan?`)) {
                        e.preventDefault();
                        return false;
                    }
                }
            }
            
            // Show loading
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            submitBtn.disabled = true;
        });
        
        // Set default times
        if (!jamMulai.value) jamMulai.value = '08:00';
        if (!jamSelesai.value) jamSelesai.value = '17:00';
        updatePreview();
    });
</script>

<div class="form-wrapper">
    <!-- HEADER -->
    <div class="form-title">
        <i class="fas fa-plus-circle"></i>
        Tambah Shift Baru
    </div>
    <p class="form-subtitle">Atur jadwal shift kerja untuk sistem produksi</p>

    <!-- FORM CARD -->
    <div class="form-card">
        <!-- FORM -->
        <form action="{{ route('shift.store') }}" method="POST">
            @csrf

            <!-- NAMA SHIFT -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-tag"></i>Nama Shift
                </label>
                <input type="text"
                       name="nama_shift"
                       class="form-input"
                       placeholder="Contoh: Shift Pagi, Shift 1, Shift A"
                       required>
                <div class="info-text">
                    <i class="fas fa-info-circle"></i> Beri nama yang mudah diingat untuk shift ini
                </div>
            </div>

            <!-- JAM MULAI & SELESAI -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-clock"></i>Jam Kerja
                </label>
                <div class="time-container">
                    <div class="time-group">
                        <div class="form-label" style="font-size: 12px;">Mulai</div>
                        <input type="time"
                               name="jam_mulai"
                               class="form-input"
                               required>
                    </div>
                    <div class="time-separator">→</div>
                    <div class="time-group">
                        <div class="form-label" style="font-size: 12px;">Selesai</div>
                        <input type="time"
                               name="jam_selesai"
                               class="form-input"
                               required>
                    </div>
                </div>
                <div class="info-text">
                    <i class="fas fa-info-circle"></i> Pastikan jam selesai setelah jam mulai
                </div>
            </div>

            <!-- FORM ACTIONS -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>Simpan Shift
                </button>
                <a href="{{ route('shift.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection