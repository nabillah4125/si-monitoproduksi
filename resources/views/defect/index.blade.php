@extends('layouts.app')

@section('title', 'Data Defect')

@section('content')
<style>
    /* DEFECT TABLE STYLING - 60 LINES */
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
        color: #ef4444;
        font-size: 26px;
    }
    .add-btn {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }
    .add-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(239, 68, 68, 0.4);
    }
    .alert-success {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }
    .defect-stats {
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
    .defect-table {
        width: 100%;
        border-collapse: collapse;
    }
    .defect-table thead {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    }
    .defect-table th {
        padding: 18px 20px;
        text-align: left;
        font-weight: 600;
        color: #475569;
        border-bottom: 2px solid #e2e8f0;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .defect-table td {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
    }
    .defect-table tbody tr {
        transition: background 0.2s;
    }
    .defect-table tbody tr:hover {
        background: #fef2f2;
    }
    .defect-code {
        font-family: 'Courier New', monospace;
        font-weight: 700;
        color: #ef4444;
        font-size: 15px;
    }
    .category-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .category-major { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }
    .category-minor { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .category-critical { background: #fecaca; color: #991b1b; border: 1px solid #fca5a5; }
    .category-observation { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
    .description {
        font-size: 13px;
        color: #64748b;
        max-width: 250px;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        
        -webkit-box-orient: vertical;
    }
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
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        .defect-stats {
            grid-template-columns: 1fr;
        }
        .defect-table {
            display: block;
            overflow-x: auto;
        }
        .action-buttons {
            flex-direction: column;
        }
        .description {
            max-width: 150px;
        }
    }
</style>

<script>
    // DEFECT TABLE ENHANCEMENTS - 30 LINES
    document.addEventListener('DOMContentLoaded', function() {
        // Add row hover effects with severity indication
        document.querySelectorAll('.defect-table tbody tr').forEach(row => {
            const categoryCell = row.querySelector('.category-badge');
            if (categoryCell) {
                const category = categoryCell.textContent.toLowerCase();
                row.addEventListener('mouseenter', function() {
                    if (category.includes('critical') || category.includes('major')) {
                        this.style.boxShadow = 'inset 4px 0 0 #ef4444';
                    } else if (category.includes('minor')) {
                        this.style.boxShadow = 'inset 4px 0 0 #f59e0b';
                    } else {
                        this.style.boxShadow = 'inset 4px 0 0 #3b82f6';
                    }
                });
                row.addEventListener('mouseleave', function() {
                    this.style.boxShadow = 'none';
                });
            }
        });

        // Delete confirmation with defect name
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const defectName = this.closest('tr').querySelector('td:nth-child(3)').textContent;
                if (!confirm(`Yakin ingin menghapus defect "${defectName.trim()}"?`)) {
                    e.preventDefault();
                }
            });
        });

        // Auto-hide success message after 5 seconds
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.opacity = '0';
                successAlert.style.transform = 'translateY(-10px)';
                successAlert.style.transition = 'all 0.5s ease';
                setTimeout(() => successAlert.remove(), 500);
            }, 5000);
        }

        // Add click to view details
        document.querySelectorAll('.description').forEach(desc => {
            desc.style.cursor = 'pointer';
            desc.title = 'Klik untuk lihat lengkap';
            desc.addEventListener('click', function() {
                alert('Deskripsi lengkap:\n\n' + this.textContent);
            });
        });
    });
</script>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="page-title">
        <i class="fas fa-exclamation-triangle"></i>
        Data Defect
    </div>
    <a href="{{ route('defect.create') }}" class="add-btn">
        <i class="fas fa-plus"></i>
        Tambah Defect
    </a>
</div>

<!-- SUCCESS MESSAGE -->
@if (session('success'))
<div class="alert-success">
    <i class="fas fa-check-circle"></i>
    {{ session('success') }}
</div>
@endif

<!-- DEFECT STATISTICS -->
<div class="defect-stats">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
            <i class="fas fa-exclamation-circle"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $defects->count() }}</h3>
            <p>Total Defect</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #dc2626, #991b1b);">
            <i class="fas fa-times-circle"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $defects->whereIn('kategori_defect', ['Critical', 'Major'])->count() }}</h3>
            <p>Defect Kritis/Major</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <i class="fas fa-exclamation"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $defects->where('kategori_defect', 'Minor')->count() }}</h3>
            <p>Defect Minor</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6, #2563eb);">
            <i class="fas fa-eye"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $defects->where('kategori_defect', 'Observation')->count() }}</h3>
            <p>Observasi</p>
        </div>
    </div>
</div>

<!-- DEFECT TABLE -->
<div class="table-container">
    <table class="defect-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Defect</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($defects as $defect)
            <tr>
                <td style="font-weight: 600; color: #475569;">{{ $loop->iteration }}</td>
                <td>
                    <span class="defect-code">{{ $defect->kode_defect }}</span>
                </td>
                <td style="font-weight: 500;">{{ $defect->nama_defect }}</td>
                <td>
                    @php
                        $category = strtolower($defect->kategori_defect);
                        $badgeClass = 'category-observation';
                        if (str_contains($category, 'major')) $badgeClass = 'category-major';
                        if (str_contains($category, 'critical')) $badgeClass = 'category-critical';
                        if (str_contains($category, 'minor')) $badgeClass = 'category-minor';
                    @endphp
                    <span class="category-badge {{ $badgeClass }}">
                        <i class="fas 
                            @if(str_contains($category, 'critical')) fa-skull-crossbones
                            @elseif(str_contains($category, 'major')) fa-exclamation-triangle
                            @elseif(str_contains($category, 'minor')) fa-exclamation
                            @else fa-eye
                            @endif
                        "></i>
                        {{ $defect->kategori_defect }}
                    </span>
                </td>
                <td>
                    <div class="description" title="{{ $defect->keterangan }}">
                        {{ $defect->keterangan ?: '-' }}
                    </div>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('defect.edit', $defect->id_defect) }}" 
                           class="btn-action btn-edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('defect.destroy', $defect->id_defect) }}" 
                              method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Belum ada data defect</h3>
                        <p>Tambahkan defect pertama Anda</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($defects->count() > 0)
    <div class="table-footer">
        <div>
            <i class="fas fa-info-circle" style="color: #ef4444; margin-right: 8px;"></i>
            Total: <strong>{{ $defects->count() }}</strong> defect terdaftar
        </div>
        <div>
            <i class="fas fa-chart-pie" style="margin-right: 8px;"></i>
            <span style="color: #dc2626;">{{ $defects->whereIn('kategori_defect', ['Critical', 'Major'])->count() }} kritis</span>
            • 
            <span style="color: #f59e0b;">{{ $defects->where('kategori_defect', 'Minor')->count() }} minor</span>
        </div>
    </div>
    @endif
</div>
@endsection