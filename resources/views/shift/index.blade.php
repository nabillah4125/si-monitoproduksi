@extends('layouts.app')

@section('title', 'Data Shift')

@section('content')
<style>
    /* SHIFT TABLE STYLING - 60 LINES */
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
        color: #3b82f6;
        font-size: 26px;
    }
    .add-btn {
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
    .add-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(59, 130, 246, 0.4);
    }
    .shift-stats {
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
    .shift-table {
        width: 100%;
        border-collapse: collapse;
    }
    .shift-table thead {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    }
    .shift-table th {
        padding: 18px 20px;
        text-align: left;
        font-weight: 600;
        color: #475569;
        border-bottom: 2px solid #e2e8f0;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .shift-table td {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
    }
    .shift-table tbody tr {
        transition: background 0.2s;
    }
    .shift-table tbody tr:hover {
        background: #f8fafc;
    }
    .shift-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }
    .time-cell {
        font-family: 'Courier New', monospace;
        font-weight: 600;
        color: #1e293b;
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
        .shift-stats {
            grid-template-columns: 1fr;
        }
        .shift-table {
            display: block;
            overflow-x: auto;
        }
        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<script>
    // ENHANCEMENTS - 30 LINES
    document.addEventListener('DOMContentLoaded', function() {
        // Calculate shift hours and duration
        document.querySelectorAll('.shift-table tbody tr').forEach(row => {
            const startCell = row.querySelector('.time-cell:nth-child(3)');
            const endCell = row.querySelector('.time-cell:nth-child(4)');
            
            if (startCell && endCell) {
                const startTime = startCell.textContent.trim();
                const endTime = endCell.textContent.trim();
                
                // Add duration badge
                const duration = calculateDuration(startTime, endTime);
                if (duration) {
                    const durationBadge = document.createElement('span');
                    durationBadge.className = 'shift-badge ml-2';
                    durationBadge.innerHTML = `<i class="fas fa-clock"></i> ${duration}`;
                    endCell.appendChild(durationBadge);
                }
            }
        });

        function calculateDuration(start, end) {
            const startParts = start.split(':');
            const endParts = end.split(':');
            
            if (startParts.length === 2 && endParts.length === 2) {
                const startHour = parseInt(startParts[0]);
                const endHour = parseInt(endParts[0]);
                const duration = endHour - startHour;
                
                if (duration > 0) {
                    return `${duration} jam`;
                }
            }
            return null;
        }

        // Delete confirmation
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const shiftName = this.closest('tr').querySelector('td:nth-child(2)').textContent;
                if (!confirm(`Yakin ingin menghapus shift "${shiftName.trim()}"?`)) {
                    e.preventDefault();
                }
            });
        });

        // Row hover effects
        document.querySelectorAll('.shift-table tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.boxShadow = 'inset 4px 0 0 #3b82f6';
            });
            row.addEventListener('mouseleave', function() {
                this.style.boxShadow = 'none';
            });
        });
    });
</script>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="page-title">
        <i class="fas fa-clock"></i>
        Data Shift
    </div>
    <a href="{{ route('shift.create') }}" class="add-btn">
        <i class="fas fa-plus"></i>
        Tambah Shift
    </a>
</div>

<!-- SHIFT STATISTICS -->
<div class="shift-stats">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6, #2563eb);">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $shifts->count() }}</h3>
            <p>Total Shift</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
            <i class="fas fa-sun"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $shifts->filter(fn($s) => (int)explode(':', $s->jam_mulai)[0] < 12)->count() }}</h3>
            <p>Shift Pagi</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
            <i class="fas fa-moon"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $shifts->filter(fn($s) => (int)explode(':', $s->jam_mulai)[0] >= 12)->count() }}</h3>
            <p>Shift Malam</p>
        </div>
    </div>
</div>

<!-- SHIFT TABLE -->
<div class="table-container">
    <table class="shift-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Shift</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($shifts as $shift)
            <tr>
                <td style="font-weight: 600; color: #475569;">{{ $loop->iteration }}</td>
                <td>
                    <div style="font-weight: 600; color: #1e293b;">{{ $shift->nama_shift }}</div>
                    <span class="shift-badge">
                        @if((int)explode(':', $shift->jam_mulai)[0] < 12)
                            <i class="fas fa-sun"></i> Pagi
                        @else
                            <i class="fas fa-moon"></i> Malam
                        @endif
                    </span>
                </td>
                <td class="time-cell">{{ $shift->jam_mulai }}</td>
                <td class="time-cell">{{ $shift->jam_selesai }}</td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('shift.edit', $shift->id_shift) }}" 
                           class="btn-action btn-edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('shift.destroy', $shift->id_shift) }}" 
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
                <td colspan="5">
                    <div class="empty-state">
                        <i class="fas fa-clock"></i>
                        <h3>Belum ada data shift</h3>
                        <p>Tambahkan shift pertama Anda</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($shifts->count() > 0)
    <div class="table-footer">
        <div>
            <i class="fas fa-info-circle" style="color: #3b82f6; margin-right: 8px;"></i>
            Total: <strong>{{ $shifts->count() }}</strong> shift aktif
        </div>
        <div>
            <i class="fas fa-sync-alt" style="margin-right: 8px;"></i>
            Terakhir diperbarui: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
    @endif
</div>
@endsection