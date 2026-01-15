@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<style>
    /* === VARIABLES & RESET === */
    :root {
        --primary: #2563eb;
        --primary-light: #3b82f6;
        --primary-dark: #1d4ed8;
        --secondary: #10b981;
        --danger: #ef4444;
        --warning: #f59e0b;
        --gray-50: #f8fafc;
        --gray-100: #f1f5f9;
        --gray-200: #e2e8f0;
        --gray-300: #cbd5e1;
        --gray-400: #94a3b8;
        --gray-500: #64748b;
        --gray-600: #475569;
        --gray-700: #334155;
        --gray-800: #1e293b;
        --radius-sm: 6px;
        --radius-md: 10px;
        --radius-lg: 14px;
        --radius-xl: 20px;
        --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.05);
        --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.08);
        --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
        box-sizing: border-box;
        transition: background-color 0.25s ease, 
                    border-color 0.25s ease, 
                    transform 0.25s ease, 
                    box-shadow 0.25s ease;
    }

    /* === LAYOUT CONTAINER === */
    .container {
        min-height: calc(100vh - 80px);
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
    }

    /* === FORM CARD === */
    .bg-white.shadow.rounded {
        background: white;
        border-radius: var(--radius-xl);
        padding: 3rem;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        max-width: 500px;
        width: 100%;
        margin: 0 auto;
        position: relative;
        overflow: hidden;
        animation: cardEntrance 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .bg-white.shadow.rounded::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        border-radius: var(--radius-xl) var(--radius-xl) 0 0;
    }

    @keyframes cardEntrance {
        from {
            opacity: 0;
            transform: translateY(30px) scale(0.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* === FORM HEADER === */
    h2.text-xl.font-bold.mb-4 {
        font-size: 1.875rem;
        font-weight: 700;
        color: var(--gray-800);
        margin-bottom: 2.5rem;
        text-align: center;
        position: relative;
        padding-bottom: 1rem;
    }

    h2.text-xl.font-bold.mb-4::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        border-radius: 2px;
    }

    /* === FORM GROUP CONTAINERS === */
    .mb-3, .mb-4 {
        margin-bottom: 1.75rem;
        position: relative;
    }

    /* === FORM LABELS === */
    .form-label,
    .block.mb-1.font-medium {
        display: block;
        font-weight: 600;
        color: var(--gray-700);
        margin-bottom: 0.75rem;
        font-size: 0.95rem;
        letter-spacing: -0.01em;
        transition: color 0.25s ease;
    }

    .required::after {
        content: '*';
        color: var(--danger);
        margin-left: 4px;
        font-weight: 700;
    }

    /* === FORM INPUTS === */
    .form-control,
    .w-full.border.rounded.px-3.py-2 {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 1.5px solid var(--gray-300);
        border-radius: var(--radius-md);
        font-size: 1rem;
        color: var(--gray-800);
        background: var(--gray-50);
        transition: var(--transition);
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        line-height: 1.5;
    }

    .form-control:focus,
    .w-full.border.rounded.px-3.py-2:focus {
        outline: none;
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.08);
        transform: translateY(-1px);
    }

    .form-control:hover,
    .w-full.border.rounded.px-3.py-2:hover {
        border-color: var(--gray-400);
    }

    /* Placeholder styling */
    .form-control::placeholder,
    .w-full.border.rounded.px-3.py-2::placeholder {
        color: var(--gray-500);
        font-size: 0.95rem;
        opacity: 0.7;
    }

    /* === HELPER TEXT === */
    .helper-text {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.875rem;
        color: var(--gray-600);
        line-height: 1.4;
    }

    /* === INPUT ICONS === */
    .mb-3::after {
        content: '🔑';
        position: absolute;
        right: 1rem;
        top: 2.8rem;
        font-size: 1rem;
        opacity: 0.5;
        pointer-events: none;
    }

    .mb-4:nth-of-type(1)::after {
        content: '📦';
        position: absolute;
        right: 1rem;
        top: 2.8rem;
        font-size: 1rem;
        opacity: 0.5;
        pointer-events: none;
    }

    .mb-4:nth-of-type(2)::after {
        content: '🎯';
        position: absolute;
        right: 1rem;
        top: 2.8rem;
        font-size: 1rem;
        opacity: 0.5;
        pointer-events: none;
    }

    /* === BUTTON GROUP === */
    .flex.justify-end.gap-2 {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        margin-top: 2.5rem;
        padding-top: 2rem;
        border-top: 1px solid var(--gray-200);
    }

    /* Cancel Button */
    .px-4.py-2.bg-gray-300.rounded {
        padding: 0.875rem 1.75rem;
        background: white;
        color: var(--gray-700);
        border-radius: var(--radius-md);
        font-weight: 600;
        text-decoration: none;
        border: 1.5px solid var(--gray-300);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition);
        font-size: 0.95rem;
    }

    .px-4.py-2.bg-gray-300.rounded:hover {
        background: var(--gray-50);
        border-color: var(--gray-400);
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
    }

    .px-4.py-2.bg-gray-300.rounded:active {
        transform: translateY(0);
    }

    /* Submit Button */
    .px-4.py-2.bg-blue-600.text-white.rounded {
        padding: 0.875rem 1.75rem;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        border-radius: var(--radius-md);
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition);
        font-size: 0.95rem;
        position: relative;
        overflow: hidden;
    }

    .px-4.py-2.bg-blue-600.text-white.rounded::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.6s ease;
    }

    .px-4.py-2.bg-blue-600.text-white.rounded:hover {
        background: linear-gradient(135deg, var(--primary-dark) 0%, #1e40af 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.3);
    }

    .px-4.py-2.bg-blue-600.text-white.rounded:hover::before {
        left: 100%;
    }

    .px-4.py-2.bg-blue-600.text-white.rounded:active {
        transform: translateY(0);
        box-shadow: 0 2px 10px rgba(37, 99, 235, 0.2);
    }

    /* === VALIDATION STATES === */
    .form-control:valid,
    .w-full.border.rounded.px-3.py-2:valid {
        border-color: var(--gray-300);
    }

    .form-control:invalid:not(:placeholder-shown),
    .w-full.border.rounded.px-3.py-2:invalid:not(:placeholder-shown) {
        border-color: var(--danger);
        animation: gentleShake 0.4s ease-in-out;
    }

    @keyframes gentleShake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-2px); }
        50% { transform: translateX(2px); }
        75% { transform: translateX(-2px); }
    }

    /* === RESPONSIVE DESIGN === */
    @media (max-width: 640px) {
        .container {
            padding: 1rem;
            align-items: flex-start;
        }

        .bg-white.shadow.rounded {
            padding: 2rem 1.5rem;
            border-radius: var(--radius-lg);
            margin-top: 0.5rem;
        }

        h2.text-xl.font-bold.mb-4 {
            font-size: 1.5rem;
            margin-bottom: 2rem;
        }

        .flex.justify-end.gap-2 {
            flex-direction: column;
            gap: 0.75rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
        }

        .px-4.py-2.bg-gray-300.rounded,
        .px-4.py-2.bg-blue-600.text-white.rounded {
            width: 100%;
            justify-content: center;
            padding: 1rem;
        }

        .mb-3::after,
        .mb-4::after {
            display: none;
        }
    }

    @media (min-width: 641px) and (max-width: 768px) {
        .bg-white.shadow.rounded {
            padding: 2.5rem;
            max-width: 450px;
        }
    }

    /* === DARK MODE SUPPORT (Optional) === */
    @media (prefers-color-scheme: dark) {
        :root {
            --gray-50: #0f172a;
            --gray-100: #1e293b;
            --gray-200: #334155;
            --gray-300: #475569;
            --gray-400: #64748b;
            --gray-500: #94a3b8;
            --gray-600: #cbd5e1;
            --gray-700: #e2e8f0;
            --gray-800: #f1f5f9;
        }

        .bg-white.shadow.rounded {
            background: var(--gray-100);
            border-color: var(--gray-200);
        }

        .form-control,
        .w-full.border.rounded.px-3.py-2 {
            background: var(--gray-200);
            border-color: var(--gray-300);
            color: var(--gray-800);
        }

        .form-control:focus,
        .w-full.border.rounded.px-3.py-2:focus {
            background: var(--gray-200);
            border-color: var(--primary);
        }

        .px-4.py-2.bg-gray-300.rounded {
            background: var(--gray-200);
            border-color: var(--gray-300);
            color: var(--gray-800);
        }
    }

    /* === ACCESSIBILITY === */
    .form-control:focus-visible,
    .w-full.border.rounded.px-3.py-2:focus-visible {
        outline: 2px solid var(--primary);
        outline-offset: 2px;
    }

    /* === PRINT STYLES === */
    @media print {
        .container {
            background: white;
            padding: 0;
        }

        .bg-white.shadow.rounded {
            box-shadow: none;
            border: 1px solid #ddd;
            padding: 2rem;
        }

        .flex.justify-end.gap-2 {
            display: none;
        }
    }
