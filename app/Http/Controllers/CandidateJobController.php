<?php

namespace App\Http\Controllers;

use App\Services\CandidateJobStore;
use App\Services\JobCatalog;
use App\Services\ProfileStore;

class CandidateJobController extends Controller
{
    public function __construct(
        private JobCatalog $catalog,
        private CandidateJobStore $store,
        private ProfileStore $profile,
    ) {
    }

    public function index()
    {
        return view('pages.jobs.index', $this->shared() + ['jobs' => $this->catalog->all()]);
    }

    public function saved()
    {
        $noun = $this->noun();

        return view('pages.jobs.my-jobs', $this->shared() + [
            'list'       => 'saved',
            'jobs'       => $this->pick($this->store->savedIds()),
            'title'      => "Saved {$noun}",
            'subtitle'   => 'Jobs you bookmarked',
            'countLabel' => 'saved',
            'emptyIcon'  => 'bi-bookmark',
            'emptyTitle' => 'No saved jobs yet',
            'emptyText'  => 'Tap the bookmark icon on any job to keep it here.',
        ]);
    }

    public function applied()
    {
        $noun = $this->noun();

        return view('pages.jobs.my-jobs', $this->shared() + [
            'list'       => 'applied',
            'jobs'       => $this->pick($this->store->appliedIds()),
            'title'      => "Applied {$noun}",
            'subtitle'   => 'Jobs you have applied to',
            'countLabel' => 'applied',
            'emptyIcon'  => 'bi-clipboard-check',
            'emptyTitle' => 'No applications yet',
            'emptyText'  => 'Jobs you apply to will appear here.',
        ]);
    }

    public function toggleSave(int $job)
    {
        abort_unless($this->catalog->find($job), 404);

        return response()->json(['saved' => $this->store->toggleSaved($job)]);
    }

    public function apply(int $job)
    {
        abort_unless($this->catalog->find($job), 404);
        $this->store->apply($job);

        return response()->json(['applied' => true]);
    }

    /** ids ke order me jobs (hat chuki job skip ho jati hai) */
    private function pick(array $ids): array
    {
        return array_values(array_filter(array_map(fn ($id) => $this->catalog->find($id), $ids)));
    }

    /** card state + sidebar labels ke liye */
    private function shared(): array
    {
        return [
            'savedIds'   => $this->store->savedIds(),
            'appliedIds' => $this->store->appliedIds(),
            'profile'    => $this->profile->flat(),
        ];
    }

    private function noun(): string
    {
        return ($this->profile->flat()['work_status'] ?? '') === 'intern' ? 'Internships' : 'Jobs';
    }
}
