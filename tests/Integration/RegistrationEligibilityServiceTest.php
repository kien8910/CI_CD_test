<?php

namespace Tests\Integration;

use App\Services\CreditLoadPolicy;
use App\Services\PrerequisiteChecker;
use App\Services\RegistrationEligibilityService;
use App\Services\ScheduleConflictChecker;
use PHPUnit\Framework\TestCase;
use Tests\Support\Stubs\CourseResultProviderStub;

class RegistrationEligibilityServiceTest extends TestCase
{
    public function test_related_modules_accept_an_eligible_registration(): void
    {
        $service = $this->serviceWithPassedCourses([100]);

        $result = $service->evaluate(
            studentId: 1,
            currentCredits: 12,
            requestedCredits: 3,
            registeredSlots: [['weekday' => 2, 'start_time' => '08:00', 'end_time' => '10:00']],
            candidateSlot: ['weekday' => 2, 'start_time' => '13:00', 'end_time' => '15:00'],
            requiredCourseIds: [100],
        );

        $this->assertTrue($result['allowed']);
        $this->assertSame(15, $result['details']['total_credits']);
    }

    public function test_credit_limit_rejection_is_returned_by_the_integrated_service(): void
    {
        $result = $this->serviceWithPassedCourses([])->evaluate(
            studentId: 1,
            currentCredits: 20,
            requestedCredits: 15,
            registeredSlots: [],
            candidateSlot: ['weekday' => 2, 'start_time' => '08:00', 'end_time' => '10:00'],
            requiredCourseIds: [],
        );

        $this->assertFalse($result['allowed']);
        $this->assertSame('REG_CREDIT_LIMIT', $result['code']);
    }

    public function test_schedule_conflict_rejection_is_returned_by_the_integrated_service(): void
    {
        $result = $this->serviceWithPassedCourses([])->evaluate(
            studentId: 1,
            currentCredits: 10,
            requestedCredits: 3,
            registeredSlots: [['weekday' => 2, 'start_time' => '08:00', 'end_time' => '10:00']],
            candidateSlot: ['weekday' => 2, 'start_time' => '09:00', 'end_time' => '11:00'],
            requiredCourseIds: [],
        );

        $this->assertFalse($result['allowed']);
        $this->assertSame('REG_SCHEDULE_CONFLICT', $result['code']);
    }

    public function test_stub_can_simulate_a_missing_prerequisite(): void
    {
        $result = $this->serviceWithPassedCourses([100])->evaluate(
            studentId: 1,
            currentCredits: 10,
            requestedCredits: 3,
            registeredSlots: [],
            candidateSlot: ['weekday' => 2, 'start_time' => '08:00', 'end_time' => '10:00'],
            requiredCourseIds: [100, 200],
        );

        $this->assertFalse($result['allowed']);
        $this->assertSame('REG_PREREQUISITE', $result['code']);
        $this->assertSame([200], $result['details']['missing_course_ids']);
    }

    private function serviceWithPassedCourses(array $courseIds): RegistrationEligibilityService
    {
        return new RegistrationEligibilityService(
            new CreditLoadPolicy,
            new ScheduleConflictChecker,
            new PrerequisiteChecker,
            new CourseResultProviderStub($courseIds),
        );
    }
}
