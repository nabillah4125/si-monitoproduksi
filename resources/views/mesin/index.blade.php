@extends('layouts.app')

@section('title', 'Data Mesin')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-cogs"></i>
        Data Mesin
    </h1>
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('mesin.create') }}" class="btn-primary">
        <i class="fas fa-plus"></i>
        Tambah Mesin
    </a>
@endif

</div>

<style>
    /* PAGE STYLES */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e2e8f0;
    }

    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-title i {
        color: #3b82f6;
        font-size: 26px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(59, 130, 246, 0.4);
    }

    /* STATS CARDS */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
        gap: 15px;
        border: 1px solid #e2e8f0;
        transition: transform 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }

    .stat-content h3 {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .stat-content p {
        font-size: 14px;
        color: #64748b;
    }

    /* TABLE STYLES */
    .table-responsive {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        margin-top: 20px;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table thead {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    }

    .data-table th {
        padding: 18px 20px;
        text-align: left;
        font-weight: 600;
        color: #475569;
        border-bottom: 2px solid #e2e8f0;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .data-table td {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
    }

    .data-table tbody tr {
        transition: background 0.2s;
    }

    .data-table tbody tr:hover {
        background: #f8fafc;
    }

    /* STATUS BADGES */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        min-width: 110px;
        justify-content: center;
    }

    .status-aktif {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .status-maintenance {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .status-rusak {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    /* ACTION BUTTONS */
    .action-buttons {
        display: flex;
        gap: 10px;
    }

    .btn-action {
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-edit {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .btn-edit:hover {
        background: #fde68a;
        transform: translateY(-1px);
    }

    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .btn-delete:hover {
        background: #fecaca;
        transform: translateY(-1px);
    }

    /* EMPTY STATE */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .empty-state h3 {
        font-size: 20px;
        margin-bottom: 10px;
        color: #64748b;
    }

    /* FOOTER INFO */
    .table-footer {
        padding: 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
        color: #64748b;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .data-table {
            display: block;
            overflow-x: auto;
        }
    }
</style>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
            <i class="fas fa-play-circle"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $mesins->where('status', 'Aktif')->count() }}</h3>
            <p>Mesin Aktif</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <i class="fas fa-tools"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $mesins->where('status', 'Maintenance')->count() }}</h3>
            <p>Dalam Maintenance</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
            <i class="fas fa-times-circle"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $mesins->where('status', 'Rusak')->count() }}</h3>
            <p>Mesin Rusak</p>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Mesin</th>
                <th>Nama Mesin</th>
                <th>Kapasitas Produksi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mesins as $mesin)
            <tr>
                <td style="font-weight: 600; color: #475569;">{{ $loop->iteration }}</td>
                <td>
                    <div style="font-weight: 700; color: #3b82f6; font-size: 15px;">
                        {{ $mesin->kode_mesin }}
                    </div>
                </td>
                <td style="font-weight: 500;">{{ $mesin->nama_mesin }}</td>
                <td>
                    <div style="font-weight: 600; color: #1e293b;">
                        {{ $mesin->kapasitas }} {{ $mesin->satuan }}
                    </div>
                    <div style="font-size: 12px; color: #64748b;">
                        Per {{ $mesin->periode }}
                    </div>
                </td>
                <td>
                    @if($mesin->status == 'Aktif')
                        <span class="status-badge status-aktif">
                            <i class="fas fa-check-circle"></i> {{ $mesin->status }}
                        </span>
                    @elseif($mesin->status == 'Maintenance')
                        <span class="status-badge status-maintenance">
                            <i class="fas fa-tools"></i> {{ $mesin->status }}
                        </span>
                    @else
                        <span class="status-badge status-rusak">
                            <i class="fas fa-exclamation-circle"></i> {{ $mesin->status }}
                        </span>
                    @endif
                </td>
                <td>
                    <div class="action-buttons">
                       @if(auth()->user()->role === 'admin')
                            <div class="action-buttons">
                        <a href="{{ route('mesin.edit', $mesin->id_mesin) }}" 
                        class="btn-action btn-edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>

                        <form action="{{ route('mesin.destroy', $mesin->id_mesin) }}" 
                            method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Yakin ingin menghapus mesin {{ $mesin->nama_mesin }}?')"
                                    class="btn-action btn-delete">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h3>Data mesin belum tersedia</h3>
                        <p>Tambahkan mesin pertama Anda dengan klik tombol "Tambah Mesin"</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($mesins->count() > 0)
    <div class="table-footer">
        <div>
            <i class="fas fa-info-circle" style="color: #3b82f6; margin-right: 8px;"></i>
            Total: <strong>{{ $mesins->count() }}</strong> mesin ditemukan
        </div>
        <div>
            <i class="fas fa-clock" style="margin-right: 8px;"></i>
            Terakhir diperbarui: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
    @endif
</div>

<script>
    // Hover effects for table rows
    document.querySelectorAll('.data-table tbody tr').forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#f8fafc';
            this.style.boxShadow = 'inset 4px 0 0 #3b82f6';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
            this.style.boxShadow = '';
        });
    });

    // Delete confirmation with sweet alert style
    document.querySelectorAll('form[method="POST"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            const btn = this.querySelector('button[type="submit"]');
            const mesinName = this.closest('tr').querySelector('td:nth-child(3)').textContent;
            
            if (!confirm(`Apakah Anda yakin ingin menghapus mesin "${mesinName.trim()}"?`)) {
                e.preventDefault();
                return false;
            }
            
            // Loading state
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menghapus...';
            btn.disabled = true;
        });
    });
</script>
@endsection