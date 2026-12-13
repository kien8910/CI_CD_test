<?php

namespace Tests\Feature;

use App\Exceptions\DomainRuleException;
use App\Models\CourseSection;
use App\Models\Student;
use App\Services\RegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationRulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_exactly_thirty_credits_is_accepted(): void
    {
        $student = Student::where('student_code', 'SV001')->firstOrFail();
        $section = CourseSection::where('section_code', 'HP101')->firstOrFail();
        $section->course->update(['credits' => 15]);
        app(RegistrationService::class)->register($student, $section, 'test-reg-30');

        $credits = $student->registrations()->where('status', 'active')->with('section.course')->get()
            ->sum(fn ($registration) => $registration->section->course->credits);
        $this->assertSame(30, $credits);
    }

    public function test_thirty_one_credits_is_rejected(): void
    {
        $student = Student::where('student_code', 'SV002')->firstOrFail();
        $section = CourseSection::where('section_code', 'HP101')->firstOrFail();
        $section->course->update(['credits' => 15]);

        try {
            app(RegistrationService::class)->register($student, $section, 'test-reg-31');
            $this->fail('Expected REG_CREDIT_LIMIT.');
        } catch (DomainRuleException $exception) {
            $this->assertSame('REG_CREDIT_LIMIT', $exception->errorCode);
            $this->assertSame(31, $exception->details['total_credits']);
        }
    }

    public function test_full_section_is_rejected(): void
    {
        $student = Student::where('student_code', 'SV001')->firstOrFail();
        $section = CourseSection::where('section_code', 'HP102')->firstOrFail();

        $this->expectException(DomainRuleException::class);
        app(RegistrationService::class)->register($student, $section, 'test-full');
    }
}
