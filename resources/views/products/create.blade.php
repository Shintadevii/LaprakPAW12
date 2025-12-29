<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Produk
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">

        <form action="{{ route('products.store') }}" method="POST" class="space-y-3">
            @csrf

            <div>
                <label>Nama Produk</label>
                <input type="text" name="name" class="border w-full px-2 py-1" required>
            </div>

            <div>
                <label>Harga</label>
                <input type="number" name="price" class="border w-full px-2 py-1" required>
            </div>

            <div>
                <label>Stok</label>
                <input type="number" name="stock" class="border w-full px-2 py-1" required>
            </div>

            <div>
                <label>SKU</label>
                <input type="text" name="sku" class="border w-full px-2 py-1" required>
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>

    </div>
</x-app-layout>
