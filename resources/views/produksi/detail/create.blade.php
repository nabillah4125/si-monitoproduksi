@extends('layouts.app')

@section('title', 'Tambah Defect - ' . $produksi->produk->nama_produk)

@section('content')
<style>
    /* FORM CONTAINER */
    .defect-form-wrapper {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        animation: fadeIn 0.5s ease;
    }

    /* HEADER SECTION */
    .form-header {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        padding: 30px;
        border-radius: 16px 16px 0 0;
        color: white;
        margin-bottom: -10px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(239, 68, 68, 0.2);
    }

    .form-header::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: translate(40%, -40%);
    }

    .header-title {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 15px;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .header-title i {
        font-size: 32px;
    }

    .header-subtitle {
        font-size: 16px;
        opacity: 0.9;
        margin-left: 51px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* PRODUCTION INFO */
    .production-info {
        background: white;
        padding: 20px;
        border-radius: 12px;
        border: 2px solid #fee2e2;
        margin: 20px 0;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        background: #fef2f2;
        border-radius: 8px;
    }

    .info-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .info-content {
        flex: 1;
    }

    .info-label {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }

    .info-value {
        font-size: 14px;
        color: #1e293b;
        font-weight: 700;
    }

    /* FORM CARD */
    .form-card {
        background: white;
        padding: 40px;
        border-radius: 0 0 16px 16px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        position: relative;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #ef4444, #f97316, #eab308);
        border-radius: 16px 16px 0 0;
    }

    /* FORM STYLES */
    .form-section {
        margin-bottom: 30px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: #ef4444;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: block;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 10px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-label i {
        color: #ef4444;
        width: 18px;
        font-size: 16px;
    }

    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 15px;
        color: #1e293b;
        background: #f8fafc;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-family: 'Inter', sans-serif;
    }

    .form-input:hover,
    .form-select:hover,
    .form-textarea:hover {
        border-color: #cbd5e1;
        background: white;
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #ef4444;
        background: white;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15);
        transform: translateY(-1px);
    }

    /* DEFECT CARD STYLES */
    .defect-card {
        background: white;
        border: 2px solid #fee2e2;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        transition: all 0.3s;
        cursor: pointer;
        position: relative;
    }

    .defect-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(239, 68, 68, 0.1);
        border-color: #fecaca;
    }

    .defect-card.selected {
        border-color: #ef4444;
        background: #fef2f2;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
    }

    .defect-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: #ef4444;
        border-radius: 4px 0 0 4px;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .defect-card.selected::before {
        opacity: 1;
    }

    .defect-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }

    .defect-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .defect-title {
        font-weight: 700;
        font-size: 16px;
        color: #1e293b;
    }

    .defect-code {
        font-size: 12px;
        color: #64748b;
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 4px;
        margin-left: auto;
    }

    .defect-category {
        display: inline-block;
        padding: 4px 12px;
        background: #fef3c7;
        color: #92400e;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .defect-description {
        font-size: 13px;
        color: #64748b;
        line-height: 1.5;
    }

    /* SEVERITY OPTIONS */
    .severity-options {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-top: 15px;
    }

    .severity-option {
        padding: 15px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }

    .severity-option:hover {
        transform: translateY(-3px);
    }

    .severity-option.selected {
        border-color: #ef4444;
        background: #fef2f2;
        box-shadow: 0 5px 15px rgba(239, 68, 68, 0.1);
    }

    .severity-label {
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .severity-description {
        font-size: 11px;
        color: #64748b;
    }

    .severity-minor { border-color: #fde68a; background: #fffbeb; }
    .severity-minor.selected { border-color: #f59e0b; background: #fef3c7; }
    .severity-major { border-color: #fecaca; background: #fef2f2; }
    .severity-major.selected { border-color: #ef4444; background: #fee2e2; }
    .severity-critical { border-color: #fca5a5; background: #fef2f2; }
    .severity-critical.selected { border-color: #dc2626; background: #fee2e2; }

    /* QUANTITY INPUT */
    .quantity-control {
        position: relative;
    }

    .quantity-buttons {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        gap: 5px;
    }

    .quantity-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 18px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .quantity-btn:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    /* FORM ACTIONS */
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 2px solid #f1f5f9;
    }

    .btn {
        padding: 14px 28px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        justify-content: center;
    }

    .btn-save {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
    }

    .btn-save:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(239, 68, 68, 0.4);
    }

    .btn-cancel {
        background: white;
        color: #475569;
        border: 2px solid #e2e8f0;
        text-decoration: none;
    }

    .btn-cancel:hover {
        background: #f8fafc;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .severity-options {
            grid-template-columns: 1fr;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .header-title {
            font-size: 24px;
        }
        
        .info-grid {
            grid-template-columns: 1fr;
        }
    }

    /* ANIMATIONS */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.02); }
        100% { transform: scale(1); }
    }

    /* SUCCESS MESSAGE */
    .alert-success {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        animation: slideInDown 0.5s ease;
        position: relative;
        overflow: hidden;
    }

    .alert-success::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: translate(30%, -30%);
    }

    @keyframes slideInDown {
        from { transform: translateY(-100%); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Defect card selection
        const defectCards = document.querySelectorAll('.defect-card');
        const defectSelect = document.querySelector('select[name="defect_id"]');
        
        defectCards.forEach(card => {
            card.addEventListener('click', function() {
                const defectId = this.dataset.defectId;
                
                // Update select value
                defectSelect.value = defectId;
                
                // Update UI
                defectCards.forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');
                
                // Show animation
                this.style.animation = 'pulse 0.3s ease';
                setTimeout(() => {
                    this.style.animation = '';
                }, 300);
            });
        });
        
        // Severity selection
        const severityOptions = document.querySelectorAll('.severity-option');
        const severitySelect = document.querySelector('select[name="severity"]');
        
        severityOptions.forEach(option => {
            option.addEventListener('click', function() {
                const severity = this.dataset.severity;
                
                // Update select value
                severitySelect.value = severity;
                
                // Update UI
                severityOptions.forEach(o => o.classList.remove('selected'));
                this.classList.add('selected');
            });
        });
        
        // Quantity buttons
        const qtyInput = document.querySelector('input[name="qty"]');
        const incBtn = document.querySelector('.quantity-inc');
        const decBtn = document.querySelector('.quantity-dec');
        
        if (qtyInput && incBtn && decBtn) {
            // Set default value
            if (!qtyInput.value) qtyInput.value = '1';
            
            incBtn.addEventListener('click', () => {
                let value = parseInt(qtyInput.value) || 0;
                qtyInput.value = value + 1;
                highlightInput(qtyInput);
            });
            
            decBtn.addEventListener('click', () => {
                let value = parseInt(qtyInput.value) || 0;
                if (value > 1) {
                    qtyInput.value = value - 1;
                    highlightInput(qtyInput);
                }
            });
        }
        
        function highlightInput(input) {
            input.style.boxShadow = '0 0 0 4px rgba(239, 68, 68, 0.2)';
            input.style.borderColor = '#ef4444';
            
            setTimeout(() => {
                input.style.boxShadow = '';
                input.style.borderColor = '#e2e8f0';
            }, 500);
        }
        
        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const defectId = defectSelect.value;
            const severity = severitySelect.value;
            const qty = qtyInput ? parseInt(qtyInput.value) : 0;
            
            // Validate defect selection
            if (!defectId) {
                e.preventDefault();
                showError('Silakan pilih jenis defect');
                return false;
            }
            
            // Validate severity
            if (!severity) {
                e.preventDefault();
                showError('Silakan pilih severity');
                return false;
            }
            
            // Validate quantity
            if (qty < 1) {
                e.preventDefault();
                showError('Quantity harus minimal 1');
                return false;
            }
            
            // Show loading
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalHTML = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            submitBtn.disabled = true;
            
            // Fallback timeout
            setTimeout(() => {
                submitBtn.innerHTML = originalHTML;
                submitBtn.disabled = false;
            }, 5000);
        });
        
        function showError(message) {
            // Create error toast
            const toast = document.createElement('div');
            toast.textContent = message;
            toast.style.cssText = `
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: linear-gradient(135deg, #ef4444, #dc2626);
                color: white;
                padding: 15px 25px;
                border-radius: 12px;
                box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3);
                z-index: 1000;
                animation: slideIn 0.3s ease;
                font-weight: 600;
                max-width: 300px;
            `;
            
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
        
        // Auto-select if defect already selected
        if (defectSelect.value) {
            const selectedCard = document.querySelector(`.defect-card[data-defect-id="${defectSelect.value}"]`);
            if (selectedCard) {
                selectedCard.classList.add('selected');
            }
        }
        
        // Auto-select if severity already selected
        if (severitySelect.value) {
            const selectedSeverity = document.querySelector(`.severity-option[data-severity="${severitySelect.value}"]`);
            if (selectedSeverity) {
                selectedSeverity.classList.add('selected');
            }
        }
    });
