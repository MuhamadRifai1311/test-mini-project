<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white  shadow-sm sm:rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900  mb-4">Add Product</h2>

                @if ($errors->any())
                    <div class="mb-4">
                        <ul class="text-sm text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('product.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                        <input id="name" name="name" type="text" required value="{{ old('name') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                        <select id="category_id" name="category_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">-- pilih kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700">Code</label>
                        <input id="code" name="code" type="text" required value="{{ $code }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" readonly/>
                    </div>

                    <div class="flex items-center space-x-3">
                        <input type="hidden" name="is_active" value="0">
                        <input id="is_active" name="is_active" type="checkbox" value="1"
                            {{ old('is_active') ? 'checked' : '' }}
                            class="h-4 w-4 text-indigo-600 border-gray-300 rounded" />
                        <label for="is_active" class="text-sm text-gray-700">Active</label>
                    </div>

                    <div>
                        <label for="user_created_id" class="block text-sm font-medium text-gray-700">Created by
                            (User)</label>
                        <select id="user_created_id" name="user_created_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">-- pilih user --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('user_created_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name ?? $user->email }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="img_url" class="block text-sm font-medium text-gray-700">Image (optional)</label>
                        <input id="img_url" name="img_url" type="file" accept="image/*"
                            class="mt-1 block w-full text-sm text-gray-600" />
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white hover:bg-indigo-700">
                            Save
                        </button>
                        <a href="{{ route('product.index') }}"
                            class="ml-3 text-sm text-gray-600 hover:underline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
