<?php

declare(strict_types=1);

namespace App\Frontend;

use App\Domains\LearnerManagement\Actions\RegisterLearner;
use App\Domains\LearnerManagement\Actions\UpdateLearner;
use App\Domains\LearnerManagement\Models\Learner;
use App\Domains\School\Context\SchoolContext;
use App\Frontend\Contracts\LearnerManagementGateway;

final class DomainLearnerManagementGateway implements LearnerManagementGateway
{
    public function __construct(
        private readonly SchoolContext $context,
        private readonly RegisterLearner $registerAction,
        private readonly UpdateLearner $updateAction,
    ) {}

    public function list(?string $search = null): array
    {
        $school = $this->context->assertCurrent();

        $query = Learner::query()->forSchool($school);

        $search = $search !== null ? trim($search) : null;
        if ($search !== null && $search !== '') {
            $query->where(function ($nested) use ($search): void {
                $nested->where('full_name', 'like', '%'.$search.'%')
                    ->orWhere('learner_reference', 'like', '%'.$search.'%');
            });
        }

        return $query
            ->orderByDesc('id')
            ->get()
            ->map(fn (Learner $learner): array => $this->payload($learner))
            ->all();
    }

    public function create(array $data): array
    {
        $school = $this->context->assertCurrent();
        $learner = $this->registerAction->execute($school, $data);

        return $this->payload($learner);
    }

    public function show(int $id): array
    {
        $school = $this->context->assertCurrent();
        $learner = Learner::query()->forSchool($school)->findOrFail($id);

        return $this->payload($learner);
    }

    public function update(int $id, array $data): array
    {
        $school = $this->context->assertCurrent();
        $record = Learner::query()->forSchool($school)->findOrFail($id);
        $updated = $this->updateAction->execute($school, $record, $data);

        return $this->payload($updated);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(Learner $learner): array
    {
        return [
            'id' => $learner->id,
            'learner_reference' => $learner->learner_reference,
            'full_name' => $learner->full_name,
            'date_of_birth' => $learner->date_of_birth,
            'status' => $learner->status,
            'class_offering_id' => $learner->class_offering_id,
        ];
    }
}
