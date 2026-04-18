<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Order - Rice Shop</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
        h1 { color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        select, input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn { padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background: #218838; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #5a6268; }
        .error { color: red; font-size: 14px; }
        .price-info { background: #e9ecef; padding: 15px; border-radius: 4px; margin-top: 10px; }
        .nav { background: #333; padding: 15px; margin-bottom: 20px; }
        .nav a { color: white; margin-right: 20px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="nav">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('rices.index') }}">Rice Products</a>
        <a href="{{ route('orders.index') }}">Orders</a>
        <a href="{{ route('payments.index') }}">Payments</a>
    </div>
    <div class="container">
        <h1>Create New Order</h1>
        
        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('orders.store') }}">
            @csrf
            <div class="form-group">
                <label for="rice_id">Select Rice Product</label>
                <select name="rice_id" id="rice_id" required>
                    <option value="">-- Select Rice --</option>
                    @foreach($rices as $rice)
                        <option value="{{ $rice->id }}" data-price="{{ $rice->price_per_kg }}" data-stock="{{ $rice->stock }}">
                            {{ $rice->name }} - ₱{{ number_format($rice->price_per_kg, 2) }}/kg (Stock: {{ $rice->stock }} kg)
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label for="quantity">Quantity (KG)</label>
                <input type="number" name="quantity" id="quantity" step="0.1" min="0.1" required>
            </div>

            <div class="price-info">
                <p><strong>Price per KG:</strong> <span id="price-per-kg">₱0.00</span></p>
                <p><strong>Total Cost:</strong> <span id="total-cost">₱0.00</span></p>
            </div>

            <button type="submit" class="btn">Create Order</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script>
        const riceSelect = document.getElementById('rice_id');
        const quantityInput = document.getElementById('quantity');
        const pricePerKg = document.getElementById('price-per-kg');
        const totalCost = document.getElementById('total-cost');

        function calculateTotal() {
            const selectedOption = riceSelect.options[riceSelect.selectedIndex];
            const price = selectedOption.dataset.price || 0;
            const qty = quantityInput.value || 0;
            
            pricePerKg.textContent = '₱' + parseFloat(price).toFixed(2);
            totalCost.textContent = '₱' + (price * qty).toFixed(2);
        }

        riceSelect.addEventListener('change', calculateTotal);
        quantityInput.addEventListener('input', calculateTotal);
    </script>
</body>
</html>