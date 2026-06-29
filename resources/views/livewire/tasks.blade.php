<?php

use App\Models\Task;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Volt\Component;

new class extends Component
{
    public string $title = '';

    /**
     * Create a new task from the title input.
     */
    public function addTask(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        Task::create($validated);

        $this->reset('title');
    }

    /**
     * Flip a task's completed state.
     */
    public function toggle($id): void
    {
        $task = Task::findOrFail($id);

        $task->update(['completed' => ! $task->completed]);
    }

    /**
     * All tasks, newest first.
     */
    #[Computed]
    public function tasks(): Collection
    {
        return Task::latest()->get();
    }
}; ?>

<div class="mx-auto max-w-lg p-6">
    <h1 class="mb-4 text-2xl font-bold">Tasks</h1>

    <form wire:submit="addTask" class="mb-6 flex gap-2">
        <input
            type="text"
            wire:model="title"
            placeholder="What needs to be done?"
            class="flex-1 rounded border border-gray-300 px-3 py-2"
        />
        <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">
            Add
        </button>
    </form>

    @error('title')
        <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
    @enderror

    <ul class="space-y-2">
        @forelse ($this->tasks as $task)
            <li wire:key="task-{{ $task->id }}" class="flex items-center gap-2">
                <input
                    type="checkbox"
                    wire:click="toggle({{ $task->id }})"
                    @checked($task->completed)
                />
                <span @class(['line-through text-gray-400' => $task->completed])>
                    {{ $task->title }}
                </span>
            </li>
        @empty
            <li class="text-gray-500">No tasks yet.</li>
        @endforelse
    </ul>
</div>
