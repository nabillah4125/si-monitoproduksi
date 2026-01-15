@extends('layouts.app')

@section('title', 'Edit Produksi')

@section('content')
<style>
    /* EDIT PRODUCTION FORM STYLING - 50 LINES */
    .form-wrapper { max-width: 800px; margin: 0 auto; }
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
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .form-group { margin-bottom: 25px; }
    .form-label { 
        display: block; font-weight: 600; color: #475569; margin-bottom: 8px; 
        font-size: 14px; display: flex; align-items: center; gap: 8px; 
    }
    .form-label i { color: #f59e0b; width: 16px; }
    .form-input, .form-select, .form-textarea { 
        width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; 
        border-radius: 8px; font-size: 14px; color: #1e293b; 
        background: #f8fafc; transition: all 0.3s; 
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus { 
        outline: none; border-color: #f59e0b; background: white; 
        box-shadow: 0 0 0 4px rgba(245,158,11,0.1); 
    }
    .current-production-info { 
        background: #f8fafc; padding: 20px; border-radius: 10px; 
        border: 1px solid #e2e8f0; margin-bottom: 25px; 
        border-left: 4px solid #10b981; 
    }
    .info-title { 
        font-weight: 600; color: #475569; margin-bottom: 15px; 
        display: flex; align-items: center; gap: 8px; 
    }
    .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
    .info-label { font-size: 12px; color: #64748b; margin-bottom: 5px; }
    .info-value { font-weight: 700; color: #1e293b; font-size: 15px; }
    .info-badge { 
        display: inline-block; padding: 4px 10px; border-radius: 20px; 
        font-size: 11px; font-weight: 600; margin-left: 8px; 
    }
    .badge-yield-high { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
    .badge-yield-medium { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge-yield-low { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .quantity-group { 
        background: #f8fafc; padding: 20px; border-radius: 10px; 
        border: 1px solid #e2e8f0; margin-bottom: 25px; 
    }
    .quantity-row { 
        display: grid; grid-template-columns: 1fr 1fr; gap: 20px; 
        margin-bottom: 15px; 
    }
 
    .quantity-display { 
        font-size: 28px; font-weight: 700; text-align: center; 
        padding: 15px; border-radius: 8px; margin-top: 10px; 
    }
    .display-good { 
        background: #d1fae5; color: #065f46; border: 2px solid #a7f3d0; 
    }
    .display-defect { 
        background: #fee2e2; color: #991b1b; border: 2px solid #fecaca; 
    }
    .display-total { 
        background: #dbeafe; color: #1e40af; border: 2px solid #bfdbfe; 
        margin-top: 20px; 
    }
    .yield-indicator { 
        padding: 10px; background: #fef3c7; border-radius: 8px; 
        border: 1px solid #fde68a; margin-top: 15px; text-align: center; 
    }
    .yield-value { 
        font-size: 20px; font-weight: 700; color: #92400e; 
        margin: 0 5px; 
    }
    .error-container { 
        background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; 
        padding: 20px; margin-bottom: 25px; 
    }
    .error-title { 
        font-weight: 700; color: #991b1b; margin-bottom: 10px; 
        display: flex; align-items: center; gap: 8px; 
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
    .change-indicator { 
        font-size: 11px; padding: 3px 8px; border-radius: 10px; 
        background: #fef3c7; color: #92400e; margin-left: 8px; 
        display: none; 
    }
    @media (max-width: 768px) { 
        .form-grid { grid-template-columns: 1fr; } 
        .info-grid { grid-template-columns: 1fr; } 
        .quantity-row { grid-template-columns: 1fr; } 
        .form-actions { flex-direction: column; } 
        .btn { width: 100%; justify-content: center; } 
    }
</style>

<script>
    // EDIT PRODUCTION ENHANCEMENTS - 40 LINES
    document.addEventListener('DOMContentLoaded', function() {
        const qtyGood = document.querySelector('input[name="qty_good"]');
        const qtyDefect = document.querySelector('input[name="qty_defect"]');
        const totalInput = document.querySelector('input[name="total_produksi"]');
        const originalValues = {
            tanggal: document.querySelector('input[name="tanggal"]').value,
            produk: document.querySelector('select[name="produk_id"]').value,
            mesin: document.querySelector('select[name="mesin_id"]').value,
            shift: document.querySelector('select[name="shift_id"]').value,
            good: qtyGood.value,
            defect: qtyDefect.value
        };
        
        // Create yield indicator
        const yieldEl = document.createElement('div');
        yieldEl.className = 'yield-indicator';
        yieldEl.innerHTML = `
            <div style="font-size: 12px; color: #64748b; margin-bottom: 5px;">
                <i class="fas fa-chart-line"></i> Yield Rate
            </div>
            <div>
                <span class="yield-value">${calculateYield()}%</span>
                <div style="font-size: 11px; color: #94a3b8;">
                    <i class="fas fa-info-circle"></i> Rasio produk baik
                </div>
            </div>
        `;
        totalInput.parentElement.appendChild(yieldEl);
        
        // Calculate yield function
        function calculateYield() {
            const good = parseInt(qtyGood.value) || 0;
            const defect = parseInt(qtyDefect.value) || 0;
            const total = good + defect;
            return total > 0 ? Math.round((good / total) * 100) : 0;
        }
        
        // Update displays and totals
        function updateCalculations() {
            const good = parseInt(qtyGood.value) || 0;
            const defect = parseInt(qtyDefect.value) || 0;
            const total = good + defect;
            
            // Update total input
            totalInput.value = total;
            
            // Update displays
            const goodDisplay = document.querySelector('.display-good');
            const defectDisplay = document.querySelector('.display-defect');
            const totalDisplay = document.querySelector('.display-total');
            
            if (goodDisplay) goodDisplay.textContent = good;
            if (defectDisplay) defectDisplay.textContent = defect;
            if (totalDisplay) totalDisplay.textContent = total;
            
            // Update yield
            const yieldPercent = calculateYield();
            const yieldValue = yieldEl.querySelector('.yield-value');
            yieldValue.textContent = `${yieldPercent}%`;
            
            // Update yield color
            if (yieldPercent >= 95) {
                yieldEl.className = 'yield-indicator';
                yieldEl.style.background = '#d1fae5';
                yieldEl.style.borderColor = '#86efac';
                yieldValue.style.color = '#065f46';
            } else if (yieldPercent >= 85) {
                yieldEl.className = 'yield-indicator';
                yieldEl.style.background = '#fef3c7';
                yieldEl.style.borderColor = '#fde68a';
                yieldValue.style.color = '#92400e';
            } else {
                yieldEl.className = 'yield-indicator';
                yieldEl.style.background = '#fee2e2';
                yieldEl.style.borderColor = '#fecaca';
                yieldValue.style.color = '#991b1b';
            }
            
            return { good, defect, total, yieldPercent };
        }
        
        // Check for changes
        function checkChanges() {
            const current = {
                tanggal: document.querySelector('input[name="tanggal"]').value,
                produk: document.querySelector('select[name="produk_id"]').value,
                mesin: document.querySelector('select[name="mesin_id"]').value,
                shift: document.querySelector('select[name="shift_id"]').value,
                good: qtyGood.value,
                defect: qtyDefect.value
            };
            
            const hasChanged = 
                current.tanggal !== originalValues.tanggal ||
                current.produk !== originalValues.produk ||
                current.mesin !== originalValues.mesin ||
                current.shift !== originalValues.shift ||
                current.good !== originalValues.good ||
                current.defect !== originalValues.defect;
            
            document.querySelectorAll('.change-indicator').forEach(el => {
                el.style.display = hasChanged ? 'inline-block' : 'none';
            });
            
            return hasChanged;
        }
        
        // Add change indicators
        const inputs = [
            document.querySelector('input[name="tanggal"]'),
            document.querySelector('select[name="produk_id"]'),
            document.querySelector('select[name="mesin_id"]'),
            document.querySelector('select[name="shift_id"]'),
            qtyGood,
            qtyDefect
        ];
        
        inputs.forEach(input => {
            if (input) {
                const indicator = document.createElement('span');
                indicator.className = 'change-indicator';
                indicator.textContent = 'Berubah';
                indicator.title = 'Nilai telah diubah dari data asli';
                input.parentElement.appendChild(indicator);
                
                input.addEventListener('input', function() {
                    if (input === qtyGood || input === qtyDefect) {
                        updateCalculations();
                    }
                    checkChanges();
                });
                input.addEventListener('change', checkChanges);
            }
        });
        
        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const { yieldPercent } = updateCalculations();
            
            // Check if no changes
            if (!checkChanges()) {
                e.preventDefault();
                if (!confirm('Tidak ada perubahan yang dilakukan. Tetap lanjutkan?')) {
                    return false;
                }
            }
            
            // Yield validation
            if (yieldPercent < 70) {
                if (!confirm(`Yield rate ${yieldPercent}% cukup rendah. Lanjutkan?`)) {
                    e.preventDefault();
                    return false;
                }
            }
            
            // Show loading
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memperbarui...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });
        
        // Initial update
        updateCalculations();
        checkChanges();
    });
</script>

<div class="form-wrapper">
    <!-- HEADER -->
    <div class="form-title">
        <i class="fas fa-edit"></i>
        Edit Data Produksi
    </div>
    <p class="form-subtitle">Perbarui informasi hasil produksi</p>

    <!-- FORM CARD -->
    <div class="form-card">
        <!-- CURRENT PRODUCTION INFO -->
        <div class="current-production-info">
            <div class="info-title">
                <i class="fas fa-info-circle"></i>Informasi Produksi Saat Ini
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Tanggal</div>
                    <div class="info-value">{{ $produksi->tanggal }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Produk</div>
                    <div class="info-value">{{ optional($produksi->produk)->nama_produk }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Mesin</div>
                    <div class="info-value">{{ optional($produksi->mesin)->nama_mesin }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Shift</div>
                    <div class="info-value">{{ optional($produksi->shift)->nama_shift }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Qty Good</div>
                    <div class="info-value">{{ number_format($produksi->qty_good) }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Qty Defect</div>
                    <div class="info-value">{{ number_format($produksi->qty_defect) }}</div>
                </div>
            </div>
            @php
                $yield = $produksi->total_produksi > 0 ? 
                    round(($produksi->qty_good / $produksi->total_produksi) * 100) : 0;
                $badgeClass = 'badge-yield-high';
                if ($yield < 85) $badgeClass = 'badge-yield-low';
                else if ($yield < 95) $badgeClass = 'badge-yield-medium';
            @endphp
            <div style="text-align: center; margin-top: 15px;">
                <span class="info-badge {{ $badgeClass }}">
                    <i class="fas fa-chart-line"></i> Yield: {{ $yield }}%
                </span>
            </div>
        </div>

        <!-- ERROR MESSAGES -->
        @if ($errors->any())
        <div class="error-container">
            <div class="error-title">
                <i class="fas fa-exclamation-circle"></i>
                Terdapat kesalahan
            </div>
            <ul style="list-style: none; padding-left: 0;">
                @foreach ($errors->all() as $error)
                <li style="color: #dc2626; margin-bottom: 8px; font-size: 13px; padding-left: 20px; position: relative;">
                    <span style="position: absolute; left: 0; color: #ef4444;">⚠</span>
                    {{ $error }}
                </li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- EDIT FORM -->
        <form action="{{ route('produksi.update', $produksi->id_produksi) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <!-- TANGGAL -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-calendar"></i>Tanggal Produksi
                    </label>
                    <input type="date"
                           name="tanggal"
                           value="{{ old('tanggal', $produksi->tanggal) }}"
                           class="form-input"
                           required>
                    <div class="info-text">
                        <i class="fas fa-info-circle"></i> Tanggal produksi dilakukan
                    </div>
                </div>

                <!-- SHIFT -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-clock"></i>Shift
                    </label>
                    <select name="shift_id" class="form-select" required>
                        <option value="">-- Pilih Shift --</option>
                        @foreach ($shift as $s)
                        <option value="{{ $s->id_shift }}" {{ old('shift_id', $produksi->shift_id) == $s->id_shift ? 'selected' : '' }}>
                            {{ $s->nama_shift }} ({{ $s->jam_mulai }} - {{ $s->jam_selesai }})
                        </option>
                        @endforeach
                    </select>
                    <div class="info-text">
                        <i class="fas fa-info-circle"></i> Pilih shift produksi
                    </div>
                </div>
            </div>

            <!-- PRODUK -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-box"></i>Produk
                </label>
                <select name="produk_id" class="form-select" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($produk as $p)
                    <option value="{{ $p->id_produk }}" {{ old('produk_id', $produksi->produk_id) == $p->id_produk ? 'selected' : '' }}>
                        {{ $p->kode_produk }} - {{ $p->nama_produk }}
                    </option>
                    @endforeach
                </select>
                <div class="info-text">
                    <i class="fas fa-info-circle"></i> Pilih produk yang diproduksi
                </div>
            </div>

            <!-- MESIN -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-cog"></i>Mesin
                </label>
                <select name="mesin_id" class="form-select" required>
                    <option value="">-- Pilih Mesin --</option>
                    @foreach ($mesin as $m)
                    <option value="{{ $m->id_mesin }}" {{ old('mesin_id', $produksi->mesin_id) == $m->id_mesin ? 'selected' : '' }}>
                        {{ $m->kode_mesin }} - {{ $m->nama_mesin }}
                    </option>
                    @endforeach
                </select>
                <div class="info-text">
                    <i class="fas fa-info-circle"></i> Pilih mesin yang digunakan
                </div>
            </div>

            <!-- QUANTITY SECTION -->
            <div class="quantity-group">
                <label class="form-label">
                    <i class="fas fa-chart-bar"></i>Hasil Produksi
                </label>
                
                <div class="quantity-row">
                    <div class="quantity-item">
                        <label class="form-label" style="font-size: 13px;">
                            <i class="fas fa-check-circle" style="color:#10b981"></i>Qty Good
                        </label>
                        <input type="number"
                               name="qty_good"
                               value="{{ old('qty_good', $produksi->qty_good) }}"
                               class="form-input"
                               placeholder="Jumlah produk baik"
                               min="0"
                               required>
                        <div class="quantity-display display-good">{{ $produksi->qty_good }}</div>
                    </div>
                    
                    <div class="quantity-item">
                        <label class="form-label" style="font-size: 13px;">
                            <i class="fas fa-times-circle" style="color:#ef4444"></i>Qty Defect
                        </label>
                        <input type="number"
                               name="qty_defect"
                               value="{{ old('qty_defect', $produksi->qty_defect) }}"
                               class="form-input"
                               placeholder="Jumlah produk cacat"
                               min="0"
                               required>
                        <div class="quantity-display display-defect">{{ $produksi->qty_defect }}</div>
                    </div>
                </div>
                
                <!-- TOTAL PRODUKSI -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" style="font-size: 13px;">
                        <i class="fas fa-calculator"></i>Total Produksi
                    </label>
                    <input type="number"
                           name="total_produksi"
                           class="form-input"
                           readonly
                           required>
                    <div class="quantity-display display-total">{{ $produksi->total_produksi }}</div>
                </div>
            </div>

            <!-- FORM ACTIONS -->
            <div class="form-actions">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save"></i>Update Produksi
                </button>
                <a href="{{ route('produksi.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection