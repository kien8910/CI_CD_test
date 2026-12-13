<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Student;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_invalid_phone_does_not_partially_update_profile(): void
    {
        $user = User::where('username', 'sv001')->firstOrFail();
        $before = $user->student->only(['email', 'phone', 'address']);
        $this->actingAs($user)->patch('/profile', [
            'email' => 'changed@stl.test', 'phone' => '091234567', 'address' => 'Địa chỉ mới',
        ])->assertSessionHasErrors('phone');
        $this->assertSame($before, $user->student->fresh()->only(['email', 'phone', 'address']));
    }

    public function test_readonly_student_code_is_ignored_by_api(): void
    {
        $user = User::where('username', 'sv001')->firstOrFail();
        $this->withBasicAuth('sv001', 'Lab@12345')->patchJson('/api/me', [
            'phone' => '0991234567', 'student_code' => 'HACKED',
        ])->assertOk()->assertJsonPath('data.student_code', 'SV001');
    }

    public function test_profile_get_parameter_cannot_expose_another_student(): void
    {
        $user = User::where('username', 'sv001')->firstOrFail();

        $this->actingAs($user)
            ->get('/profile?student_code=SV002')
            ->assertOk()
            ->assertSee('SV001')
            ->assertDontSee('Trần Thu Bình')
            ->assertDontSee('sv002@stl.test');
    }

    public function test_reference_profile_link_does_not_expose_student_identifier(): void
    {
        $user = User::where('username', 'sv001')->firstOrFail();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('href="'.route('profile.edit').'"', false)
            ->assertDontSee('student_code=SV001', false);
    }

    public function test_duplicate_email_is_rejected_case_insensitively(): void
    {
        $user = User::where('username', 'sv001')->firstOrFail();
        $before = $user->student->email;

        $this->actingAs($user)->patch('/profile', [
            'email' => 'SV002@STL.TEST',
            'phone' => $user->student->phone,
            'address' => $user->student->address,
        ])->assertSessionHasErrors('email');

        $this->assertSame($before, $user->student->fresh()->email);
    }

    public function test_current_password_cannot_be_reused_as_new_password(): void
    {
        $user = User::where('username', 'sv001')->firstOrFail();
        $before = $user->password;

        $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'Lab@12345',
            'password' => 'Lab@12345',
            'password_confirmation' => 'Lab@12345',
        ])->assertSessionHasErrors('password');

        $this->assertSame($before, $user->fresh()->password);
        $this->assertTrue(Hash::check('Lab@12345', $user->fresh()->password));
    }

    public function test_payment_request_is_idempotent(): void
    {
        $student = Student::where('student_code', 'SV001')->firstOrFail();
        $invoice = Invoice::where('student_id', $student->id)->firstOrFail();
        $service = app(PaymentService::class);
        $first = $service->pay($student, $invoice, 'pay-idempotent-1', 'success');
        $second = $service->pay($student, $invoice->fresh(), 'pay-idempotent-1', 'success');

        $this->assertSame($first->id, $second->id);
        $this->assertSame(1, $invoice->payments()->count());
        $this->assertSame('paid', $invoice->fresh()->status);
    }
}
