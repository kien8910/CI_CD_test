@extends('layouts.app')
@section('title', 'Hồ sơ cá nhân')
@section('section', 'HỒ SƠ')
@section('heading', 'Hồ sơ cá nhân')
@section('content')
@php($writableStudentCode = app(\App\Support\DefectSwitch::class)->active('profile_student_code_writable'))
@php($acceptsNineDigits = app(\App\Support\DefectSwitch::class)->active('profile_phone_nine_digits'))
<div class="content-grid two-thirds">
    <section class="panel">
        <div class="panel-head">
            <div><span class="eyebrow">THÔNG TIN SINH VIÊN</span><h2>Dữ liệu hồ sơ</h2></div>
            <span class="badge green">Đang hoạt động</span>
        </div>
        <div class="readonly-grid">
            <div><small>Mã sinh viên</small><strong>{{ $student->student_code }}</strong></div>
            <div><small>Họ và tên</small><strong>{{ $student->full_name }}</strong></div>
            <div><small>Ngày sinh</small><strong>{{ $student->dob?->format('d/m/Y') }}</strong></div>
            <div><small>Khoa</small><strong>{{ $student->department }}</strong></div>
            <div><small>Khóa học</small><strong>{{ $student->cohort }}</strong></div>
            <div><small>Số dư học phí</small><strong>{{ number_format($student->credit_balance, 0, ',', '.') }} đ</strong></div>
        </div>
        <hr>
        <form method="post" action="{{ route('profile.update') }}" class="form-grid">
            @csrf @method('PATCH')
            <div class="span-2"><span class="eyebrow">THÔNG TIN LIÊN HỆ</span></div>
            @if($writableStudentCode)
                <label>Mã sinh viên
                    <input name="student_code" value="{{ old('student_code', $student->student_code) }}" maxlength="20">
                </label>
            @endif
            <label>Email
                <input type="email" name="email" value="{{ old('email', $student->email) }}" maxlength="254" required>
                <small>Duy nhất, không phân biệt chữ hoa/thường</small>
            </label>
            <label>Số điện thoại
                <input name="phone" value="{{ old('phone', $student->phone) }}" maxlength="10" pattern="{{ $acceptsNineDigits ? '0[0-9]{8,9}' : '0[0-9]{9}' }}">
                <small>10 chữ số, bắt đầu bằng 0</small>
            </label>
            <label class="span-2">Địa chỉ
                <textarea name="address" maxlength="255" rows="3">{{ old('address', $student->address) }}</textarea>
            </label>
            <div class="span-2 form-actions"><button class="btn primary" type="submit">Lưu thay đổi</button></div>
        </form>
    </section>
    <aside class="stack">
        <section class="panel">
            <span class="eyebrow">ĐỔI MẬT KHẨU</span><h2>Bảo vệ tài khoản</h2>
            <form method="post" action="{{ route('profile.password') }}" class="form-stack">
                @csrf @method('PUT')
                <label>Mật khẩu hiện tại<input type="password" name="current_password" required></label>
                <label>Mật khẩu mới<input type="password" name="password" required><small>8–64 ký tự, có chữ và số</small></label>
                <label>Xác nhận mật khẩu<input type="password" name="password_confirmation" required></label>
                <button class="btn secondary wide" type="submit">Cập nhật mật khẩu</button>
            </form>
        </section>
    </aside>
</div>
@endsection
