# Đặc tả kiểm thử đơn vị và kiểm thử tích hợp

## 1. Phạm vi kiểm thử

Bài kiểm thử áp dụng phương pháp hộp đen. Test case được thiết kế từ đầu vào, đầu ra và quy tắc nghiệp vụ trong tài liệu này. Sinh viên không cần phân tích câu lệnh, nhánh hoặc cấu trúc cài đặt bên trong hàm.

Các module thuộc phạm vi:

- Kiểm tra giới hạn tín chỉ.
- Kiểm tra trùng lịch học.
- Kiểm tra học phần tiên quyết.
- Tính học phí theo tín chỉ và số dư do sinh viên đóng thừa.
- Chia tổng học phí thành các đợt.
- Kiểm tra tích hợp điều kiện đăng ký học phần.
- Kiểm tra tích hợp báo giá học phí.

Không kiểm thử giao diện, đăng nhập, hồ sơ cá nhân, thanh toán hoặc các lỗi đã được cài đặt ở những chức năng khác.

## 2. Nguyên tắc thực hiện

### 2.1. Kiểm thử đơn vị

Mỗi unit test chỉ gọi một class hoặc một hàm công khai. Unit test trong bài này:

- Không gửi HTTP request.
- Không sử dụng controller.
- Không truy cập MySQL.
- Không sử dụng model Eloquent.
- Có thể chạy độc lập và cho cùng kết quả ở những lần chạy khác nhau.

### 2.2. Kiểm thử tích hợp

Integration test gọi một service cấp cao. Service này tự phối hợp các module bên dưới. Sinh viên không tự gọi từng hàm riêng lẻ rồi ghép kết quả thủ công trong test.

Khi một module phụ thuộc chưa sẵn sàng, được phép thay module đó bằng stub có cùng interface. Khi module thật đã sẵn sàng, thực hiện lại cùng nhóm test với module thật.

Phiên bản được cung cấp có thể chứa những sai khác giữa kết quả thực tế và đặc tả. Sinh viên không sửa mã nguồn trong thư mục `app`. Khi test có kết quả `FAIL`, cần kiểm tra lại dữ liệu và kết quả mong đợi; nếu test đã đúng theo đặc tả thì ghi nhận sai khác thành báo cáo lỗi.

Trong bài này, mỗi phương thức test của PHPUnit đóng vai trò driver: chuẩn bị dữ liệu, gọi module cần kiểm thử và so sánh kết quả.

## 3. Đặc tả module kiểm tra tín chỉ

### 3.1. Hàm cần gọi

```php
CreditLoadPolicy::evaluate(int $currentCredits, int $requestedCredits): array
```

### 3.2. Đầu vào

- `currentCredits`: tổng số tín chỉ sinh viên đang đăng ký trong học kỳ.
- `requestedCredits`: số tín chỉ của học phần muốn đăng ký thêm.

`currentCredits` phải lớn hơn hoặc bằng 0. `requestedCredits` phải lớn hơn 0.

### 3.3. Đầu ra

Mảng kết quả có các khóa:

| Khóa | Ý nghĩa |
|---|---|
| `allowed` | Có được phép thêm học phần hay không |
| `code` | Mã từ chối hoặc `null` khi được phép |
| `current_credits` | Số tín chỉ hiện tại |
| `requested_credits` | Số tín chỉ muốn thêm |
| `total_credits` | Tổng tín chỉ sau khi thêm |
| `max_credits` | Giới hạn tín chỉ một học kỳ |

### 3.4. Quy tắc

- Tổng tín chỉ nhỏ hơn hoặc bằng 30: `allowed = true`, `code = null`.
- Tổng tín chỉ lớn hơn 30: `allowed = false`, `code = REG_CREDIT_LIMIT`.
- Đầu vào không hợp lệ: `allowed = false`, `code = REG_CREDIT_INPUT`.

