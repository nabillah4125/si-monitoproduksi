@extends('layouts.app')

@section('title', 'Edit Shift')

@section('content')
<style>
    /* EDIT SHIFT FORM STYLING - 50 LINES */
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
    .current-shift-info { 
        background: #f8fafc; padding: 20px; border-radius: 10px; 
        border: 1px solid #e2e8f0; margin-bottom: 25px; 
        border-left: 4px solid #3b82f6; 
    }
    .info-title { 
        font-weight: 600; color: #475569; margin-bottom: 15px; 
        display: flex; align-items: center; gap: 8px; 
    }
    .info-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
    .info-item { text-align: center; }
    .info-label { font-size: 12px; color: #64748b; margin-bottom: 5px; }
    .info-value { font-weight: 700; color: #1e293b; font-size: 16px; }
    .shift-badge { 
        display: inline-block; padding: 6px 12px; border-radius: 20px; 
        font-size: 12px; font-weight: 600; margin-top: 10px; 
    }
    .badge-pagi { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge-malam { background: #e0e7ff; color: #3730a3; border: 1px solid #c7d2fe; }
    .badge-siang { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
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
    .change-indicator { 
        font-size: 11px; padding: 3px 8px; border-radius: 10px; 
        background: #fef3c7; color: #92400e; margin-left: 8px; 
        display: none; 
    }
    @media (max-width: 768px) { 
        .time-container { flex-direction: column; gap: 10px; } 
        .time-separator { transform: rotate(90deg); } 
        .info-grid { grid-template-columns: 1fr; } 
        .form-actions { flex-direction: column; } 
        .btn { width: 100%; justify-content: center; } 
    }
</style>

<script>
    // EDIT SHIFT ENHANCEMENTS - 40 LINES
    document.addEventListener('DOMContentLoaded', function() {
        const namaInput = document.querySelector('input[name="nama_shift"]');
        const jamMulai = document.querySelector('input[name="jam_mulai"]');
        const jamSelesai = document.querySelector('input[name="jam_selesai"]');
        const durationEl = document.createElement('div');
        const originalValues = {
            nama: namaInput.value,
            mulai: jamMulai.value,
            selesai: jamSelesai.value
        };
        
        // Create duration display
        durationEl.className = 'duration-display';
        durationEl.innerHTML = `
            <i class="fas fa-clock" style="color:#3b82f6"></i>
            <span>Durasi Shift:</span>
            <span class="duration-value">${calculateDuration()}</span>
            <span style="margin-left:auto; font-size:12px; color:#64748b">
                <i class="fas fa-info-circle"></i> Durasi saat ini
            </span>
        `;
        jamSelesai.parentElement.appendChild(durationEl);
        
        // Calculate current duration
        function calculateDuration() {
            const start = jamMulai.value || originalValues.mulai;
            const end = jamSelesai.value || originalValues.selesai;
            
            if (start && end) {
                const startHour = parseInt(start.split(':')[0]);
                const endHour = parseInt(end.split(':')[0]);
                let duration = endHour - startHour;
                if (duration < 0) duration += 24;
                return `${duration} jam`;
            }
            return '0 jam';
        }
        
        // Update duration on change
        function updateDuration() {
            const durationValue = calculateDuration();
            durationEl.querySelector('.duration-value').textContent = durationValue;
            
            // Show change indicator
            const hasChanged = 
                namaInput.value !== originalValues.nama ||
                jamMulai.value !== originalValues.mulai ||
                jamSelesai.value !== originalValues.selesai;
                
            document.querySelectorAll('.change-indicator').forEach(el => {
                el.style.display = hasChanged ? 'inline-block' : 'none';
            });
        }
        
        // Add change indicators
        [namaInput, jamMulai, jamSelesai].forEach(input => {
            const indicator = document.createElement('span');
            indicator.className = 'change-indicator';
            indicator.textContent = 'Berubah';
            indicator.title = 'Nilai telah diubah dari data asli';
            input.parentElement.appendChild(indicator);
            
            input.addEventListener('input', updateDuration);
            input.addEventListener('change', updateDuration);
        });
        
        // Determine shift type badge
        function getShiftType(startTime) {
            const hour = parseInt(startTime.split(':')[0]);
            if (hour < 12) return {class: 'badge-pagi', icon: 'fa-sun', text: 'Shift Pagi'};
            if (hour < 17) return {class: 'badge-siang', icon: 'fa-sun', text: 'Shift Siang'};
            return {class: 'badge-malam', icon: 'fa-moon', text: 'Shift Malam'};
        }
        
        // Update current shift info badge
        const currentType = getShiftType(originalValues.mulai);
        const currentBadge = document.querySelector('.current-badge');
        if (currentBadge) {
            currentBadge.className = `shift-badge ${currentType.class}`;
            currentBadge.innerHTML = `<i class="fas ${currentType.icon}"></i> ${currentType.text}`;
        }
        
        // Form validation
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
            }
            
            // Show loading
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memperbarui...';
            submitBtn.disabled = true;
            
            // Re-enable after 3s if error
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });
        
        // Initial update
        updateDuration();
    });
</script>

<div class="form-wrapper">
    <!-- HEADER -->
    <div class="form-title">
        <i class="fas fa-edit"></i>
        Edit Data Shift
    </div>
    <p class="form-subtitle">Perbarui informasi shift kerja</p>

    <!-- FORM CARD -->
    <div class="form-card">
        <!-- CURRENT SHIFT INFO -->
        <div class="current-shift-info">
            <div class="info-title">
                <i class="fas fa-info-circle"></i>Informasi Shift Saat Ini
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Nama Shift</div>
                    <div class="info-value">{{ $shift->nama_shift }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Jam Kerja</div>
                    <div class="info-value">{{ $shift->jam_mulai }} - {{ $shift->jam_selesai }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Durasi</div>
                    <div class="info-value">
                        @php
                            $start = (int)explode(':', $shift->jam_mulai)[0];
                            $end = (int)explode(':', $shift->jam_selesai)[0];
                            $duration = $end - $start;
                            if ($duration < 0) $duration += 24;
                            echo $duration . ' jam';
                        @endphp
                    </div>
                </div>
            </div>
            <div style="text-align: center; margin-top: 15px;">
                <span class="shift-badge current-badge">
                    <i class="fas fa-clock"></i> Loading...
                </span>
            </div>
        </div>

        <!-- EDIT FORM -->
        <form action="{{ route('shift.update', $shift->id_shift) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- NAMA SHIFT -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-tag"></i>Nama Shift
                </label>
                <input type="text"
                       name="nama_shift"
                       value="{{ old('nama_shift', $shift->nama_shift) }}"
                       class="form-input"
                       placeholder="Contoh: Shift Pagi, Shift 1"
                       required>
                <div class="info-text">
                    <i class="fas fa-info-circle"></i> Beri nama yang mudah diingat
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
                               value="{{ old('jam_mulai', $shift->jam_mulai) }}"
                               class="form-input"
                               required>
                    </div>
                    <div class="time-separator">→</div>
                    <div class="time-group">
                        <div class="form-label" style="font-size: 12px;">Selesai</div>
                        <input type="time"
                               name="jam_selesai"
                               value="{{ old('jam_selesai', $shift->jam_selesai) }}"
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
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save"></i>Update Shift
                </button>
                <a href="{{ route('shift.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection