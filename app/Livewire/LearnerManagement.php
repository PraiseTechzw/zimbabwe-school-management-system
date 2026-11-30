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

    public ?int $editingId = null;

    public string $editFullName = '';

    public string $editDateOfBirth = '';

    public string $editClassOfferingId = '';

    public string $successMessage = '';

    public string $errorMessage = '';

    /** @var list<array<string, mixed>> */
    public array $learners = [];

    public function mount(LearnerManagementGateway $gateway): void
    {
        $this->learners = $gateway->list();
    }

    public function render(LearnerManagementGateway $gateway, FrontendDataProvider $data): View
    {
        $this->learners = $gateway->list();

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

    public function startEdit(int $id, LearnerManagementGateway $gateway): void
    {
        $learner = $gateway->show($id);
        $this->editingId = $id;
        $this->editFullName = (string) ($learner['full_name'] ?? '');
        $this->editDateOfBirth = (string) ($learner['date_of_birth'] ?? '');
        $this->editClassOfferingId = $learner['class_offering_id'] !== null ? (string) $learner['class_offering_id'] : '';
        $this->errorMessage = '';
        $this->successMessage = '';
    }

    public function cancelEdit(): void
    {
        $this->editingId = null;
        $this->editFullName = '';
        $this->editDateOfBirth = '';
        $this->editClassOfferingId = '';
    }

    public function saveEdit(LearnerManagementGateway $gateway): void
    {
        if ($this->editingId === null) {
            return;
        }

        $this->errorMessage = '';
        $this->successMessage = '';

        $data = ['full_name' => trim($this->editFullName)];
        if (trim($this->editDateOfBirth) !== '') {
            $data['date_of_birth'] = trim($this->editDateOfBirth);
        } else {
            $data['date_of_birth'] = null;
        }
        if (trim($this->editClassOfferingId) !== '') {
            $data['class_offering_id'] = (int) $this->editClassOfferingId;
        } else {
            $data['class_offering_id'] = null;
        }

        try {
            $gateway->update($this->editingId, $data);
            $this->successMessage = 'Learner updated.';
            $this->cancelEdit();
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage() ?: 'Unable to update learner.';
        }
    }
}
