<?php

namespace App\Services;

/**
 * Candidate ki saved aur applied jobs (ids), ProfileStore ki tarah session me.
 * DATABASE use karna ho to sirf get() aur put() badlein.
 */
class CandidateJobStore
{
    private const SAVED = 'saved_jobs';
    private const APPLIED = 'applied_jobs';

    /** @return int[] latest pehle */
    public function savedIds(): array
    {
        return $this->get(self::SAVED);
    }

    /** @return int[] latest pehle */
    public function appliedIds(): array
    {
        return $this->get(self::APPLIED);
    }

    /** Save / unsave. Returns true jab job ab saved hai. */
    public function toggleSaved(int $id): bool
    {
        $ids = $this->savedIds();
        $saved = !in_array($id, $ids, true);
        $this->put(self::SAVED, $saved ? [$id, ...$ids] : array_values(array_diff($ids, [$id])));

        return $saved;
    }

    public function apply(int $id): void
    {
        $ids = $this->appliedIds();
        if (!in_array($id, $ids, true)) {
            $this->put(self::APPLIED, [$id, ...$ids]);
        }
    }

    private function get(string $key): array
    {
        return session()->get($key, []);
    }

    private function put(string $key, array $ids): void
    {
        session()->put($key, $ids);
    }
}