Sinh viên phải áp dụng phân lớp tương đương và phân tích giá trị biên tại giới hạn 30 tín chỉ.

## 4. Đặc tả module kiểm tra trùng lịch

### 4.1. Hàm cần gọi

```php
ScheduleConflictChecker::hasConflict(array $registeredSlots, array $candidate): bool
```

### 4.2. Cấu trúc một lịch học

```php
[
    'weekday' => 2,
    'start_time' => '08:00',
    'end_time' => '10:00',
]
```

- `weekday`: ngày học trong tuần.
- `start_time`, `end_time`: dùng định dạng `HH:mm` hoặc `HH:mm:ss`.
- Giờ kết thúc phải sau giờ bắt đầu.

### 4.3. Kết quả

- Trả về `true` nếu lớp mới giao thời gian với ít nhất một lớp hiện có trong cùng ngày.
- Trả về `false` nếu khác ngày hoặc không giao thời gian.
- Hai lớp chỉ tiếp giáp, lớp trước kết thúc đúng lúc lớp sau bắt đầu, không được xem là trùng lịch.
- Phát sinh `InvalidArgumentException` nếu thời gian sai định dạng hoặc khoảng thời gian không hợp lệ.

Sinh viên phải kiểm tra trường hợp danh sách rỗng, khác ngày, tiếp giáp, giao một phần, nằm hoàn toàn bên trong và dữ liệu thời gian không hợp lệ.

## 5. Đặc tả module học phần tiên quyết

### 5.1. Các hàm cần gọi

```php
PrerequisiteChecker::missingCourseIds(array $requiredCourseIds, array $passedCourseIds): array

PrerequisiteChecker::isSatisfied(array $requiredCourseIds, array $passedCourseIds): bool
```

### 5.2. Quy tắc

- `requiredCourseIds` là danh sách mã định danh học phần bắt buộc.
- `passedCourseIds` là danh sách mã định danh học phần sinh viên đã đạt.
- `missingCourseIds` trả về các học phần bắt buộc chưa đạt.
- `isSatisfied` chỉ trả về `true` khi không còn học phần bắt buộc bị thiếu.
- Danh sách bắt buộc rỗng có nghĩa là học phần không có điều kiện tiên quyết.
- Giá trị trùng lặp trong danh sách không được làm xuất hiện kết quả trùng lặp.

## 6. Đặc tả module tính học phí

### 6.1. Hàm cần gọi

```php
TuitionCalculator::calculate(
    int $credits,
    int $creditBalance = 0,
): array
```

### 6.2. Quy tắc

- Đơn giá một tín chỉ: 450.000 đồng.
- Không áp dụng học bổng hoặc giảm học phí.
- Học phí cơ bản bằng số tín chỉ nhân đơn giá.
- `creditBalance` là số dư học phí nhà trường đang giữ do sinh viên đã đóng thừa ở lần thanh toán trước.
- Số dư học phí có tác dụng tương đương một khoản sinh viên đã thanh toán trước và phải được khấu trừ khỏi học phí kỳ này.
- Tổng phải đóng bằng học phí cơ bản trừ số dư học phí.
- Giá trị âm của `credits` hoặc `creditBalance` được tính là 0.
- Tổng phải đóng không được nhỏ hơn 0.

### 6.3. Đầu ra

| Khóa | Ý nghĩa |
|---|---|
| `base` | Học phí theo tín chỉ |
| `creditBalance` | Số dư do đóng thừa được đưa vào phép tính |
| `total` | Tổng tiền còn phải đóng |

Sinh viên phải kiểm tra dữ liệu thông thường và tự thiết kế thêm các lớp dữ liệu cần thiết từ quy tắc trên. Không giả định số dư luôn là bội số của một mệnh giá cụ thể.

## 7. Đặc tả module chia học phí thành các đợt

### 7.1. Hàm cần gọi

```php
InstallmentCalculator::split(int $totalAmount, int $numberOfInstallments): array
```

