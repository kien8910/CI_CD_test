<?php

namespace Tests\Support\Stubs;

use App\Contracts\CourseResultProvider;

class CourseResultProviderStub implements CourseResultProvider
{
    /** @param array<int, int> $passedCourseIds */
    public function __construct(private readonly array $passedCourseIds = []) {}

    public function passedCourseIds(int $studentId): array
    {
        return $this->passedCourseIds;
    }
}
