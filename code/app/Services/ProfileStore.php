<?php

namespace App\Services;

/**
 * Keeps the profile draft per section.
 *
 * DEFAULT: stored in the session so the flow works out of the box.
 * TO USE A DATABASE: change only get() and put() below, for example read/write a
 * JSON column on your profile table. Nothing else in the project needs to change.
 */
class ProfileStore
{
    /** Profile strength weights (total 100). */
    public const WEIGHTS = [
        'basic'        => 40,
        'work'         => 15,
        'skills'       => 15,
        'education'    => 10,
        'personal'     => 10,
        'workextra'    => 5,
        'certificates' => 5,
    ];

    private const KEY = 'profile_draft';

    /** @return array<string, array> */
    private function get(): array
    {
        return session()->get(self::KEY, []);
    }

    private function put(array $all): void
    {
        session()->put(self::KEY, $all);
    }

    public function save(string $section, array $data): void
    {
        $all = $this->get();
        $all[$section] = $data;
        $this->put($all);
    }

    /** All saved values in one flat array (used to prefill the forms). */
    public function flat(): array
    {
        return array_merge([], ...array_values($this->get()));
    }

    /** @return string[] keys of sections that have data */
    public function completed(): array
    {
        $all = $this->get();
        $done = [];
        foreach (array_keys(self::WEIGHTS) as $section) {
            if (isset($all[$section]) && $this->hasValue($all[$section])) {
                $done[] = $section;
            }
        }

        return $done;
    }

    public function strength(): int
    {
        $total = 0;
        foreach ($this->completed() as $section) {
            $total += self::WEIGHTS[$section];
        }

        return min(100, $total);
    }

    private function hasValue($v): bool
    {
        if (is_array($v)) {
            foreach ($v as $x) {
                if ($this->hasValue($x)) {
                    return true;
                }
            }

            return false;
        }

        return $v !== null && $v !== '';
    }
}
