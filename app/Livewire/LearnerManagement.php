<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Frontend\Contracts\FrontendDataProvider;
use App\Frontend\Contracts\LearnerManagementGateway;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Learner management')]
final class LearnerManagement extends Component
{
    public string $fullName = '';

    public string $dateOfBirth = '';

    public string $classOfferingId = '';

    public string $search = '';

    public string $successMessage = '';

    public string $errorMessage = '';

    /** @var list<array<string, mixed>> */
    public array $learners = [];

    public function mount(LearnerManagementGateway $gateway): void
    {
        $this->learners = $gateway->list($this->search);
    }

    public function render(LearnerManagementGateway $gateway, FrontendDataProvider $data): View
    {
        $this->learners = $gateway->list($this->search);

        return view('livewire.learner-management', [
            'user' => $data->user(),
            'school' => $data->school(),
            'learners' => $this->learners,
        ]);
    }

    public function create(LearnerManagementGateway $gateway): void
    {
        $this->errorMessage = '';
        $this->successMessage = '';

        $data = ['full_name' => trim($this->fullName)];
        if (trim($this->dateOfBirth) !== '') {
            $data['date_of_birth'] = trim($this->dateOfBirth);
        }
        if (trim($this->classOfferingId) !== '') {
            $data['class_offering_id'] = (int) $this->classOfferingId;
        }

        try {
            $gateway->create($data);
            $this->successMessage = 'Learner registered.';
            $this->fullName = '';
            $this->dateOfBirth = '';
            $this->classOfferingId = '';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage() ?: 'Unable to register learner.';
        }
    }
}