### 7.2. Quy tắc

- `totalAmount` phải lớn hơn hoặc bằng 0.
- `numberOfInstallments` phải từ 1 đến 12.
- Hàm trả về danh sách số tiền của từng đợt.
- Tổng các đợt phải bằng chính xác `totalAmount`.
- Nếu số tiền không chia hết, phần dư được cộng lần lượt vào các đợt đầu, mỗi đợt thêm tối đa 1 đồng.
- Đầu vào ngoài miền hợp lệ làm phát sinh `InvalidArgumentException`.

Sinh viên phải kiểm tra trường hợp một đợt, nhiều đợt, chia hết, không chia hết, tổng tiền bằng 0 và số đợt không hợp lệ.

## 8. Đặc tả tích hợp điều kiện đăng ký

### 8.1. Service cần gọi

```php
RegistrationEligibilityService::evaluate(
    int $studentId,
    int $currentCredits,
    int $requestedCredits,
    array $registeredSlots,
    array $candidateSlot,
    array $requiredCourseIds = [],
): array
```

Service phối hợp:

- `CreditLoadPolicy`.
- `ScheduleConflictChecker`.
- `PrerequisiteChecker`.
- `CourseResultProvider`.

### 8.2. Đầu ra

Kết quả gồm:

- `allowed`: trạng thái cho phép đăng ký.
- `code`: mã từ chối hoặc `null`.
- `message`: thông báo nghiệp vụ.
- `details`: dữ liệu chi tiết của kết quả.

### 8.3. Quy tắc tích hợp

Service kiểm tra theo thứ tự:

1. Giới hạn tín chỉ.
2. Trùng lịch.
3. Học phần tiên quyết.

Các mã từ chối có thể nhận được:

- `REG_CREDIT_INPUT`.
- `REG_CREDIT_LIMIT`.
- `REG_SCHEDULE_CONFLICT`.
- `REG_PREREQUISITE`.

Khi tất cả điều kiện hợp lệ, `allowed = true`, `code = null` và `details` chứa tổng tín chỉ sau đăng ký.

### 8.4. Stub kết quả học tập

Khi chưa dùng module kết quả học tập thật, sử dụng:

```php
Tests\Support\Stubs\CourseResultProviderStub
```

Stub nhận danh sách học phần được xem là đã đạt. Sinh viên phải dùng stub để tạo ít nhất hai tình huống: đã đạt đủ tiên quyết và còn thiếu tiên quyết.

## 9. Đặc tả tích hợp báo giá học phí

### 9.1. Service cần gọi

```php
InvoiceQuotationService::quote(
    int $credits,
    int $creditBalance = 0,
    int $numberOfInstallments = 1,
): array
```

Service phối hợp `TuitionCalculator` và `InstallmentCalculator`.

Kết quả gồm các khóa `base`, `creditBalance`, `total` và `installments`. Tổng các phần tử trong `installments` phải bằng `total`.

Sinh viên phải kiểm tra nhiều tình huống kết hợp giữa số tín chỉ, số dư học phí và số đợt thanh toán.

## 10. Cách tạo unit test trong Laravel

Laravel sử dụng PHPUnit. File unit test được lưu trong `tests/Unit`, tên file kết thúc bằng `Test.php`. Dữ liệu của unit test không nhập trên giao diện, không ghi vào MySQL và không đặt trong seeder. Sinh viên khai báo dữ liệu ngay trong phương thức test hoặc trong một data provider của cùng lớp test.

### 10.1. Truyền dữ liệu trực tiếp

```php
<?php

namespace Tests\Unit;

use App\Services\CreditLoadPolicy;
use PHPUnit\Framework\TestCase;

class StudentCreditLoadTest extends TestCase
{
    public function test_mo_ta_truong_hop_can_kiem_tra(): void
    {
        $policy = new CreditLoadPolicy;

        $currentCredits = 12;
        $requestedCredits = 3;
        $result = $policy->evaluate($currentCredits, $requestedCredits);

        $this->assertTrue($result['allowed']);
        $this->assertSame(15, $result['total_credits']);
    }
}
```