</style>

<div class="container mx-auto px-4 py-6 max-w-lg">
    

    <form action="{{ route('produk.store') }}" method="POST"
          class="bg-white shadow rounded p-4"
          id="productForm">
        @csrf

        <div class="mb-3">
            <label class="form-label required">ID Produk</label>
            <input type="text" 
                   name="id_produk" 
                   class="form-control"
                   placeholder="Contoh: PRD-001"
                   required
                   pattern="[A-Z0-9-]+"
                   title="Format: huruf besar, angka, dan tanda hubung">
            <span class="helper-text">Format: huruf besar, angka, dan tanda hubung (-)</span>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium required">Nama Produk</label>
            <input type="text"
                   name="nama_produk"
                   class="w-full border rounded px-3 py-2"
                   placeholder="Masukkan nama produk lengkap"
                   required
                   minlength="3"
                   maxlength="100">
            <span class="helper-text">Nama produk minimal 3 karakter, maksimal 100 karakter</span>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium required">Target Harian</label>
            <input type="number"
                   name="target_harian"
                   class="w-full border rounded px-3 py-2"
                   placeholder="Contoh: 1000"
                   required
                   min="1"
                   max="999999"
                   step="1">
            <span class="helper-text">Target produksi per hari (satuan unit)</span>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('produk.index') }}"
               class="px-4 py-2 bg-gray-300 rounded"
               id="cancelBtn">
                Kembali
            </a>
            <button type="submit" 
                    class="px-4 py-2 bg-blue-600 text-white rounded"
                    id="submitBtn">
                Simpan Produk
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('productForm');
        const submitBtn = document.getElementById('submitBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const inputs = form.querySelectorAll('input[required]');
        
        // Format ID Produk input
        const idInput = form.querySelector('input[name="id_produk"]');
        if (idInput) {
            idInput.addEventListener('input', function() {
                this.value = this.value.toUpperCase().replace(/[^A-Z0-9-]/g, '');
            });
            
            idInput.addEventListener('blur', function() {
                if (this.value && !this.value.includes('-')) {
                    // Auto-format dengan dash setelah 3 karakter
                    const base = this.value.substring(0, 3);
                    const suffix = this.value.substring(3);
                    if (base && suffix) {
                        this.value = base + '-' + suffix;
                    }
                }
            });
        }
        
        // Format Target Harian input
        const targetInput = form.querySelector('input[name="target_harian"]');
        if (targetInput) {
            targetInput.addEventListener('input', function() {
                // Remove non-numeric characters
                let value = this.value.replace(/[^0-9]/g, '');
                if (value) {
                    const numValue = parseInt(value);
                    if (numValue > 999999) {
                        this.value = '999999';
                    } else {
                        this.value = numValue.toLocaleString('id-ID');
                    }
                }
            });
            
            targetInput.addEventListener('blur', function() {
                if (this.value) {
                    // Convert back to number for submission
                    const numValue = parseInt(this.value.replace(/[^0-9]/g, ''));
                    this.value = numValue;
                }
            });
        }
        
        // Real-time validation feedback
        inputs.forEach(input => {
            const formGroup = input.closest('.mb-3, .mb-4');
            const helperText = formGroup.querySelector('.helper-text');
            
            input.addEventListener('input', function() {
                if (this.validity.valid) {
                    this.classList.remove('invalid');
                    this.classList.add('valid');
                    if (helperText) {
                        helperText.style.color = 'var(--secondary)';
                    }
                } else {
                    this.classList.remove('valid');
                    this.classList.add('invalid');
                    if (helperText) {
                        helperText.style.color = 'var(--danger)';
                    }
                }
            });
            
            input.addEventListener('blur', function() {
                formGroup.style.transform = 'translateY(0)';
            });
            
            input.addEventListener('focus', function() {
                formGroup.style.transform = 'translateY(-2px)';
            });
        });
        
        // Form submission handler
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validate all required fields
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('invalid');
                    input.focus();
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                return;
            }
            
            // Change button state
            submitBtn.innerHTML = `
                <span class="spinner"></span>
                Menyimpan...
            `;
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.7';
            
            // Add spinner styles
            const style = document.createElement('style');
            style.textContent = `
                .spinner {
                    display: inline-block;
                    width: 16px;
                    height: 16px;
                    border: 2px solid rgba(255,255,255,0.3);
                    border-radius: 50%;
                    border-top-color: white;
                    animation: spin 0.8s linear infinite;
                    margin-right: 8px;
                }
                @keyframes spin {
                    to { transform: rotate(360deg); }
                }
            `;
            document.head.appendChild(style);
        });
        
        // Cancel button hover effect
        cancelBtn.addEventListener('mouseenter', function() {
            this.innerHTML = '← Kembali';
        });
        
        cancelBtn.addEventListener('mouseleave', function() {
            this.innerHTML = 'Kembali';
        });
        
        // Prevent form submission on Enter key in inputs
        form.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.target.tagName === 'INPUT') {
                e.preventDefault();
            }
        });
    });
</script>
@endsection