</script>

<div class="defect-form-wrapper">
    <!-- HEADER SECTION -->
    <div class="form-header">
        <div class="header-title">
            <i class="fas fa-exclamation-triangle"></i>
            Tambah Defect Produksi
        </div>
        <div class="header-subtitle">
            <i class="fas fa-info-circle"></i>
            ID Produksi: <strong>{{ $produksi->id_produksi }}</strong> • 
            Tanggal: {{ date('d/m/Y', strtotime($produksi->tanggal)) }}
        </div>
    </div>
    
    <!-- SUCCESS MESSAGE -->
    @if (session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
    @endif
    
    <!-- PRODUCTION INFO -->
    <div class="production-info">
        <div class="info-grid">
            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Produk</div>
                    <div class="info-value">{{ $produksi->produk->nama_produk }}</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-cog"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Mesin</div>
                    <div class="info-value">{{ $produksi->mesin->nama_mesin }}</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Shift</div>
                    <div class="info-value">{{ $produksi->shift->nama_shift }}</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Total Produksi</div>
                    <div class="info-value">{{ number_format($produksi->total_produksi) }} pcs</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- FORM CARD -->
    <div class="form-card">
        <form action="{{ route('produksi.detail.store', $produksi->id_produksi) }}" method="POST">
            @csrf
            
            <!-- LINE PRODUKSI -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-industry"></i>
                    Line Produksi
                </div>
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-conveyor-belt"></i>Pilih Line
                    </label>
                    <select name="line_produksi" class="form-select" required>
                        <option value="">-- Pilih Line --</option>
                        <option value="Line A">Line A</option>
                        <option value="Line B">Line B</option>
                        <option value="Line C">Line C</option>
                        <option value="Line D">Line D</option>
                        <option value="Line E">Line E</option>
                    </select>
                </div>
            </div>
            
            <!-- DEFECT SELECTION -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-bug"></i>
                    Jenis Defect
                </div>
                
                <!-- Card-based selection -->
                <div style="margin-bottom: 20px;">
                    @foreach ($defects as $defect)
                    <div class="defect-card" data-defect-id="{{ $defect->id_defect }}">
                        <div class="defect-header">
                            <div class="defect-icon">
                                <i class="fas fa-exclamation"></i>
                            </div>
                            <div class="defect-title">{{ $defect->nama_defect }}</div>
                            <div class="defect-code">{{ $defect->kode_defect }}</div>
                        </div>
                        <div class="defect-category">{{ $defect->kategori_defect }}</div>
                        @if($defect->deskripsi)
                        <div class="defect-description">
                            {{ $defect->deskripsi }}
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                
                <!-- Hidden select (for form submission) -->
                <select name="defect_id" class="form-select" required style="display: none;">
                    <option value="">-- Pilih Defect --</option>
                    @foreach ($defects as $defect)
                        <option value="{{ $defect->id_defect }}">
                            {{ $defect->kode_defect }} - {{ $defect->nama_defect }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- SEVERITY -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-exclamation-triangle"></i>
                    Severity Level
                </div>
                
                <div class="severity-options">
                    <div class="severity-option severity-minor" data-severity="Minor">
                        <div class="severity-label">Minor</div>
                        <div class="severity-description">
                            <i class="fas fa-info-circle"></i> Cacat ringan, bisa diperbaiki
                        </div>
                    </div>
                    
                    <div class="severity-option severity-major" data-severity="Major">
                        <div class="severity-label">Major</div>
                        <div class="severity-description">
                            <i class="fas fa-exclamation"></i> Cacat serius, mempengaruhi fungsi
                        </div>
                    </div>
                    
                    <div class="severity-option severity-critical" data-severity="Critical">
                        <div class="severity-label">Critical</div>
                        <div class="severity-description">
                            <i class="fas fa-times-circle"></i> Cacat kritis, produk reject
                        </div>
                    </div>
                </div>
                
                <!-- Hidden select -->
                <select name="severity" class="form-select" required style="display: none;">
                    <option value="">-- Pilih Severity --</option>
                    <option value="Minor">Minor</option>
                    <option value="Major">Major</option>
                    <option value="Critical">Critical</option>
                </select>
            </div>
            
            <!-- QUANTITY & DETAILS -->
            <div class="form-grid">
                <!-- QTY -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-hashtag"></i>
                        Quantity
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-boxes"></i>Jumlah Defect
                        </label>
                        <div class="quantity-control">
                            <input type="number" 
                                   name="qty" 
                                   class="form-input"
                                   min="1"
                                   value="1"
                                   required>
                            <div class="quantity-buttons">
                                <button type="button" class="quantity-btn quantity-dec">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <button type="button" class="quantity-btn quantity-inc">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- KETERANGAN -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-sticky-note"></i>
                        Keterangan
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-edit"></i>Detail Tambahan
                        </label>
                        <textarea name="keterangan" 
                                  class="form-textarea" 
                                  rows="4"
                                  placeholder="Deskripsi detail defect atau penyebab..."></textarea>
                    </div>
                </div>
            </div>
            
            <!-- FORM ACTIONS -->
            <div class="form-actions">
                <button type="submit" class="btn btn-save">
                    <i class="fas fa-save"></i>Simpan Defect
                </button>
                <a href="{{ route('produksi.show', $produksi->id_produksi) }}" class="btn btn-cancel">
                    <i class="fas fa-times"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
</style>
@endsection