<div>
    <h1 class="text-2xl font-bold mb-4">Add New Post</h1>

    <form wire:submit.prevent="submit" class="bg-white p-6 shadow rounded space-y-4">
        <div>
            <label class="block font-medium">Title</label>
            <input type="text" wire:model="title" class="w-full border p-2 rounded">
            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-medium">Content</label>
            <textarea wire:model="content" class="w-full border p-2 rounded"></textarea>
            @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Submit</button>
            <button type="button" wire:click="cancel" class="bg-gray-500 text-white px-4 py-2 rounded">Cancel</button>
        </div>
    </form>
</div>
