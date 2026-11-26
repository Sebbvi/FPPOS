@extends('layout')

@section('title', 'POS Terminal')

@section('content')
<div class="row g-4">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">New Sale Transaction</h5>
            </div>
            <div class="card-body">
                <form action="{{ url('/pos') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Product</label>
                        <select name="product_id" id="productSelect" class="form-select" required>
                            <option value="" data-price="0" data-stock="0">-- Select Product --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                        data-price="{{ $product->price }}"
                                        data-stock="{{ $product->stock_quantity }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} — ₱{{ number_format($product->price, 2) }} ({{ $product->stock_quantity }} in stock)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Customer (Optional)</label>
                        <select name="customer_id" class="form-select">
                            <option value="">Walk-in Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" id="quantityInput" class="form-control" min="1" value="{{ old('quantity', 1) }}" required>
                        <div class="form-text" id="stockHelper">Select a product to view available stock.</div>
                    </div>

                    <div class="alert alert-secondary d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">Estimated Total:</span>
                        <span class="fs-4 fw-bold text-primary" id="totalDisplay">₱0.00</span>
                    </div>

                    <button type="submit" class="btn btn-success w-100 btn-lg">Complete Sale</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Available Catalog</h5>
                <span class="badge bg-light text-dark">{{ $products->count() }} items</span>
            </div>
            <div class="card-body">
                @if($products->isEmpty())
                    <p class="text-muted mb-0">No active products with stock available. Add stock in the Products tab.</p>
                @else
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                        @foreach($products as $product)
                        <div class="col">
                            <div class="card h-100 border product-card" style="cursor: pointer;" onclick="selectProduct({{ $product->id }})">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 130px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center" style="height: 130px;">
                                        No Image
                                    </div>
                                @endif
                                <div class="card-body p-2">
                                    <h6 class="card-title mb-1 text-truncate">{{ $product->name }}</h6>
                                    <div class="fw-bold text-primary">₱{{ number_format($product->price, 2) }}</div>
                                    <small class="text-muted">Stock: {{ $product->stock_quantity }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const productSelect = document.getElementById('productSelect');
    const quantityInput = document.getElementById('quantityInput');
    const totalDisplay = document.getElementById('totalDisplay');
    const stockHelper = document.getElementById('stockHelper');

    function updateSummary() {
        const selected = productSelect.options[productSelect.selectedIndex];
        const price = parseFloat(selected.getAttribute('data-price')) || 0;
        const stock = parseInt(selected.getAttribute('data-stock')) || 0;
        const qty = parseInt(quantityInput.value) || 0;

        if (selected.value) {
            stockHelper.textContent = `Available stock: ${stock}`;
        } else {
            stockHelper.textContent = 'Select a product to view available stock.';
        }

        const total = price * qty;
        totalDisplay.textContent = '₱' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function selectProduct(id) {
        productSelect.value = id;
        updateSummary();
    }

    productSelect.addEventListener('change', updateSummary);
    quantityInput.addEventListener('input', updateSummary);
    updateSummary();
</script>
@endpush
