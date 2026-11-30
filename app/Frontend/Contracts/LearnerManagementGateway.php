<?php

declare(strict_types=1);

namespace App\Frontend\Contracts;

/**
 * Frontend write boundary for learner management.
 *
 * Mirrors the verified /api/learners endpoints (PROPOSED contract). All
 * tenancy is resolved server-side; no client school_id is accepted.
 */
interface LearnerManagementGateway
{
    /**
     * @return array{items: list<array<string, mixed>>, page: int, last_page: int, total: int, per_page: int}
     */
    public function list(?string $search = null, int $page = 1, int $perPage = 25): array;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function create(array $data): array;

    /**
     * @return array<string, mixed>
     */
    public function show(int $id): array;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function update(int $id, array $data): array;
}
