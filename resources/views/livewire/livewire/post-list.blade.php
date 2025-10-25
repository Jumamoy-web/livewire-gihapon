<div>
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Posts</h1>
        <a href="{{ route('posts.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">Add New</a>
    </div>

    @if (session('message'))
        <div class="bg-green-200 text-green-800 p-2 mb-4 rounded">
            {{ session('message') }}
        </div>
    @endif

    <table class="w-full bg-white shadow rounded border border-gray-300">
        <thead>
            <tr class="bg-gray-200 text-left border-b border-gray-400">
                <th class="p-2 border-r border-gray-300">ID</th>
                <th class="p-2 border-r border-gray-300">Title</th>
                <th class="p-2 border-r border-gray-300">Content</th>
                <th class="p-2 border-r border-gray-300">Author</th>
                <th class="p-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
                <tr class="border-b border-gray-300 hover:bg-gray-50">
                    <td class="p-2 border-r border-gray-300">{{ $post->id }}</td>
                    <td class="p-2 border-r border-gray-300">{{ $post->title }}</td>
                    <td class="p-2 border-r border-gray-300">{{ $post->content }}</td>
                    <td class="p-2 border-r border-gray-300">{{ $post->author }}</td>
                    <td class="p-2">

                        <button wire:click="delete({{ $post->id }})"
                            class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600 transition">
                            Delete
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-2 text-center">No posts found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
