<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Post</h2>
                <p class="text-sm text-gray-500 mt-1">Tulis artikel baru, tambah cover, lalu publish.</p>
            </div>

            <a href="{{ route('owner.posts.index') }}"
               class="inline-flex items-center justify-center rounded-full border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                ← Kelola Posts
            </a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
        <form method="POST" action="{{ route('owner.posts.store') }}" enctype="multipart/form-data">
            @csrf

            @include('owner.posts._form', ['categories' => $categories])
        </form>
    </div>
</x-app-layout>
