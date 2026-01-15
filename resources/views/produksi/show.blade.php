@extends('layouts.app')

@section('title', 'Detail Produksi')

@section('content')
<style>
    /* DETAIL PRODUCTION STYLING - 60 LINES */
    .detail-wrapper { max-width: 1000px; margin: 0 auto; }
    .back-btn {
        background: #f1f5f9; color: #475569; padding: 10px 20px;
        border-radius: 8px; text-decoration: none; font-weight: 600;
        display: inline-flex; align-items: center; gap: 8px; margin-bottom: 25px;
        transition: all 0.3s; border: 1px solid #e2e8f0;
    }
    .back-btn:hover { background: #e2e8f0; transform: translateX(-5px); }
    .header-section {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #e2e8f0;
    }
    .header-title {
        font-size: 28px; font-weight: 700; color: #1e293b;
        display: flex; align-items: center; gap: 12px;
    }
    .header-title i { color: #3b82f6; font-size: 26px; }
    .production-id {
        background: #3b82f6; color: white; padding: 4px 12px;
        border-radius: 20px; font-size: 14px; font-weight: 600;
        margin-left: 10px;
    }
    .production-summary {
        background: white; padding: 25px; border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 30px;
        border: 1px solid #e2e8f0;
    }
    .summary-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px; margin-bottom: 25px;
    }
    .summary-item {
        background: #f8fafc; padding: 20px; border-radius: 10px;
        border: 1px solid #e2e8f0;
    }
    .summary-label {
        font-size: 12px; color: #64748b; text-transform: uppercase;
        letter-spacing: 0.5px; margin-bottom: 8px; font-weight: 600;
    }
    .summary-value {
        font-size: 20px; font-weight: 700; color: #1e293b;
    }
    .summary-desc { font-size: 12px; color: #94a3b8; margin-top: 5px; }
    .performance-metrics {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px; margin-top: 25px; padding-top: 20px; border-top: 1px solid #e2e8f0;
    }
    .metric-card {
        text-align: center; padding: 15px; border-radius: 8px;
        transition: transform 0.3s;
    }
    .metric-card:hover { transform: translateY(-5px); }
    .metric-value {
        font-size: 24px; font-weight: 700; margin-bottom: 5px;
    }
    .metric-label { font-size: 12px; color: #64748b; }
    .defect-section {
        background: white; padding: 25px; border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-top: 30px;
        border: 1px solid #e2e8f0;
    }
    .section-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #e2e8f0;
    }
    .section-title {
        font-size: 22px; font-weight: 700; color: #1e293b;
        display: flex; align-items: center; gap: 10px;
    }
    .section-title i { color: #ef4444; }
    .add-defect-btn {
        background: linear-gradient(135deg, #ef4444, #dc2626); color: white;
        padding: 10px 20px; border-radius: 8px; text-decoration: none;
        font-weight: 600; display: flex; align-items: center; gap: 8px;
        transition: all 0.3s; box-shadow: 0 4px 12px rgba(239,68,68,0.3);
    }
    .add-defect-btn:hover {
        transform: translateY(-2px); box-shadow: 0 6px 15px rgba(239,68,68,0.4);
    }
    .defect-table {
        width: 100%; border-collapse: collapse; margin-top: 15px;
    }
    .defect-table th {
        background: #f8fafc; padding: 15px; text-align: left;
        font-weight: 600; color: #475569; border-bottom: 2px solid #e2e8f0;
        font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;
    }
    .defect-table td {
        padding: 15px; border-bottom: 1px solid #f1f5f9; color: #475569;
    }
    .defect-table tbody tr:hover { background: #f8fafc; }
    .severity-badge {
        display: inline-block; padding: 5px 12px; border-radius: 20px;
        font-size: 12px; font-weight: 600;
    }
    .severity-low { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
    .severity-medium { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .severity-high { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .action-buttons {
        display: flex; gap: 8px; justify-content: center;
    }
    .btn-action {
        padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 500;
        cursor: pointer; transition: all 0.2s; border: none; text-decoration: none;
        display: inline-flex; align-items: center; gap: 5px;
    }
    .btn-edit {
        background: #fef3c7; color: #92400e; border: 1px solid #fde68a;
    }
    .btn-edit:hover { background: #fde68a; transform: translateY(-1px); }
    .btn-delete {
        background: #fee2e2; color: #dc2626; border: 1px solid #fecaca;
    }
    .btn-delete:hover { background: #fecaca; transform: translateY(-1px); }
    .empty-state {
        text-align: center; padding: 50px 20px; color: #94a3b8;
    }
    .empty-state i {
        font-size: 48px; margin-bottom: 15px; opacity: 0.5;
    }
    .empty-state h3 {
        font-size: 18px; margin-bottom: 10px; color: #64748b;
    }
    .role-restriction {
        padding: 15px; background: #fef3c7; border-radius: 8px;
        border: 1px solid #fde68a; text-align: center; margin-top: 20px;
        font-size: 14px; color: #92400e;
    }
    @media (max-width: 768px) {
        .header-section { flex-direction: column; align-items: flex-start; gap: 15px; }
        .summary-grid { grid-template-columns: 1fr; }
        .performance-metrics { grid-template-columns: 1fr; }
        .section-header { flex-direction: column; align-items: flex-start; gap: 15px; }
        .defect-table { display: block; overflow-x: auto; }
        .action-buttons { flex-direction: column; }
    }
</style>

<script>
    // DETAIL PAGE ENHANCEMENTS - 30 LINES
    document.addEventListener('DOMContentLoaded', function() {
        
        
        // Yield calculation
        const yieldPercent = total > 0 ? Math.round((qtyGood / total) * 100) : 0;
        const defectPercent = total > 0 ? Math.round((qtyDefect / total) * 100) : 0;
        
        // Update yield metric
        const yieldEl = document.getElementById('yieldMetric');
        if (yieldEl) {
            yieldEl.textContent = `${yieldPercent}%`;
            yieldEl.style.color = yieldPercent >= 95 ? '#10b981' : 
                                 yieldPercent >= 85 ? '#f59e0b' : '#ef4444';
        }
        
        // Update defect rate metric
        const defectRateEl = document.getElementById('defectRateMetric');
        if (defectRateEl) {
            defectRateEl.textContent = `${defectPercent}%`;
            defectRateEl.style.color = defectPercent <= 5 ? '#10b981' : 
                                     defectPercent <= 15 ? '#f59e0b' : '#ef4444';
        }
        
        // Add severity color coding
        document.querySelectorAll('.defect-table tbody tr').forEach(row => {
            const severityCell = row.querySelector('td:nth-child(5)');
            if (severityCell) {
                const severity = severityCell.textContent.toLowerCase();
                const badge = document.createElement('span');
                badge.className = 'severity-badge';
                
                if (severity.includes('low') || severity.includes('ringan')) {
                    badge.className += ' severity-low';
                    badge.innerHTML = `<i class="fas fa-info-circle"></i> ${severityCell.textContent}`;
                } else if (severity.includes('medium') || severity.includes('sedang')) {
                    badge.className += ' severity-medium';
                    badge.innerHTML = `<i class="fas fa-exclamation"></i> ${severityCell.textContent}`;
                } else {
                    badge.className += ' severity-high';
                    badge.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ${severityCell.textContent}`;
                }
                
                severityCell.innerHTML = '';
                severityCell.appendChild(badge);
            }
        });
        
        // Row hover effects
        document.querySelectorAll('.defect-table tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.boxShadow = 'inset 4px 0 0 #ef4444';
            });
            row.addEventListener('mouseleave', function() {
                this.style.boxShadow = 'none';
            });
        });
        
        // Delete confirmation with defect details
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const defectName = this.closest('tr').querySelector('td:nth-child(3)').textContent;
                const qty = this.closest('tr').querySelector('td:nth-child(4)').textContent;
                if (!confirm(`Yakin ingin menghapus defect ${defectName.trim()} (${qty} pcs)?`)) {
                    e.preventDefault();
                }
            });
        });
        
        // Add timestamp to page
        const timestampEl = document.createElement('div');
        timestampEl.innerHTML = `
            <div style="font-size: 12px; color: #94a3b8; margin-top: 20px; text-align: right;">
                <i class="fas fa-clock"></i> Terakhir dilihat: ${new Date().toLocaleString('id-ID')}
            </div>
        `;
        document.querySelector('.defect-section').appendChild(timestampEl);
    });
</script>

<div class="detail-wrapper">
    <!-- BACK BUTTON -->
    <a href="{{ route('produksi.index') }}" class="back-btn">
        <i class="fas fa-arrow-left"></i> Kembali ke Data Produksi
    </a>

    <!-- HEADER SECTION -->
    <div class="header-section">
        <div class="header-title">
            <i class="fas fa-info-circle"></i>
            Detail Produksi
            <span class="production-id">ID: {{ $produksi->id_produksi }}</span>
        </div>
    </div>

    <!-- PRODUCTION SUMMARY -->
    <div class="production-summary">
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-label">Tanggal Produksi</div>
                <div class="summary-value">{{ $produksi->tanggal }}</div>
                <div class="summary-desc">
                    <i class="fas fa-calendar"></i> Tanggal pelaksanaan produksi
                </div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Produk</div>
                <div class="summary-value">{{ $produksi->produk->nama_produk }}</div>
                <div class="summary-desc">
                    <i class="fas fa-box"></i> {{ $produksi->produk->kode_produk }}
                </div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Mesin</div>
                <div class="summary-value">{{ $produksi->mesin->nama_mesin }}</div>
                <div class="summary-desc">
                    <i class="fas fa-cog"></i> {{ $produksi->mesin->kode_mesin }}
                </div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Shift</div>
                <div class="summary-value">{{ $produksi->shift->nama_shift }}</div>
                <div class="summary-desc">
                    <i class="fas fa-clock"></i> {{ $produksi->shift->jam_mulai }} - {{ $produksi->shift->jam_selesai }}
                </div>
            </div>
        </div>

        <!-- PERFORMANCE METRICS -->
        <div class="performance-metrics">
            <div class="metric-card" style="background: #d1fae5; border: 1px solid #a7f3d0;">
                <div class="metric-value" style="color: #065f46;">
                    {{ number_format($produksi->qty_good) }}
                </div>
                <div class="metric-label">
                    <i class="fas fa-check-circle"></i> Qty Good
                </div>
            </div>
            <div class="metric-card" style="background: #fee2e2; border: 1px solid #fecaca;">
                <div class="metric-value" style="color: #991b1b;">
                    {{ number_format($produksi->qty_defect) }}
                </div>
                <div class="metric-label">
                    <i class="fas fa-times-circle"></i> Qty Defect
                </div>
            </div>
            <div class="metric-card" style="background: #dbeafe; border: 1px solid #bfdbfe;">
                <div class="metric-value" style="color: #1e40af;">
                    {{ number_format($produksi->total_produksi) }}
                </div>
                <div class="metric-label">
                    <i class="fas fa-calculator"></i> Total Produksi
                </div>
            </div>
            <div class="metric-card" style="background: #fef3c7; border: 1px solid #fde68a;">
                <div class="metric-value" id="yieldMetric">0%</div>
                <div class="metric-label">
                    <i class="fas fa-chart-line"></i> Yield Rate
                </div>
            </div>
            <div class="metric-card" style="background: #fce7f3; border: 1px solid #fbcfe8;">
                <div class="metric-value" id="defectRateMetric">0%</div>
                <div class="metric-label">
                    <i class="fas fa-exclamation-triangle"></i> Defect Rate
                </div>
            </div>
        </div>
    </div>

    <!-- DEFECT DETAILS SECTION -->
    <div class="defect-section">
        <div class="section-header">
            <div class="section-title">
                <i class="fas fa-exclamation-triangle"></i>
                Detail Defect
                <span style="font-size: 14px; color: #64748b; margin-left: 10px;">
                    ({{ $produksi->produksiDefects->count() }} defect ditemukan)
                </span>
            </div>
            
            <!-- QC ONLY: ADD DEFECT BUTTON -->
            @if(auth()->user()->role === 'qc')
            <a href="{{ route('produksi.detail.create', $produksi->id_produksi) }}" 
               class="add-defect-btn">
                <i class="fas fa-plus"></i> Input Defect
            </a>
            @endif
        </div>

        <!-- DEFECT TABLE -->
        @if($produksi->produksiDefects->count() > 0)
        <table class="defect-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Line Produksi</th>
                    <th>Jenis Defect</th>
                    <th class="text-center">Qty</th>
                    <th>Severity</th>
                    <th>Keterangan</th>
                    @if(auth()->user()->role === 'qc')
                    <th class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($produksi->produksiDefects as $i => $defect)
                <tr>
                    <td style="font-weight: 600; color: #475569;">{{ $i + 1 }}</td>
                    <td style="font-weight: 500;">{{ $defect->line_produksi }}</td>
                    <td>
                        <div style="font-weight: 600; color: #1e293b;">
                            {{ $defect->defect->nama_defect ?? '-' }}
                        </div>
                        <div style="font-size: 11px; color: #64748b;">
                            {{ $defect->defect->kategori_defect ?? '' }}
                        </div>
                    </td>
                    <td class="text-center" style="font-weight: 700; color: #ef4444;">
                        {{ $defect->qty }}
                    </td>
                    <td>{{ $defect->severity }}</td>
                    <td>
                        <div style="font-size: 13px; color: #475569;">
                            {{ $defect->keterangan ?: '-' }}
                        </div>
                    </td>
                    
                    <!-- QC ONLY: ACTIONS -->
                    @if(auth()->user()->role === 'qc')
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('produksi.detail.edit', $defect->id) }}" 
                               class="btn-action btn-edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('produksi.detail.destroy', $defect->id) }}" 
                                  method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <i class="fas fa-clipboard-check"></i>
            <h3>Tidak ada defect tercatat</h3>
            <p>Produksi ini memiliki 0 defect</p>
            
            @if(auth()->user()->role === 'qc')
            <div style="margin-top: 20px;">
                <a href="{{ route('produksi.detail.create', $produksi->id_produksi) }}" 
                   class="add-defect-btn" style="display: inline-flex;">
                    <i class="fas fa-plus"></i> Tambahkan Defect Pertama
                </a>
            </div>
            @else
            <div class="role-restriction">
                <i class="fas fa-lock"></i>
                Hanya role QC yang dapat menambahkan defect
            </div>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection