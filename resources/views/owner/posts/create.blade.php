<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Post</h2>
            <a href="{{ route('owner.posts.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
                Kelola Posts
            </a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto p-6">
        <form method="POST" action="{{ route('owner.posts.store') }}">
            @csrf
            @include('owner.posts._form', ['categories' => $categories])
        </form>
    </div>
</x-app-layout>
