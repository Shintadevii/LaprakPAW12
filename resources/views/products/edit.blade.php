<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Produk
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">

        <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-3">
            @csrf
            @method('PUT')

            <div>
                <label>Nama Produk</label>
                <input type="text" name="name" class="border w-full px-2 py-1"
                       value="{{ $product->name }}" required>
            </div>

            <div>
                <label>Harga</label>
                <input type="number" name="price" class="border w-full px-2 py-1"
                       value="{{ $product->price }}" required>
            </div>

            <div>
                <label>Stok</label>
                <input type="number" name="stock" class="border w-full px-2 py-1"
                       value="{{ $product->stock }}" required>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                Update
            </button>
        </form>

        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="mt-3"
            onsubmit="return confirm('Yakin hapus?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">
                Hapus
            </button>
        </form>

    </div>
</x-app-layout>
