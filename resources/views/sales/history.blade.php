@extends('layout')

@section('title', 'Sales History')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Sales History</h3>
    <div class="badge bg-success fs-6 p-2">Total Revenue: ₱{{ number_format($grandTotal, 2) }}</div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Date & Time</th>
                    <th>Product</th>
                    <th>Customer</th>
                    <th>Sold By</th>
                    <th>Qty</th>
                    <th>Total Price</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                <tr>
                    <td>{{ $sale->id }}</td>
                    <td>{{ \Carbon\Carbon::parse($sale->created_at)->format('M d, Y h:i A') }}</td>
                    <td>
                        {{ $sale->product->name ?? 'Deleted Product' }}
                        @if($sale->product && $sale->product->is_archived)
                            <span class="badge bg-warning text-dark">Archived</span>
                        @endif
                    </td>
                    <td>{{ $sale->customer->full_name ?? 'Walk-in Customer' }}</td>
                    <td>{{ $sale->seller->full_name ?? 'Unknown' }}</td>
                    <td>{{ $sale->quantity }}</td>
                    <td class="fw-bold text-success">₱{{ number_format($sale->total_price, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No sales recorded yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
