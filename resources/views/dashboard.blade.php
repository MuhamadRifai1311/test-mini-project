<x-app-layout>
    <div class="w-full min-h-screen flex flex-col justify-center items-center p-6 bg-gray-50">
        <div class="w-full max-w-4xl">
            <div class="w-full flex justify-between">
                <h1 class="text-2xl font-semibold mb-4">Daftar Product</h1>
                <a href="{{ route('product.create') }}"
                    class="bg-blue-500 text-white px-4 mb-2 rounded flex items-center hover:bg-blue-800">Create
                    Product</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-300 bg-white">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-4 py-2 text-left">Category Id</th>
                            <th class="border px-4 py-2 text-left">Name</th>
                            <th class="border px-4 py-2 text-left">Code</th>
                            <th class="border px-4 py-2 text-left">Active</th>
                            <th class="border px-4 py-2 text-left">Image</th>
                            <th class="border px-4 py-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $i)
                            <tr class="even:bg-gray-50">
                                <td class="border px-4 py-2">{{ $i->category_id ?? '-' }}</td>
                                <td class="border px-4 py-2">{{ $i->name ?? '-' }}</td>
                                <td class="border px-4 py-2">{{ $i->code ?? '-' }}</td>
                                <td class="border px-4 py-2">
                                    {{ isset($i->is_active) ? ($i->is_active ? 'Yes' : 'No') : '-' }}</td>
                                <td class="border px-4 py-2">{{ $i->img_url ?? '-' }}</td>
                                <td class="border px-4 py-2">
                                    <form action="{{ route('product.destroy', $i->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-500 text-white px-4 mb-2 rounded flex items-center hover:bg-red-800">Delete</button>
                                    </form>
                                </td>
                            @empty
                                <td colspan="5" class="border px-4 py-2 text-center">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