Các giá trị trong ví dụ chỉ minh họa cách truyền tham số. Sinh viên phải tự chọn thêm dữ liệu kiểm thử từ các quy tắc của từng module.

### 10.2. Truyền nhiều bộ dữ liệu bằng data provider

Khi cùng một hàm cần chạy với nhiều bộ dữ liệu, đặt các bộ dữ liệu trong một phương thức `public static` của lớp test:

```php
use PHPUnit\Framework\Attributes\DataProvider;

public static function sampleCases(): array
{
    return [
        'duoc chap nhan' => [12, 3, true],
        'bi tu choi' => [28, 5, false],
    ];
}

#[DataProvider('sampleCases')]
public function test_danh_gia_tin_chi(
    int $current,
    int $requested,
    bool $expectedAllowed,
): void {
    $result = (new CreditLoadPolicy)->evaluate($current, $requested);

    $this->assertSame($expectedAllowed, $result['allowed']);
}
```

Mỗi hàng trong mảng là một lần gọi hàm test. Tên như `duoc chap nhan` chỉ dùng để nhận biết bộ dữ liệu khi PHPUnit báo kết quả.

Không sửa code trong thư mục `app` để làm cho test pass. Nếu kết quả thực tế khác đặc tả, ghi nhận thành lỗi.

## 11. Cách tạo integration test với stub

### 11.1. Module được thay bằng stub

`RegistrationEligibilityService` cần lấy danh sách học phần sinh viên đã đạt thông qua interface:

```php
namespace App\Contracts;

interface CourseResultProvider
{
    public function passedCourseIds(int $studentId): array;
}
```

Trong bài này, chưa cần truy vấn bảng kết quả học tập. Stub được đặt tại `tests/Support/Stubs/CourseResultProviderStub.php` và phải `implements` đúng interface trên:

```php
<?php

namespace Tests\Support\Stubs;

use App\Contracts\CourseResultProvider;

class CourseResultProviderStub implements CourseResultProvider
{
    public function __construct(
        private readonly array $passedCourseIds = [],
    ) {}

    public function passedCourseIds(int $studentId): array
    {
        return $this->passedCourseIds;
    }
}
```

Constructor nhận dữ liệu giả lập. Ví dụ `new CourseResultProviderStub([101, 205])` có nghĩa là stub luôn trả về hai mã học phần đã đạt là `101` và `205`. Stub đơn giản này không truy cập MySQL và không yêu cầu `studentId` phải tồn tại trong database.

### 11.2. Truyền stub vào service

Tạo file test trong `tests/Integration`. Khởi tạo ba module thật và truyền stub vào tham số cuối của `RegistrationEligibilityService`:

```php
<?php

namespace Tests\Integration;

use App\Services\CreditLoadPolicy;
use App\Services\PrerequisiteChecker;
use App\Services\RegistrationEligibilityService;
use App\Services\ScheduleConflictChecker;
use PHPUnit\Framework\TestCase;
use Tests\Support\Stubs\CourseResultProviderStub;

class StudentRegistrationIntegrationTest extends TestCase
{
    public function test_dang_ky_khi_da_dat_hoc_phan_tien_quyet(): void
    {
        $courseResults = new CourseResultProviderStub([101, 205]);

        $service = new RegistrationEligibilityService(
            new CreditLoadPolicy,
            new ScheduleConflictChecker,
            new PrerequisiteChecker,
            $courseResults,
        );

        $result = $service->evaluate(
            studentId: 7,
            currentCredits: 12,
            requestedCredits: 3,
            registeredSlots: [[
                'weekday' => 2,
                'start_time' => '08:00',
                'end_time' => '10:00',
            ]],
            candidateSlot: [
                'weekday' => 2,
                'start_time' => '13:00',
                'end_time' => '15:00',
            ],
            requiredCourseIds: [101],
        );

        $this->assertTrue($result['allowed']);
        $this->assertNull($result['code']);
    }
}
```

