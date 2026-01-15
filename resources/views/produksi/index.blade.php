@extends('layouts.app')

@section('title', 'Data Produksi')

@section('content')
<style>
    /* PRODUCTION TABLE STYLING - 60 LINES */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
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
        color: #10b981;
        font-size: 26px;
    }
    .add-btn {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }
    .add-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(16, 185, 129, 0.4);
    }
    .production-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        gap: 15px;
        border: 1px solid #e2e8f0;
    }
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: white;
    }
    .stat-content h3 {
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }
    .stat-content p {
        font-size: 13px;
        color: #64748b;
    }
    .table-container {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        margin-top: 20px;
    }
    .production-table {
        width: 100%;
        border-collapse: collapse;
    }
    .production-table thead {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    }
    .production-table th {
        padding: 18px 20px;
        text-align: left;
        font-weight: 600;
        color: #475569;
        border-bottom: 2px solid #e2e8f0;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .production-table td {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
    }
    .production-table tbody tr {
        transition: background 0.2s;
    }
    .production-table tbody tr:hover {
        background: #f0fdf4;
    }
    .date-cell {
        font-weight: 600;
        color: #475569;
    }
    .product-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .product-icon {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 14px;
    }
    .machine-badge, .shift-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 500;
    }
    .machine-badge {
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }
    .shift-badge {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }
    .qty-good {
        font-weight: 700;
        color: #10b981;
        text-align: right;
    }
    .qty-defect {
        font-weight: 700;
        color: #ef4444;
        text-align: right;
    }
    .qty-total {
        font-weight: 700;
        color: #1e293b;
        text-align: right;
    }
    .yield-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        margin-left: 8px;
    }
    .yield-high { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .yield-medium { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .yield-low { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }
    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .btn-action {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .btn-detail {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    .btn-detail:hover {
        background: #a7f3d0;
        transform: translateY(-1px);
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
    .role-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-left: 10px;
    }
    .badge-produksi { background: #dbeafe; color: #1e40af; }
    .badge-manager { background: #f3e8ff; color: #5b21b6; }
    .badge-qc { background: #fce7f3; color: #9d174d; }
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        .production-stats {
            grid-template-columns: 1fr;
        }
        .production-table {
            display: block;
            overflow-x: auto;
        }
        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<script>
    // PRODUCTION TABLE ENHANCEMENTS - 30 LINES
    document.addEventListener('DOMContentLoaded', function() {
        // Calculate and display yield percentage
        document.querySelectorAll('.production-table tbody tr').forEach(row => {
            const goodCell = row.querySelector('.qty-good');
            const defectCell = row.querySelector('.qty-defect');
            const totalCell = row.querySelector('.qty-total');
            
            if (goodCell && totalCell) {
                const good = parseInt(goodCell.textContent.replace(/,/g, ''));
                const defect = defectCell ? parseInt(defectCell.textContent.replace(/,/g, '')) : 0;
                const total = parseInt(totalCell.textContent.replace(/,/g, ''));
                
                if (total > 0) {
                    const yieldPercent = Math.round((good / total) * 100);
                    const yieldBadge = document.createElement('span');
                    yieldBadge.className = 'yield-badge';
                    
                    if (yieldPercent >= 95) {
                        yieldBadge.className += ' yield-high';
                        yieldBadge.innerHTML = `<i class="fas fa-chart-line"></i> ${yieldPercent}%`;
                    } else if (yieldPercent >= 85) {
                        yieldBadge.className += ' yield-medium';
                        yieldBadge.innerHTML = `<i class="fas fa-chart-bar"></i> ${yieldPercent}%`;
                    } else {
                        yieldBadge.className += ' yield-low';
                        yieldBadge.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ${yieldPercent}%`;
                    }
                    
                    totalCell.appendChild(yieldBadge);
                }
            }
        });

        // Add role indicator
        const userRole = "{{ auth()->user()->role }}";
        const pageTitle = document.querySelector('.page-title');
        const roleBadge = document.createElement('span');
        roleBadge.className = `role-badge badge-${userRole}`;
        roleBadge.textContent = userRole.charAt(0).toUpperCase() + userRole.slice(1);
        pageTitle.appendChild(roleBadge);

        // Row hover effects
        document.querySelectorAll('.production-table tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.boxShadow = 'inset 4px 0 0 #10b981';
            });
            row.addEventListener('mouseleave', function() {
                this.style.boxShadow = 'none';
            });
        });

        // Delete confirmation
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const date = this.closest('tr').querySelector('.date-cell').textContent;
                const product = this.closest('tr').querySelector('.product-cell').textContent;
                if (!confirm(`Yakin ingin menghapus produksi ${product.trim()} tanggal ${date.trim()}?`)) {
                    e.preventDefault();
                }
            });
        });
    });
</script>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="page-title">
        <i class="fas fa-industry"></i>
        Data Produksi
    </div>
    @if(auth()->user()->role === 'produksi')
    <a href="{{ route('produksi.create') }}" class="add-btn">
        <i class="fas fa-plus"></i>
        Tambah Produksi
    </a>
    @endif
</div>

<!-- PRODUCTION STATISTICS -->
<div class="production-stats">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
            <i class="fas fa-boxes"></i>
        </div>
        <div class="stat-content">
            <h3>{{ number_format($produksis->sum('total_produksi')) }}</h3>
            <p>Total Produksi</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6, #2563eb);">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-content">
            <h3>{{ number_format($produksis->sum('qty_good')) }}</h3>
            <p>Qty Good</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
            <i class="fas fa-times-circle"></i>
        </div>
        <div class="stat-content">
            <h3>{{ number_format($produksis->sum('qty_defect')) }}</h3>
            <p>Qty Defect</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <i class="fas fa-chart-pie"></i>
        </div>
        <div class="stat-content">
            <h3>
                @php
                    $totalGood = $produksis->sum('qty_good');
                    $totalAll = $produksis->sum('total_produksi');
                    $yield = $totalAll > 0 ? round(($totalGood / $totalAll) * 100) : 0;
                    echo $yield . '%';
                @endphp
            </h3>
            <p>Yield Rate</p>
        </div>
    </div>
</div>

<!-- PRODUCTION TABLE -->
<div class="table-container">
    <table class="production-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Mesin</th>
                <th>Shift</th>
                <th>Qty Good</th>
                <th>Qty Defect</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produksis as $produksi)
            <tr>
                <td style="font-weight: 600; color: #475569;">{{ $loop->iteration }}</td>
                <td class="date-cell">{{ $produksi->tanggal }}</td>
                <td>
                    <div class="product-cell">
                        <div class="product-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div>
                            <div style="font-weight: 500;">{{ optional($produksi->produk)->nama_produk }}</div>
                            <div style="font-size: 11px; color: #64748b;">{{ optional($produksi->produk)->kode_produk }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <span class="machine-badge">
                        <i class="fas fa-cog"></i>
                        {{ optional($produksi->mesin)->nama_mesin }}
                    </span>
                </td>
                <td>
                    <span class="shift-badge">
                        <i class="fas fa-clock"></i>
                        {{ optional($produksi->shift)->nama_shift }}
                    </span>
                </td>
                <td class="qty-good">{{ number_format($produksi->qty_good) }}</td>
                <td class="qty-defect">{{ number_format($produksi->qty_defect) }}</td>
                <td class="qty-total">{{ number_format($produksi->total_produksi) }}</td>
                <td>
                    <div class="action-buttons">
                        <!-- DETAIL BUTTON (ALL ROLES) -->
                       @if(in_array(auth()->user()->role, ['manager', 'qc']))
                            <a href="{{ route('produksi.show', $produksi->id_produksi) }}" 
                            class="btn-action btn-detail">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        @endif


                        <!-- EDIT & DELETE (PRODUKSI ONLY) -->
                        @if(auth()->user()->role === 'produksi')
                        <a href="{{ route('produksi.edit', $produksi->id_produksi) }}" 
                           class="btn-action btn-edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('produksi.destroy', $produksi->id_produksi) }}" 
                              method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9">
                    <div class="empty-state">
                        <i class="fas fa-industry"></i>
                        <h3>Belum ada data produksi</h3>
                        <p>
                            @if(auth()->user()->role === 'produksi')
                                Tambahkan produksi pertama Anda
                            @else
                                Data produksi akan muncul di sini
                            @endif
                        </p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($produksis->count() > 0)
    <div class="table-footer">
        <div>
            <i class="fas fa-info-circle" style="color: #10b981; margin-right: 8px;"></i>
            Total: <strong>{{ $produksis->count() }}</strong> record produksi
        </div>
        <div>
            <i class="fas fa-chart-bar" style="margin-right: 8px;"></i>
            <span style="color: #10b981;">{{ number_format($produksis->sum('qty_good')) }} good</span>
            • 
            <span style="color: #ef4444;">{{ number_format($produksis->sum('qty_defect')) }} defect</span>
        </div>
    </div>
    @endif
</div>
@endsection