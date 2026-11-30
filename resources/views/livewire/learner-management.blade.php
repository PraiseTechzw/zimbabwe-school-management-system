<div>
    <h1 class="text-xl font-semibold">Learner management</h1>
    <p class="text-sm text-gray-600">PROPOSED. School-scoped learner records.</p>

    @if ($successMessage !== '')
        <div class="mt-2 text-green-700" role="status">{{ $successMessage }}</div>
    @endif
    @if ($errorMessage !== '')
        <div class="mt-2 text-red-700" role="alert">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search learners" class="border px-2 py-1" aria-label="Search learners" />
    </div>

    <form wire:submit="create" class="mt-4 space-y-2">
        <input type="text" wire:model="fullName" placeholder="Full name" class="border px-2 py-1" />
        <input type="date" wire:model="dateOfBirth" class="border px-2 py-1" />
        <input type="number" wire:model="classOfferingId" placeholder="Class offering id (optional)" class="border px-2 py-1" />
        <button type="submit" class="border px-3 py-1">Register learner</button>
    </form>

    @if ($editingId !== null)
        <form wire:submit="saveEdit" class="mt-4 space-y-2 border p-2">
            <h2 class="font-semibold">Edit learner #{{ $editingId }}</h2>
            <input type="text" wire:model="editFullName" placeholder="Full name" class="border px-2 py-1" />
            <input type="date" wire:model="editDateOfBirth" class="border px-2 py-1" />
            <input type="number" wire:model="editClassOfferingId" placeholder="Class offering id (optional)" class="border px-2 py-1" />
            <button type="submit" class="border px-3 py-1">Save</button>
            <button type="button" wire:click="cancelEdit" class="border px-3 py-1">Cancel</button>
        </form>
    @endif

    @if (empty($learners))
        <p class="mt-6 text-gray-500">No learners found.</p>
    @else
        <table class="mt-6 w-full border">
            <thead>
                <tr>
                    <th class="border px-2">Reference</th>
                    <th class="border px-2">Name</th>
                    <th class="border px-2">Status</th>
                    <th class="border px-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($learners as $learner)
                    <tr>
                        <td class="border px-2">{{ $learner['learner_reference'] }}</td>
                        <td class="border px-2">{{ $learner['full_name'] }}</td>
                        <td class="border px-2">{{ $learner['status'] }}</td>
                        <td class="border px-2">
                            <button type="button" wire:click="startEdit({{ $learner['id'] }})" class="border px-2 py-1">Edit</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 flex items-center gap-2">
            <button type="button" wire:click="previousPage" @disabled($page <= 1) class="border px-3 py-1 disabled:opacity-50">Previous</button>
            <span>Page {{ $page }} of {{ $lastPage }} ({{ $total }} total)</span>
            <button type="button" wire:click="nextPage" @disabled($page >= $lastPage) class="border px-3 py-1 disabled:opacity-50">Next</button>
        </div>
    @endif
</div>