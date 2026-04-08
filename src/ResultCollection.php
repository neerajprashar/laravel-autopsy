<?php

namespace webopstechnologies\LaravelAutopsy;

use Illuminate\Support\Collection;

class ResultCollection
{
    /** @var Collection<int, Result> */
    private Collection $results;

    public function __construct()
    {
        $this->results = collect();
    }

    public function add(Result $result): void
    {
        $this->results->push($result);
    }

    /** @param array<int, Result> $results */
    public function addMany(array $results): void
    {
        foreach ($results as $result) {
            $this->add($result);
        }
    }

    public function criticals(): Collection
    {
        return $this->results->where('severity', Result::CRITICAL);
    }

    public function warnings(): Collection
    {
        return $this->results->where('severity', Result::WARNING);
    }

    public function infos(): Collection
    {
        return $this->results->where('severity', Result::INFO);
    }

    public function passes(): Collection
    {
        return $this->results->where('severity', Result::PASS);
    }

    public function all(): Collection
    {
        return $this->results;
    }

    public function failures(): Collection
    {
        return $this->results->whereNotIn('severity', [Result::PASS]);
    }

    public function byCategory(): Collection
    {
        return $this->results->groupBy('category');
    }

    public function totalEstimatedMinutes(): int
    {
        return (int) $this->failures()->sum('estimatedFixMinutes');
    }
}