Test method ở ví dụ trên chính là driver. Không cần tạo lớp driver riêng nếu test đã trực tiếp chuẩn bị dữ liệu và gọi service.

### 11.3. Tạo tình huống khác bằng dữ liệu stub

Không sửa class stub cho từng test. Chỉ thay dữ liệu truyền vào constructor:

```php
// Giả lập sinh viên đã đạt 101 và 205.
$passedAll = new CourseResultProviderStub([101, 205]);

// Giả lập sinh viên mới chỉ đạt 101.
$missingOne = new CourseResultProviderStub([101]);
```

Với cùng `requiredCourseIds: [101, 205]`, stub thứ nhất mô phỏng trường hợp đã đạt đủ; stub thứ hai mô phỏng trường hợp còn thiếu học phần `205`. Mỗi test phải tự tạo stub của mình để không phụ thuộc dữ liệu hoặc thứ tự chạy của test khác.

## 12. Cách kiểm thử tích hợp với database thật

Chỉ sử dụng database test `software_testing_lab_test`. Không thay `DB_DATABASE` trong `phpunit.xml` thành database chính.

Test có sử dụng Laravel và MySQL phải kế thừa `Tests\TestCase`:

```php
namespace Tests\Integration;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDatabaseIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }
}
```

`RefreshDatabase` tạo lại dữ liệu trong database test. Không chạy lệnh `migrate:fresh` bằng tay trong test case.

## 13. Các assertion thường dùng

```php
$this->assertSame($expected, $actual);
$this->assertTrue($value);
$this->assertFalse($value);
$this->assertCount($expectedCount, $array);
$this->assertContains($expectedValue, $array);
$this->expectException(InvalidArgumentException::class);
```

Ưu tiên `assertSame` để so sánh cả giá trị và kiểu dữ liệu.

## 14. Cách chạy test

Mở PowerShell tại thư mục dự án:

```powershell
cd C:\laravel\KTPM\software-testing-lab
```

Chạy toàn bộ unit test:

```powershell
php artisan test --testsuite=Unit
```

Chạy toàn bộ integration test:

```powershell
php artisan test --testsuite=Integration
```

Chạy một file:

```powershell
php artisan test tests\Unit\StudentCreditLoadTest.php
```

Chạy một test theo tên:

```powershell
php artisan test --filter=test_mo_ta_truong_hop_can_kiem_tra
```

Kết quả `PASS` nghĩa là kết quả thực tế khớp đặc tả. Kết quả `FAIL` cần được đối chiếu để xác định test viết sai hay hệ thống có lỗi.

## 15. Yêu cầu bài làm

Mỗi sinh viên hoặc nhóm phải thực hiện:

1. Unit test cho ít nhất ba module trong các mục 3–7.
2. Áp dụng phân lớp tương đương và giá trị biên cho dữ liệu số.
3. Thực hiện integration test cho `RegistrationEligibilityService` bằng stub.
4. Thực hiện integration test cho `InvoiceQuotationService`.
5. Mỗi test case phải ghi rõ dữ liệu, kết quả mong đợi và kết quả thực tế.
6. Nếu phát hiện sai khác, lập báo cáo lỗi; không sửa code nghiệp vụ.
7. Các test phải chạy lại được độc lập và không phụ thuộc thứ tự thực thi.

## 16. Nội dung nộp

- Các file test đã viết.
- File test case đã điền kết quả.
- Kết quả chạy unit test và integration test.
- Báo cáo lỗi đối với các trường hợp kết quả thực tế không khớp đặc tả.

Không nộp thay đổi trong thư mục `app`, migration hoặc dữ liệu của database chính.
