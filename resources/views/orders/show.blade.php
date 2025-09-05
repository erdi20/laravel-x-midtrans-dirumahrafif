<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Order #{{ $order->invoice_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans antialiased">
    <div class="container mx-auto p-4">
        <div class="rounded-lg bg-white p-6 shadow-md">
            <h1 class="mb-6 text-center text-2xl font-bold">Detail Order #{{ $order->invoice_number }}</h1>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <!-- Left Column: Order Details -->
                <div>
                    <h2 class="mb-4 text-xl font-semibold">Informasi Order</h2>
                    <p class="mb-2"><span class="font-medium">Nomor Invoice:</span> {{ $order->invoice_number }}</p>
                    <p class="mb-2"><span class="font-medium">Nama Pelanggan:</span> {{ $order->user->name }}</p>
                    <p class="mb-2"><span class="font-medium">Email Pelanggan:</span> {{ $order->user->email }}</p>
                    <p class="mb-2"><span class="font-medium">Status:</span> <span class="{{ $order->status == 'pending' ? 'bg-yellow-200 text-yellow-800' : ($order->status == 'paid' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800') }} rounded-full px-2 py-1 text-sm font-semibold">{{ ucfirst($order->status) }}</span></p>
                    <p class="mb-2"><span class="font-medium">Total Pembayaran:</span> Rp{{ number_format($order->gross_amount, 0, ',', '.') }}</p>
                    <p class="mb-4"><span class="font-medium">Tanggal Order:</span> {{ $order->created_at->format('d M Y H:i') }}</p>

                    <h3 class="mb-3 text-lg font-semibold">Item Order</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full rounded-lg border border-gray-200 bg-white">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Produk</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Harga</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Jumlah</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->orderDetails as $detail)
                                    <tr class="border-b border-gray-200 last:border-b-0">
                                        <td class="px-4 py-3 text-sm text-gray-800">{{ $detail->product->name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-800">Rp{{ number_format($detail->price, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-800">{{ $detail->quantity }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-800">Rp{{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Column: Payment Button -->
                @if ($order->status != 'paid' && isset($snap_token))
                    <div class="flex flex-col items-center justify-center rounded-lg bg-gray-50 p-6 shadow-inner">
                        <p class="mb-4 text-lg font-medium text-gray-700">Siap untuk melakukan pembayaran?</p>
                        <button id="pay-button" class="transform rounded-lg bg-blue-600 px-6 py-3 text-xl font-bold text-white transition duration-300 ease-in-out hover:scale-105 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                            Bayar Sekarang
                        </button>
                        <p class="mt-4 text-sm text-gray-500">Total yang harus dibayar: <span class="font-semibold text-gray-800">Rp{{ number_format($order->gross_amount, 0, ',', '.') }}</span></p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}") }}"></script>
    <script type="text/javascript">
        document.getElementById('pay-button').onclick = function() {
            snap.pay('{{ $snap_token }}', {
                onSuccess: function(result) {
                    window.location.href = '{{ url('payment/success') }}'
                },
                onPending: function(result) {},
                onError: function(result) {}
            });
        };
    </script>
</body>

</html>
