{{-- resources/views/products/product.blade.php --}}
<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Məhsul əlavə et</title>
    <!-- Tailwind CDN (və ya layihəndə Tailwind qurulubsa onu istifadə et) -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-lg p-6">
        <h1 class="text-2xl font-semibold mb-4">Yeni Məhsul Əlavə Et</h1>

        {{-- Flash mesajlar --}}
        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-800">
                {{ session('error') }}
            </div>
        @endif

        {{-- Global validation xətası --}}
        @if($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-yellow-50 border border-yellow-200 text-yellow-800">
                Zəhmət olmasa formu yoxlayın — {{ $errors->count() }} xəta var.
            </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Name --}}
            <div>
                <label for="name" class="block text-sm font-medium mb-1">Məhsul adı<span class="text-red-500">*</span></label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    class="w-full rounded-md border px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-200 @error('name') border-red-400 @enderror"
                    placeholder="Məsələn: Qırmızı futbolka"
                    required
                >
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Stock --}}
            <div>
                <label for="stock" class="block text-sm font-medium mb-1">Anbarda (stock)<span class="text-red-500">*</span></label>
                <input
                    id="stock"
                    name="stock"
                    type="number"
                    min="0"
                    value="{{ old('stock', 0) }}"
                    class="w-full rounded-md border px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-200 @error('stock') border-red-400 @enderror"
                    required
                >
                @error('stock')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Price --}}
            <div>
                <label for="price" class="block text-sm font-medium mb-1">Qiymət (AZN)<span class="text-red-500">*</span></label>
                <input
                    id="price"
                    name="price"
                    type="text"
                    inputmode="decimal"
                    value="{{ old('price') }}"
                    class="w-full rounded-md border px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-200 @error('price') border-red-400 @enderror"
                    placeholder="Məsələn: 49.90"
                    required
                >
                @error('price')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-sm font-medium mb-1">Qısa təsvir</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="w-full rounded-md border px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-200 @error('description') border-red-400 @enderror"
                    placeholder="Məhsul haqqında məlumat (isteğe bağlı)..."
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-md bg-indigo-600 text-white font-medium hover:bg-indigo-700">
                    Məhsulu əlavə et
                </button>
                <a href="{{ url()->previous() }}" class="text-sm text-gray-600 hover:underline">Geri</a>
            </div>
        </form>
    </div>
</body>
</html>
