<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Management Produk
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="bg-green-200 text-green-800 px-4 py-2 rounded mb-3">
                    {{ session('success') }}
                </div>
            @endif

            <a href="{{ route('products.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
                + Tambah Produk
            </a>

            <table class="w-full border mt-4">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border px-2 py-1">#</th>
                        <th class="border px-2 py-1">Nama</th>
                        <th class="border px-2 py-1">Harga</th>
                        <th class="border px-2 py-1">Stok</th>
                        <th class="border px-2 py-1">SKU</th>
                        <th class="border px-2 py-1">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $p)
                        <tr>
                            <td class="border px-2 py-1">{{ $loop->iteration }}</td>
                            <td class="border px-2 py-1">{{ $p->name }}</td>
                            <td class="border px-2 py-1">{{ $p->price }}</td>
                            <td class="border px-2 py-1">{{ $p->stock }}</td>
                            <td class="border px-2 py-1">{{ $p->sku }}</td>
                            <td class="border px-2 py-1 flex gap-2">
                                <a href="{{ route('products.edit', $p->id) }}" class="text-blue-600">Edit</a>

                                <form action="{{ route('products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>
