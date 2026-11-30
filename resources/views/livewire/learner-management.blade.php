<div>
    <h1 class="text-xl font-semibold">Learner management</h1>
    <p class="text-sm text-gray-600">PROPOSED. School-scoped learner records.</p>

    @if ($successMessage !== '')
        <div class="mt-2 text-green-700">{{ $successMessage }}</div>
    @endif
    @if ($errorMessage !== '')
        <div class="mt-2 text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search learners" class="border px-2 py-1" />
    </div>

    <form wire:submit="create" class="mt-4 space-y-2">
        <input type="text" wire:model="fullName" placeholder="Full name" class="border px-2 py-1" />
        <input type="date" wire:model="dateOfBirth" class="border px-2 py-1" />
        <input type="number" wire:model="classOfferingId" placeholder="Class offering id (optional)" class="border px-2 py-1" />
        <button type="submit" class="border px-3 py-1">Register learner</button>
    </form>

    <table class="mt-6 w-full border">
        <thead>
            <tr>
                <th class="border px-2">Reference</th>
                <th class="border px-2">Name</th>
                <th class="border px-2">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($learners as $learner)
                <tr>
                    <td class="border px-2">{{ $learner['learner_reference'] }}</td>
                    <td class="border px-2">{{ $learner['full_name'] }}</td>
                    <td class="border px-2">{{ $learner['status'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>