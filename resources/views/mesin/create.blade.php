@extends('layouts.app')

@section('title', 'Tambah Mesin')

@section('content')
<style>
    /* FORM STYLING - 50 LINES */
    .form-wrapper { max-width: 800px; margin: 0 auto; }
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
    .form-group { margin-bottom: 20px; }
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
    .form-input.error { border-color: #ef4444; background: #fef2f2; }
    .form-row { display: flex; gap: 15px; }
    .form-row > div { flex: 1; }
    .error-box { 
        background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; 
        padding: 15px; margin-bottom: 20px; 
    }
    .error-box strong { color: #991b1b; display: block; margin-bottom: 10px; }
    .error-list { list-style: none; padding-left: 5px; }
    .error-list li { color: #dc2626; margin-bottom: 5px; font-size: 13px; }
    .error-list li::before { content: "⚠ "; }
    .field-error { color: #dc2626; font-size: 12px; margin-top: 5px; }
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
        .form-row { flex-direction: column; } 
        .form-actions { flex-direction: column; } 
        .btn { width: 100%; justify-content: center; } 
    }
</style>

<script>
    // ENHANCEMENTS - 30 LINES
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-fill kode mesin
        const namaInput = document.querySelector('input[name="nama_mesin"]');
        const kodeInput = document.querySelector('input[name="kode_mesin"]');
        
        namaInput?.addEventListener('blur', function() {
            if (this.value && !kodeInput.value) {
                let code = 'MES';
                const words = this.value.toUpperCase().match(/\b\w/g);
                if (words && words.length >= 2) {
                    code = words.slice(0,3).join('');
                }
                kodeInput.value = code + Math.floor(100 + Math.random() * 900);
            }
        });

        // Form validation
        const form = document.querySelector('form');
        form?.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                if (!this.querySelector('.error-box')) {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            }, 2000);
        });

        // Input focus effects
        document.querySelectorAll('.form-input, .form-select').forEach(input => {
            input.addEventListener('focus', () => {
                input.style.borderColor = '#3b82f6';
                input.style.transform = 'scale(1.01)';
            });
            input.addEventListener('blur', () => {
                input.style.borderColor = '#e2e8f0';
                input.style.transform = 'scale(1)';
            });
        });
    });
</script>

<div class="form-wrapper">
    <!-- HEADER -->
    <div class="form-title">
        <i class="fas fa-plus-circle"></i>
        Tambah Mesin Baru
    </div>
    <p class="form-subtitle">Isi data mesin produksi baru dengan lengkap</p>

    <!-- FORM CARD -->
    <div class="form-card">
        <!-- ERROR MESSAGES -->
        @if ($errors->any())
        <div class="error-box">
            <strong>Gagal menyimpan data!</strong>
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- FORM -->
        <form action="{{ route('mesin.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <!-- KODE MESIN -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-barcode"></i>Kode Mesin
                    </label>
                    <input type="text"
                           name="kode_mesin"
                           value="{{ old('kode_mesin') }}"
                           class="form-input @error('kode_mesin') error @enderror"
                           placeholder="MES001"
                           required>
                    @error('kode_mesin')
                    <div class="field-error">
                        ⚠ {{ $message }}<br>
                        <span class="italic">Silakan gunakan kode yang lain.</span>
                    </div>
                    @enderror
                    <div class="info-text">
                        <i class="fas fa-lightbulb"></i> Isi nama mesin dulu untuk auto-generate
                    </div>
                </div>

                <!-- NAMA MESIN -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-tag"></i>Nama Mesin
                    </label>
                    <input type="text"
                           name="nama_mesin"
                           value="{{ old('nama_mesin') }}"
                           class="form-input"
                           placeholder="Mesin Stamping 5000"
                           required>
                </div>
            </div>

            <!-- KAPASITAS PRODUKSI -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-chart-line"></i>Kapasitas Produksi
                </label>
                <div class="form-row">
                    <div>
                        <input type="number"
                               name="kapasitas"
                               value="{{ old('kapasitas') }}"
                               class="form-input"
                               placeholder="5000"
                               required>
                    </div>
                    <div>
                        <select name="satuan" class="form-select" required>
                            <option value="">Satuan</option>
                            <option value="pcs" {{ old('satuan')=='pcs' ? 'selected' : '' }}>PCS</option>
                            <option value="kg" {{ old('satuan')=='kg' ? 'selected' : '' }}>KG</option>
                            <option value="meter" {{ old('satuan')=='meter' ? 'selected' : '' }}>Meter</option>
                        </select>
                    </div>
                    <div>
                        <select name="periode" class="form-select" required>
                            <option value="">Periode</option>
                            <option value="shift" {{ old('periode')=='shift' ? 'selected' : '' }}>Per Shift</option>
                            <option value="jam" {{ old('periode')=='jam' ? 'selected' : '' }}>Per Jam</option>
                            <option value="hari" {{ old('periode')=='hari' ? 'selected' : '' }}>Per Hari</option>
                        </select>
                    </div>
                </div>
                <div class="info-text">
                    <i class="fas fa-info-circle"></i> Contoh: 5000 PCS per Shift
                </div>
            </div>

            <!-- STATUS -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-power-off"></i>Status Mesin
                </label>
                <select name="status" class="form-select">
                    <option value="Aktif" {{ old('status')=='Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Maintenance" {{ old('status')=='Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="Rusak" {{ old('status')=='Rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
                <div class="info-text">
                    <i class="fas fa-circle" style="color:#22c55e"></i> Aktif 
                    <i class="fas fa-circle ml-2" style="color:#f59e0b"></i> Maintenance 
                    <i class="fas fa-circle ml-2" style="color:#ef4444"></i> Rusak
                </div>
            </div>

            <!-- ACTIONS -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>Simpan Mesin
                </button>
                <a href="{{ route('mesin.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

<?php

?>