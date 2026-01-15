@extends('layouts.app')

@section('title', 'Edit Mesin')

@section('content')
<style>
    /* FORM STYLING - 50 LINES */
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
    .form-row { display: flex; gap: 15px; }
    .form-row > div { flex: 1; }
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
    .machine-info { 
        background: #f8fafc; padding: 15px; border-radius: 8px; 
        border-left: 4px solid #3b82f6; margin-bottom: 25px; 
    }
    .machine-info h4 { color: #1e293b; margin-bottom: 8px; font-size: 15px; }
    .machine-info p { color: #64748b; font-size: 13px; margin-bottom: 5px; }
    .status-indicator { 
        display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; 
        border-radius: 20px; font-size: 12px; font-weight: 600; margin-top: 5px; 
    }
    .status-aktif { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .status-maintenance { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .status-rusak { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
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
        // Status color update
        const statusSelect = document.querySelector('select[name="status"]');
        const statusIndicator = document.createElement('div');
        statusIndicator.className = 'status-indicator mt-2';
        statusSelect.parentElement.appendChild(statusIndicator);
        
        function updateStatusColor() {
            const value = statusSelect.value;
            statusIndicator.className = 'status-indicator mt-2 status-' + value.toLowerCase();
            statusIndicator.innerHTML = `<i class="fas fa-circle"></i> ${value}`;
        }
        statusSelect.addEventListener('change', updateStatusColor);
        updateStatusColor();

        // Form submission loading
        const form = document.querySelector('form');
        form?.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memperbarui...';
            submitBtn.disabled = true;
            
            // Enable button after 3 seconds if still on page
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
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

        // Show current values
        const kapasitas = '{{ $mesin->kapasitas }}';
        const satuan = '{{ $mesin->satuan }}';
        const periode = '{{ $mesin->periode }}';
        const infoEl = document.querySelector('.current-capacity');
        if (infoEl) {
            infoEl.innerHTML = `Saat ini: ${kapasitas} ${satuan} per ${periode}`;
        }
    });
</script>

<div class="form-wrapper">
    <!-- HEADER -->
    <div class="form-title">
        <i class="fas fa-edit"></i>
        Edit Data Mesin
    </div>
    <p class="form-subtitle">Perbarui informasi mesin produksi</p>

    <!-- FORM CARD -->
    <div class="form-card">
        <!-- MACHINE INFO -->
        <div class="machine-info">
            <h4>Informasi Mesin Saat Ini</h4>
            <p><strong>Kode:</strong> {{ $mesin->kode_mesin }}</p>
            <p><strong>Nama:</strong> {{ $mesin->nama_mesin }}</p>
            <p><strong>Kapasitas:</strong> <span class="current-capacity"></span></p>
            <div class="status-indicator status-{{ strtolower($mesin->status) }}">
                <i class="fas fa-circle"></i> {{ $mesin->status }}
            </div>
        </div>

        <!-- FORM -->
        <form action="{{ route('mesin.update', $mesin->id_mesin) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <!-- KODE MESIN -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-barcode"></i>Kode Mesin
                    </label>
                    <input type="text"
                           name="kode_mesin"
                           value="{{ old('kode_mesin', $mesin->kode_mesin) }}"
                           class="form-input"
                           placeholder="MES001"
                           required>
                    <div class="info-text">
                        <i class="fas fa-info-circle"></i> Kode unik identifikasi mesin
                    </div>
                </div>

                <!-- NAMA MESIN -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-tag"></i>Nama Mesin
                    </label>
                    <input type="text"
                           name="nama_mesin"
                           value="{{ old('nama_mesin', $mesin->nama_mesin) }}"
                           class="form-input"
                           placeholder="Mesin Stamping 5000"
                           required>
                    <div class="info-text">
                        <i class="fas fa-info-circle"></i> Nama lengkap mesin produksi
                    </div>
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
                               value="{{ old('kapasitas', $mesin->kapasitas) }}"
                               class="form-input"
                               placeholder="5000"
                               min="1"
                               required>
                        <div class="info-text">Jumlah</div>
                    </div>
                    <div>
                        <select name="satuan" class="form-select" required>
                            <option value="pcs" {{ old('satuan', $mesin->satuan) == 'pcs' ? 'selected' : '' }}>PCS</option>
                            <option value="kg" {{ old('satuan', $mesin->satuan) == 'kg' ? 'selected' : '' }}>KG</option>
                            <option value="meter" {{ old('satuan', $mesin->satuan) == 'meter' ? 'selected' : '' }}>Meter</option>
                        </select>
                        <div class="info-text">Satuan</div>
                    </div>
                    <div>
                        <select name="periode" class="form-select" required>
                            <option value="shift" {{ old('periode', $mesin->periode) == 'shift' ? 'selected' : '' }}>Per Shift</option>
                            <option value="jam" {{ old('periode', $mesin->periode) == 'jam' ? 'selected' : '' }}>Per Jam</option>
                            <option value="hari" {{ old('periode', $mesin->periode) == 'hari' ? 'selected' : '' }}>Per Hari</option>
                        </select>
                        <div class="info-text">Periode</div>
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
                <select name="status" class="form-select" required>
                    <option value="Aktif" {{ old('status', $mesin->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Maintenance" {{ old('status', $mesin->status) == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="Rusak" {{ old('status', $mesin->status) == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
                <div class="info-text">
                    <i class="fas fa-circle" style="color:#22c55e"></i> Aktif 
                    <i class="fas fa-circle ml-2" style="color:#f59e0b"></i> Maintenance 
                    <i class="fas fa-circle ml-2" style="color:#ef4444"></i> Rusak
                </div>
            </div>

            <!-- ACTIONS -->
            <div class="form-actions">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save"></i>Update Mesin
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
// NAVBAR SIDEBAR APP.BLADE (SINGKAT) - 70 LINES
/*
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background:#f8fafc; font-family:'Segoe UI'; }
        .navbar { background:white; padding:0 25px; height:70px; display:flex; 
            justify-content:space-between; align-items:center; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
        .navbar h3 { font-size:22px; font-weight:700; color:#1e293b; }
        .user-menu { background:#f1f5f9; padding:8px 12px; border-radius:8px; cursor:pointer; 
            display:flex; align-items:center; gap:10px; }
        .user-avatar { width:35px; height:35px; background:#3b82f6; border-radius:50%; 
            color:white; display:flex; align-items:center; justify-content:center; font-weight:600; }
        .content { padding:30px; }
        .card { background:white; padding:30px; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="navbar">
        <h3>@yield('title','Dashboard')</h3>
        <div class="user-menu" onclick="toggleMenu()">
            <div class="user-avatar">{{ substr(auth()->user()->name,0,2) }}</div>
            <div>{{ auth()->user()->name }} <small>({{ auth()->user()->role }})</small></div>
        </div>
    </div>
    <div class="content">
        <div class="card">@yield('content')</div>
    </div>
    <script>function toggleMenu(){alert('User menu');}</script>
</body>
</html>
*/
?>