<!DOCTYPE html>
<html>
<head>
    <title>Menu Kedai Kopi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-50">

<div class="max-w-5xl mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6 text-center text-amber-900">
        Menu - Meja {{ $meja }}
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        @foreach($products as $product)
        <div class="bg-white rounded-2xl shadow p-4 hover:shadow-lg transition">

            <h2 class="text-lg font-semibold">
                {{ $product->nama }}
            </h2>

            <p class="text-gray-500 mb-2">
                Rp {{ number_format($product->harga) }}
            </p>

            <div class="flex items-center gap-2 mb-3">
                <input type="number"
                       id="qty-{{ $product->id }}"
                       value="1"
                       min="1"
                       class="w-16 border rounded px-2 py-1 text-center">
            </div>

            <button onclick="pesan({{ $product->id }})"
                class="w-full bg-amber-800 text-white py-2 rounded-lg hover:bg-amber-900 transition">
                Pesan
            </button>

        </div>
        @endforeach

    </div>
</div>

<script>
function pesan(productId) {
    let qty = document.getElementById('qty-' + productId).value;

    fetch('/order', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            no_meja: "{{ $meja }}",
            product_id: productId,
            qty: qty
        })
    }).then(() => {
        alert('Pesanan berhasil!');
    });
}
</script>

</body>
</html>