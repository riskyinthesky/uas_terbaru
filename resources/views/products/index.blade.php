<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Maroon Store - Koleksi Eksklusif</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maroon: {
                            50: '#fff1f2',
                            100: '#ffe4e6',
                            200: '#fecdd3',
                            700: '#991b1b',
                            800: '#800000',
                            900: '#660000',
                            950: '#450a0a',
                        }
                    },
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-50 min-h-screen font-sans antialiased text-gray-900">

<main id="koleksi" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">

@if($products->isEmpty())
    <p class="text-center text-gray-400">Produk belum tersedia</p>
@else
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">

@foreach ($products as $product)
<div class="group bg-white rounded-[2.5rem] overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-700 border border-gray-100 flex flex-col h-full">

    {{-- IMAGE PRODUCT --}}
    <div class="relative h-80 overflow-hidden bg-gray-100">

        <img
            src="{{ $product->image
                    ? asset('images/' . $product->image)
                    : asset('images/no-image.png') }}"
            alt="{{ $product->name }}"
            loading="lazy"
            class="w-full h-full object-cover
                   group-hover:scale-110 transition-transform duration-700"
        >

        {{-- BADGE --}}
        <div class="absolute top-6 left-6 flex flex-col gap-2">
            <span class="bg-maroon-800 text-white text-[9px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-lg">
                New Arrival
            </span>

            @if($product->stock < 5)
            <span class="bg-orange-500 text-white text-[9px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-lg">
                Limited
            </span>
            @endif
        </div>

        {{-- OVERLAY --}}
        <div class="absolute inset-0 bg-maroon-950/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
    </div>

    {{-- CONTENT --}}
    <div class="p-8 flex flex-col flex-grow">
        <div class="mb-4">
            <h2 class="text-xl font-black group-hover:text-maroon-800 transition-colors">
                {{ $product->name }}
            </h2>
            <p class="text-gray-400 text-xs line-clamp-2 mt-3">
                {{ $product->description }}
            </p>
        </div>

        <div class="flex justify-between text-xs mb-4">
            <span class="font-bold text-maroon-800">Stok</span>
            <span class="font-bold text-green-600">{{ $product->stock }} item</span>
        </div>

        <div class="mt-auto">
            <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-1">Harga</p>
            <p class="text-3xl font-black text-maroon-950">
                Rp {{ number_format($product->price,0,',','.') }}
            </p>

            <button class="mt-6 w-full bg-maroon-800 hover:bg-maroon-950 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition">
                Beli Sekarang
            </button>
        </div>
    </div>

</div>
@endforeach

</div>
@endif

</main>

</body>
</html>
