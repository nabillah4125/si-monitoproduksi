@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Dashboard</h3>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Produksi</h6>
                    <h3>{{ $totalProduksi }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Defect</h6>
                    <h3>{{ $totalDefect }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
