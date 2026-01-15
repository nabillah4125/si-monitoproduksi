@extends('layouts.app')

@section('title', 'Edit Defect - ' . $detail->defect->nama_defect ?? 'Defect')

@section('content')
<style>
    /* EDIT FORM STYLING */
    .edit-form-wrapper {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
        animation: fadeIn 0.5s ease;
    }

    /* HEADER SECTION */
    .form-header {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        padding: 30px;
        border-radius: 16px 16px 0 0;
        color: white;
        margin-bottom: -10px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(245, 158, 11, 0.2);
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
        flex-wrap: wrap;
    }

    /* BACK BUTTON */
    .back-btn {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 25px;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        border: none;
        cursor: pointer;
        font-size: 15px;
    }

    .back-btn:hover {
        background: linear-gradient(135deg, #2563eb, #1e40af);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
    }

    .back-btn i {
        font-size: 14px;
    }

    /* CURRENT DEFECT INFO */
    .defect-info-card {
        background: white;
        padding: 25px;
        border-radius: 16px;
        border: 3px solid #fef3c7;
        margin: 25px 0;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        position: relative;
        overflow: hidden;
    }

    .defect-info-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #f59e0b, #fbbf24);
    }

    .info-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .defect-title {
        font-size: 22px;
        font-weight: 800;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .defect-title i {
        color: #f59e0b;
        font-size: 24px;
    }

    .severity-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .severity-minor {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
        border: 2px solid #fbbf24;
    }

    .severity-major {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #991b1b;
        border: 2px solid #ef4444;
    }

    .severity-critical {
        background: linear-gradient(135deg, #fecaca, #fca5a5);
        color: #7f1d1d;
        border: 2px solid #dc2626;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 15px;
    }

    .info-item {
        background: #f8fafc;
        padding: 15px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }

    .info-label {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-value {
        font-size: 16px;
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
        background: linear-gradient(90deg, #f59e0b, #3b82f6, #10b981);
        border-radius: 16px 16px 0 0;
    }

    /* FORM STYLES */
    .form-section {
        margin-bottom: 35px;
    }

    .section-title {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title i {
        color: #f59e0b;
        font-size: 22px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }

    .form-group {
        margin-bottom: 30px;
        position: relative;
    }

    .form-label {
        display: block;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 12px;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-label i {
        color: #f59e0b;
        width: 20px;
        font-size: 18px;
        text-align: center;
    }

    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        padding: 16px 20px;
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
        border-color: #f59e0b;
        background: white;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.15);
        transform: translateY(-2px);
    }

    /* DEFECT OPTIONS */
    .defect-options {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    .defect-option {
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.3s;
        position: relative;
    }

    .defect-option:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        border-color: #fbbf24;
    }

    .defect-option.selected {
        border-color: #f59e0b;
        background: #fef3c7;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
    }

    .defect-option::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: #f59e0b;
        border-radius: 4px 0 0 4px;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .defect-option.selected::before {
        opacity: 1;
    }

    .defect-option-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }

    .defect-option-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .defect-option-title {
        font-weight: 700;
        font-size: 16px;
        color: #1e293b;
        flex: 1;
    }

    .defect-option-code {
        font-size: 12px;
        color: #64748b;
        background: #f1f5f9;
        padding: 3px 10px;
        border-radius: 4px;
        font-weight: 600;
    }

    .defect-option-category {
        display: inline-block;
        padding: 4px 12px;
        background: #fef3c7;
        color: #92400e;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    /* SEVERITY OPTIONS */
    .severity-options {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-top: 15px;
    }

    .severity-option {
        padding: 20px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }

    .severity-option:hover {
        transform: translateY(-3px);
    }

    .severity-option.selected {
        border-color: #f59e0b;
        background: #fef3c7;
        box-shadow: 0 8px 20px rgba(245, 158, 11, 0.15);
    }

    .severity-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 5px;
    }

    .severity-minor .severity-icon {
        background: #fef3c7;
        color: #92400e;
        border: 2px solid #fbbf24;
    }

    .severity-major .severity-icon {
        background: #fee2e2;
        color: #991b1b;
        border: 2px solid #ef4444;
    }

    .severity-critical .severity-icon {
        background: #fecaca;
        color: #7f1d1d;
        border: 2px solid #dc2626;
    }

    .severity-label {
        font-weight: 800;
        font-size: 16px;
        margin-bottom: 5px;
    }

    .severity-description {
        font-size: 12px;
        color: #64748b;
    }

    /* QUANTITY CONTROL */
    .quantity-control {
        position: relative;
    }

    .quantity-buttons {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        gap: 8px;
    }

    .quantity-btn {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #f1f5f9;
        border: 2px solid #e2e8f0;
        color: #475569;
        font-size: 20px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .quantity-btn:hover {
        background: #e2e8f0;
        color: #1e293b;
        border-color: #cbd5e1;
    }

    /* FORM ACTIONS */
    .form-actions {
        display: flex;
        gap: 20px;
        margin-top: 50px;
        padding-top: 30px;
        border-top: 2px solid #f1f5f9;
    }

    .btn {
        padding: 16px 32px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
        justify-content: center;
    }

    .btn-save {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
    }

    .btn-save:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(16, 185, 129, 0.4);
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
        
        .defect-options {
            grid-template-columns: 1fr;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .header-title {
            font-size: 24px;
        }
        
        .defect-title {
            font-size: 18px;
        }
    }

    /* ANIMATIONS */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .pulse {
        animation: pulse 0.5s ease;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Defect selection
        const defectOptions = document.querySelectorAll('.defect-option');
        const defectSelect = document.querySelector('select[name="defect_id"]');
        
        defectOptions.forEach(option => {
            option.addEventListener('click', function() {
                const defectId = this.dataset.defectId;
                
                // Update select value
                defectSelect.value = defectId;
                
                // Update UI
                defectOptions.forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
                this.classList.add('pulse');
                
                setTimeout(() => {
                    this.classList.remove('pulse');
                }, 500);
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
                severityOptions.forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
            });
        });
        
        // Quantity control
        const qtyInput = document.querySelector('input[name="qty"]');
        const incBtn = document.createElement('button');
        const decBtn = document.createElement('button');
        
        if (qtyInput) {
            // Create buttons
            const btnContainer = document.createElement('div');
            btnContainer.className = 'quantity-buttons';
            
            decBtn.type = 'button';
            decBtn.className = 'quantity-btn';
            decBtn.innerHTML = '<i class="fas fa-minus"></i>';
            
            incBtn.type = 'button';
            incBtn.className = 'quantity-btn';
            incBtn.innerHTML = '<i class="fas fa-plus"></i>';
            
            btnContainer.appendChild(decBtn);
            btnContainer.appendChild(incBtn);
            
            // Wrap input
            const wrapper = document.createElement('div');
            wrapper.className = 'quantity-control';
            wrapper.appendChild(qtyInput);
            wrapper.appendChild(btnContainer);
            
            qtyInput.parentElement.appendChild(wrapper);
            qtyInput.parentElement.removeChild(qtyInput);
            qtyInput.parentElement.appendChild(wrapper);
            
            // Event listeners
            incBtn.addEventListener('click', function() {
                let value = parseInt(qtyInput.value) || 0;
                qtyInput.value = value + 1;
                highlightInput(qtyInput);
            });
            
            decBtn.addEventListener('click', function() {
                let value = parseInt(qtyInput.value) || 0;
                if (value > 1) {
                    qtyInput.value = value - 1;
                    highlightInput(qtyInput);
                }
            });
        }
        
        function highlightInput(input) {
            input.style.boxShadow = '0 0 0 4px rgba(245, 158, 11, 0.2)';
            input.style.borderColor = '#f59e0b';
            
            setTimeout(() => {
                input.style.boxShadow = '';
                input.style.borderColor = '#e2e8f0';
            }, 500);
        }
        
        // Auto-select current values
        if (defectSelect && defectSelect.value) {
            const currentOption = document.querySelector(`.defect-option[data-defect-id="${defectSelect.value}"]`);
            if (currentOption) {
                currentOption.classList.add('selected');
            }
        }
        
        if (severitySelect && severitySelect.value) {
            const currentSeverity = document.querySelector(`.severity-option[data-severity="${severitySelect.value}"]`);
            if (currentSeverity) {
                currentSeverity.classList.add('selected');
            }
        }
        
        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const qty = qtyInput ? parseInt(qtyInput.value) : 0;
            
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
    });
</script>

<div class="edit-form-wrapper">
    <!-- BACK BUTTON -->
    <a href="{{ route('produksi.show', $detail->produksi_id) }}" class="back-btn">
        <i class="fas fa-arrow-left"></i> Kembali ke Detail Produksi
    </a>
    
    <!-- HEADER -->
    <div class="form-header">
        <div class="header-title">
            <i class="fas fa-edit"></i>
            Edit Detail Defect
        </div>
        <div class="header-subtitle">
            <i class="fas fa-info-circle"></i>
            ID Defect: <strong>{{ $detail->id }}</strong> • 
            Produksi: <strong>{{ $detail->produksi->id_produksi }}</strong>
        </div>
    </div>
    
    <!-- CURRENT DEFECT INFO -->
    <div class="defect-info-card">
        <div class="info-header">
            <div class="defect-title">
                <i class="fas fa-exclamation-triangle"></i>
                Data Saat Ini
            </div>
            <div class="severity-badge severity-{{ strtolower($detail->severity) }}">
                {{ $detail->severity }}
            </div>
        </div>
        
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-conveyor-belt"></i>Line Produksi
                </div>
                <div class="info-value">{{ $detail->line_produksi }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-bug"></i>Jenis Defect
                </div>
                <div class="info-value">{{ $detail->defect->nama_defect ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-boxes"></i>Quantity
                </div>
                <div class="info-value">{{ $detail->qty }} pcs</div>
            </div>
            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-calendar"></i>Tanggal Input
                </div>
                <div class="info-value">
                    {{ date('d/m/Y H:i', strtotime($detail->created_at)) }}
                </div>
            </div>
        </div>
    </div>
    
    <!-- FORM CARD -->
    <div class="form-card">
        <form action="{{ route('produksi.detail.update', $detail->id) }}" method="POST">
            @csrf
            @method('PUT')
            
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
                    <input type="text"
                           name="line_produksi"
                           value="{{ old('line_produksi', $detail->line_produksi) }}"
                           class="form-input"
                           required
                           placeholder="Contoh: Line A">
                </div>
            </div>
            
            <!-- DEFECT SELECTION -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-bug"></i>
                    Jenis Defect
                </div>
                
                <!-- Card selection -->
                <div class="defect-options">
                    @foreach($defects as $defect)
                    <div class="defect-option" data-defect-id="{{ $defect->id_defect }}">
                        <div class="defect-option-header">
                            <div class="defect-option-icon">
                                <i class="fas fa-exclamation"></i>
                            </div>
                            <div class="defect-option-title">{{ $defect->nama_defect }}</div>
                            <div class="defect-option-code">{{ $defect->kode_defect }}</div>
                        </div>
                        <div class="defect-option-category">{{ $defect->kategori_defect }}</div>
                        @if($defect->deskripsi)
                        <div style="font-size: 13px; color: #64748b;">
                            {{ $defect->deskripsi }}
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                
                <!-- Hidden select -->
                <select name="defect_id" class="form-select" required style="display: none;">
                    @foreach($defects as $defect)
                        <option value="{{ $defect->id_defect }}"
                            {{ $detail->defect_id == $defect->id_defect ? 'selected' : '' }}>
                            {{ $defect->nama_defect }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- QUANTITY & SEVERITY -->
            <div class="form-grid">
                <!-- QUANTITY -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-hashtag"></i>
                        Quantity
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-boxes"></i>Jumlah Defect
                        </label>
                        <input type="number"
                               name="qty"
                               value="{{ old('qty', $detail->qty) }}"
                               class="form-input"
                               min="1"
                               required>
                    </div>
                </div>
                
                <!-- SEVERITY -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-exclamation-triangle"></i>
                        Severity Level
                    </div>
                    
                    <div class="severity-options">
                        <div class="severity-option severity-minor" data-severity="Minor">
                            <div class="severity-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="severity-label">Minor</div>
                            <div class="severity-description">Cacat ringan</div>
                        </div>
                        
                        <div class="severity-option severity-major" data-severity="Major">
                            <div class="severity-icon">
                                <i class="fas fa-exclamation"></i>
                            </div>
                            <div class="severity-label">Major</div>
                            <div class="severity-description">Cacat serius</div>
                        </div>
                        
                        <div class="severity-option severity-critical" data-severity="Critical">
                            <div class="severity-icon">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <div class="severity-label">Critical</div>
                            <div class="severity-description">Cacat kritis</div>
                        </div>
                    </div>
                    
                    <!-- Hidden select -->
                    <select name="severity" class="form-select" required style="display: none;">
                        <option value="Minor" {{ $detail->severity == 'Minor' ? 'selected' : '' }}>Minor</option>
                        <option value="Major" {{ $detail->severity == 'Major' ? 'selected' : '' }}>Major</option>
                        <option value="Critical" {{ $detail->severity == 'Critical' ? 'selected' : '' }}>Critical</option>
                    </select>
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
                        <i class="fas fa-edit"></i>Catatan Tambahan
                    </label>
                    <textarea name="keterangan"
                              class="form-textarea"
                              rows="4"
                              placeholder="Tambahkan catatan atau detail tentang defect...">{{ old('keterangan', $detail->keterangan) }}</textarea>
                </div>
            </div>
            
            <!-- FORM ACTIONS -->
            <div class="form-actions">
                <button type="submit" class="btn btn-save">
                    <i class="fas fa-save"></i>Simpan Perubahan
                </button>
                <a href="{{ route('produksi.show', $detail->produksi_id) }}" class="btn btn-cancel">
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