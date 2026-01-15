@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')
<style>
    /* ===== VARIABLES ===== */
    :root {
        --primary-color: #2563eb;
        --primary-light: #3b82f6;
        --secondary-color: #10b981;
        --danger-color: #ef4444;
        --warning-color: #f59e0b;
        --light-color: #f8fafc;
        --dark-color: #1e293b;
        --border-color: #e2e8f0;
        --text-color: #334155;
        --text-light: #64748b;
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.12);
        --shadow-md: 0 4px 6px rgba(0,0,0,0.08);
        --shadow-lg: 0 10px 25px rgba(0,0,0,0.1);
        --radius-sm: 6px;
        --radius-md: 10px;
        --radius-lg: 16px;
    }
    
    /* ===== BASE STYLES ===== */
    .container {
        background: #f8fafc;
        min-height: calc(100vh - 120px);
    }
    
    /* ===== HEADER SECTION ===== */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-color);
        margin-bottom: 2rem;
    }
    
    .page-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--dark-color);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .page-title i {
        color: var(--primary-color);
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        padding: 0.5rem;
        border-radius: var(--radius-md);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, #1d4ed8 100%);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius-md);
        font-weight: 600;
        box-shadow: var(--shadow-md);
        transition: all 0.3s ease;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    }
    
    /* ===== STATS CARDS ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(180deg, var(--primary-color) 0%, var(--primary-light) 100%);
    }
    
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.25rem;
    }
    
    .stat-card:nth-child(1) .stat-icon {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: var(--primary-color);
    }
    
    .stat-card:nth-child(2) .stat-icon {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: var(--secondary-color);
    }
    
    .stat-card:nth-child(3) .stat-icon {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: var(--warning-color);
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark-color);
        line-height: 1;
        margin-bottom: 0.25rem;
    }
    
    .stat-label {
        color: var(--text-light);
        font-size: 0.875rem;
        font-weight: 500;
    }
    
    /* ===== TABLE CONTAINER ===== */
    .table-container {
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-color);
        overflow: hidden;
        margin-bottom: 2rem;
        animation: fadeIn 0.5s ease-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* ===== TABLE HEADER ===== */
    .table-header {
        padding: 1.25rem 1.5rem;
        background: linear-gradient(90deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid var(--border-color);
    }
    
    .table-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--dark-color);
    }
    
    /* ===== TABLE STYLES ===== */
    .data-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .data-table thead {
        background: #f8fafc;
    }
    
    .data-table th {
        padding: 1rem 1.5rem;
        text-align: left;
        font-weight: 600;
        color: var(--text-color);
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid var(--border-color);
        white-space: nowrap;
    }
    
    .data-table tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid var(--border-color);
    }
    
    .data-table tbody tr:last-child {
        border-bottom: none;
    }
    
    .data-table tbody tr:hover {
        background: #f0f9ff;
    }
    
    .data-table td {
        padding: 1.25rem 1.5rem;
        color: var(--text-color);
        border-bottom: 1px solid #f1f5f9;
    }
    
    /* ===== TABLE CELL STYLES ===== */
    .product-id {
        font-weight: 600;
        color: var(--dark-color);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .product-id::before {
        content: "🆔";
        font-size: 0.875rem;
        opacity: 0.7;
    }
    
    .product-name {
        color: var(--text-color);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .product-name::before {
        content: "📦";
        font-size: 0.875rem;
        opacity: 0.7;
    }
    
    .target-value {
        color: var(--secondary-color);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .target-value::before {
        content: "🎯";
        font-size: 0.875rem;
        opacity: 0.7;
    }
    
    /* ===== ACTION BUTTONS ===== */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
    }
    
    .btn-edit {
        background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: var(--radius-sm);
        font-weight: 500;
        font-size: 0.875rem;
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        transition: all 0.3s ease;
    }
    
    .btn-edit:hover {
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
    }
    
    .btn-delete {
        background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: var(--radius-sm);
        font-weight: 500;
        font-size: 0.875rem;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        transition: all 0.3s ease;
    }
    
    .btn-delete:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
    }
    
    /* ===== EMPTY STATE ===== */
    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }
    
    .empty-icon {
        font-size: 3rem;
        margin-bottom: 1.5rem;
        opacity: 0.5;
        color: var(--text-light);
    }
    
    .empty-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
    }
    
    .empty-description {
        color: var(--text-light);
        margin-bottom: 1.5rem;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }
    
    /* ===== FOOTER ===== */
    .table-footer {
        padding: 1rem 1.5rem;
        background: #f8fafc;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: var(--text-light);
        font-size: 0.875rem;
    }
    
    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
        
        .page-title {
            justify-content: center;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .table-container {
            border-radius: var(--radius-md);
            overflow-x: auto;
        }
        
        .data-table {
            min-width: 600px;
        }
        
        .action-buttons {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .btn-edit,
        .btn-delete {
            width: 100%;
            justify-content: center;
        }
    }
    
    /* ===== UTILITIES ===== */
    .text-success {
        color: var(--secondary-color);
    }
    
    .text-muted {
        color: var(--text-light);
    }
    
    .font-semibold {
        font-weight: 600;
    }
</style>

<div class="container mx-auto px-4 py-8">
    
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-title">
            <i class="fas fa-box"></i>
            Data Produk
        </div>
        
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('produk.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i>
                Tambah Produk
            </a>
        @endif
    </div>
    
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="stat-value">{{ $produk->count() }}</div>
            <div class="stat-label">Total Produk</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-bullseye"></i>
            </div>
            <div class="stat-value">
                @if($produk->count() > 0)
                    {{ number_format($produk->sum('target_harian') / $produk->count()) }}
                @else
                    0
                @endif
            </div>
            <div class="stat-label">Target Rata-rata</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="stat-value">{{ auth()->user()->role === 'admin' ? 'Admin' : 'Viewer' }}</div>
            <div class="stat-label">Hak Akses</div>
        </div>
    </div>
    
    <!-- Table Container -->
    <div class="table-container">
        <div class="table-header">
            <div class="table-title">Daftar Produk</div>
        </div>
        
        @if($produk->count() > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID Produk</th>
                        <th>Nama Produk</th>
                        <th>Target Harian</th>
                        @if(auth()->user()->role === 'admin')
                            <th class="text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                
                <tbody>
                    @foreach($produk as $item)
                    <tr>
                        <td>
                            <div class="product-id">
                                {{ $item->id_produk }}
                            </div>
                        </td>
                        
                        <td>
                            <div class="product-name">
                                {{ $item->nama_produk }}
                            </div>
                        </td>
                        
                        <td>
                            <div class="target-value">
                                {{ number_format($item->target_harian) }} unit/hari
                            </div>
                        </td>
                        
                        @if(auth()->user()->role === 'admin')
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('produk.edit', $item->id_produk) }}" 
                                       class="btn-edit">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>
                                    
                                    <form action="{{ route('produk.destroy', $item->id_produk) }}" 
                                          method="POST" 
                                          class="inline-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')" 
                                                class="btn-delete">
                                            <i class="fas fa-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <!-- Table Footer -->
            <div class="table-footer">
                <div class="text-muted">
                    Menampilkan {{ $produk->count() }} data produk
                </div>
                <div class="text-muted">
                    Terakhir diperbarui: {{ now()->format('d/m/Y H:i') }}
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <div class="empty-title">Belum ada data produk</div>
                <div class="empty-description">
                    Tambahkan produk pertama Anda untuk mulai mengelola data produksi
                </div>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('produk.create') }}" class="btn-primary">
                        <i class="fas fa-plus"></i>
                        Tambah Produk Pertama
                    </a>
                @endif
            </div>
        @endif
    </div>
    
</div>

<script>
    // Menambahkan efek interaktif
    document.addEventListener('DOMContentLoaded', function() {
        // Animasi stat cards saat muncul
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 150);
        });
        
        // Animasi baris tabel
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateX(-20px)';
            
            setTimeout(() => {
                row.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                row.style.opacity = '1';
                row.style.transform = 'translateX(0)';
            }, index * 100);
        });
        
        // Efek hover untuk tabel
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#f0f9ff';
                this.style.transition = 'background-color 0.2s ease';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        });
    });
</script>
@endsection