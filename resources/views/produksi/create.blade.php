@extends('layouts.app')

@section('title', 'Tambah Produksi')

@section('content')
<style>
    /* PRODUCTION FORM STYLING - 50 LINES */
    .form-wrapper { max-width: 800px; margin: 0 auto; }
    .form-title { 
        font-size: 26px; font-weight: 700; color: #1e293b; 
        display: flex; align-items: center; gap: 12px; margin-bottom: 10px; 
    }
    .form-title i { color: #10b981; font-size: 24px; }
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
    .form-label i { color: #10b981; width: 16px; }
    .form-input, .form-select, .form-textarea { 
        width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; 
        border-radius: 8px; font-size: 14px; color: #1e293b; 
        background: #f8fafc; transition: all 0.3s; 
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus { 
        outline: none; border-color: #10b981; background: white; 
        box-shadow: 0 0 0 4px rgba(16,185,129,0.1); 
    }
    .quantity-group { 
        background: #f8fafc; padding: 20px; border-radius: 10px; 
        border: 1px solid #e2e8f0; margin-bottom: 25px; 
    }
    .quantity-row { 
        display: grid; grid-template-columns: 1fr 1fr; gap: 20px; 
        margin-bottom: 15px; 
    }
    
    .quantity-value { 
        font-size: 28px; font-weight: 700; text-align: center; 
        padding: 15px; border-radius: 8px; margin-top: 10px; 
    }
    .quantity-good { 
        background: #d1fae5; color: #065f46; border: 2px solid #a7f3d0; 
    }
    .quantity-defect { 
        background: #fee2e2; color: #991b1b; border: 2px solid #fecaca; 
    }
    .quantity-total { 
        background: #dbeafe; color: #1e40af; border: 2px solid #bfdbfe; 
        margin-top: 20px; 
    }
    .yield-indicator { 
        padding: 10px; background: #f0fdf4; border-radius: 8px; 
        border: 1px solid #bbf7d0; margin-top: 15px; text-align: center; 
    }
    .yield-value { 
        font-size: 20px; font-weight: 700; color: #10b981; 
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
    .btn-success { 
        background: linear-gradient(135deg, #10b981, #059669); color: white; 
        box-shadow: 0 4px 12px rgba(16,185,129,0.3); 
    }
    .btn-success:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(16,185,129,0.4); }
    .btn-secondary { 
        background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; 
        text-decoration: none; 
    }
    .btn-secondary:hover { background: #e2e8f0; transform: translateY(-2px); }
    .info-text { font-size: 12px; color: #64748b; margin-top: 5px; }
    .select-option { display: flex; align-items: center; gap: 10px; padding: 8px; }
    .option-icon { 
        width: 32px; height: 32px; border-radius: 6px; 
        display: flex; align-items: center; justify-content: center; 
        font-size: 14px; color: white; 
    }
    .option-info { flex: 1; }
    .option-name { font-weight: 600; font-size: 14px; color: #1e293b; }
    .option-desc { font-size: 11px; color: #64748b; }
    @media (max-width: 768px) { 
        .form-grid { grid-template-columns: 1fr; } 
        .quantity-row { grid-template-columns: 1fr; } 
        .form-actions { flex-direction: column; } 
        .btn { width: 100%; justify-content: center; } 
    }
</style>

<script>
    // PRODUCTION FORM ENHANCEMENTS - 40 LINES
    document.addEventListener('DOMContentLoaded', function() {
        const qtyGood = document.querySelector('input[name="qty_good"]');
        const qtyDefect = document.querySelector('input[name="qty_defect"]');
        const totalInput = document.querySelector('input[name="total_produksi"]');
        const yieldEl = document.createElement('div');
        
        // Create yield indicator
        yieldEl.className = 'yield-indicator';
        yieldEl.innerHTML = `
            <div style="font-size: 12px; color: #64748b; margin-bottom: 5px;">
                <i class="fas fa-chart-line"></i> Yield Rate
            </div>
            <div>
                <span class="yield-value">0%</span>
                <div style="font-size: 11px; color: #94a3b8;">
                    <i class="fas fa-info-circle"></i> Rasio produk baik
                </div>
            </div>
        `;
        
        // Add after total input
        if (totalInput) {
            totalInput.parentElement.appendChild(yieldEl);
        }
        
        // Calculate total and yield
        function calculateTotals() {
            const good = parseInt(qtyGood.value) || 0;
            const defect = parseInt(qtyDefect.value) || 0;
            const total = good + defect;
            
            // Update total input
            if (totalInput) {
                totalInput.value = total;
                
                // Update total display
                const totalDisplay = document.querySelector('.quantity-total');
                if (totalDisplay) totalDisplay.textContent = total;
            }
            
            // Calculate yield
            let yieldPercent = 0;
            if (total > 0) {
                yieldPercent = Math.round((good / total) * 100);
            }
            
            // Update yield indicator
            const yieldValue = yieldEl.querySelector('.yield-value');
            yieldValue.textContent = `${yieldPercent}%`;
            
            // Color coding for yield
            if (yieldPercent >= 95) {
                yieldEl.style.background = '#d1fae5';
                yieldEl.style.borderColor = '#86efac';
                yieldValue.style.color = '#065f46';
            } else if (yieldPercent >= 85) {
                yieldEl.style.background = '#fef3c7';
                yieldEl.style.borderColor = '#fde68a';
                yieldValue.style.color = '#92400e';
            } else {
                yieldEl.style.background = '#fee2e2';
                yieldEl.style.borderColor = '#fecaca';
                yieldValue.style.color = '#991b1b';
            }
            
            // Update good/defect displays
            const goodDisplay = document.querySelector('.quantity-good');
            const defectDisplay = document.querySelector('.quantity-defect');
            if (goodDisplay) goodDisplay.textContent = good;
            if (defectDisplay) defectDisplay.textContent = defect;
            
            return { good, defect, total, yieldPercent };
        }
        
        // Event listeners for quantity inputs
        if (qtyGood && qtyDefect) {
            qtyGood.addEventListener('input', calculateTotals);
            qtyDefect.addEventListener('input', calculateTotals);
            
            // Set default values
            if (!qtyGood.value) qtyGood.value = '100';
            if (!qtyDefect.value) qtyDefect.value = '5';
            calculateTotals();
        }
        
        // Enhance select options
        document.querySelectorAll('.form-select').forEach(select => {
            const options = select.querySelectorAll('option');
            options.forEach(option => {
                if (option.value) {
                    const icon = document.createElement('span');
                    icon.className = 'option-icon';
                    
                    // Set icon based on select name
                    if (select.name === 'produk_id') {
                        icon.style.background = '#3b82f6';
                        icon.innerHTML = '<i class="fas fa-box"></i>';
                    } else if (select.name === 'mesin_id') {
                        icon.style.background = '#ef4444';
                        icon.innerHTML = '<i class="fas fa-cog"></i>';
                    } else if (select.name === 'shift_id') {
                        icon.style.background = '#f59e0b';
                        icon.innerHTML = '<i class="fas fa-clock"></i>';
                    }
                    
                    const info = document.createElement('div');
                    info.className = 'option-info';
                    
                    const name = document.createElement('div');
                    name.className = 'option-name';
                    name.textContent = option.textContent;
                    
                    info.appendChild(name);
                    
                    const optionWrapper = document.createElement('div');
                    optionWrapper.className = 'select-option';
                    optionWrapper.appendChild(icon);
                    optionWrapper.appendChild(info);
                    
                    // Store original text
                    option.dataset.originalText = option.textContent;
                    option.textContent = '';
                    option.appendChild(optionWrapper);
                }
            });
        });
        
        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const { good, defect, total, yieldPercent } = calculateTotals();
            
            // Validate yield
            if (yieldPercent < 70) {
                if (!confirm(`Yield rate ${yieldPercent}% cukup rendah. Lanjutkan?`)) {
                    e.preventDefault();
                    return false;
                }
            }
            
            // Validate defect percentage
            const defectPercent = total > 0 ? Math.round((defect / total) * 100) : 0;
            if (defectPercent > 30) {
                if (!confirm(`Defect rate ${defectPercent}% sangat tinggi. Lanjutkan?`)) {
                    e.preventDefault();
                    return false;
                }
            }
            
            // Show loading
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            submitBtn.disabled = true;
        });
    });
</script>

<div class="form-wrapper">
    <!-- HEADER -->
    <div class="form-title">
        <i class="fas fa-plus-circle"></i>
        Tambah Produksi Baru
    </div>
    <p class="form-subtitle">Catat hasil produksi harian dengan detail</p>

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
        <form action="{{ route('produksi.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <!-- TANGGAL -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-calendar"></i>Tanggal Produksi
                    </label>
                    <input type="date"
                           name="tanggal"
                           class="form-input"
                           value="{{ date('Y-m-d') }}"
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
                        @foreach ($shift as $item)
                        <option value="{{ $item->id_shift }}">
                            {{ $item->nama_shift }} ({{ $item->jam_mulai }} - {{ $item->jam_selesai }})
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
                    @foreach ($produk as $item)
                    <option value="{{ $item->id_produk }}">
                        {{ $item->nama_produk }} ({{ $item->kode_produk }})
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
                    @foreach ($mesin as $item)
                    <option value="{{ $item->id_mesin }}">
                        {{ $item->nama_mesin }} ({{ $item->kode_mesin }})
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
                               class="form-input"
                               placeholder="Jumlah produk baik"
                               min="0"
                               required>
                        <div class="quantity-value quantity-good">0</div>
                    </div>
                    
                    <div class="quantity-item">
                        <label class="form-label" style="font-size: 13px;">
                            <i class="fas fa-times-circle" style="color:#ef4444"></i>Qty Defect
                        </label>
                        <input type="number"
                               name="qty_defect"
                               class="form-input"
                               placeholder="Jumlah produk cacat"
                               min="0"
                               required>
                        <div class="quantity-value quantity-defect">0</div>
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
                    <div class="quantity-value quantity-total">0</div>
                </div>
            </div>

            <!-- FORM ACTIONS -->
            <div class="form-actions">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i>Simpan Produksi
                </button>
                <a href="{{ route('produksi.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection