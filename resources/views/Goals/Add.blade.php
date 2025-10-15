@extends('layouts.app')

@section('app')
<div class="container mt-4">
    <h2 class="mb-4 text-center">🎯 Thêm Mục Tiêu Mới</h2>

    <form action="{{ route('add.goals') }}" method="POST" class="p-4 border rounded shadow-sm bg-light">
        @csrf

        {{-- Nhập tên mục tiêu --}}
        <div class="form-group mb-3">
            <label for="title" class="form-label fw-bold">Tên mục tiêu</label>
            <input type="text" name="title" id="title" class="form-control" required placeholder="Ví dụ: Mua xe máy">
        </div>

        {{-- Mô tả chi tiết --}}
        <div class="form-group mb-3">
            <label for="description" class="form-label fw-bold">Mô tả</label>
            <textarea name="description" id="description" class="form-control" rows="3" placeholder="Mô tả chi tiết nếu có"></textarea>
        </div>

        {{-- Nhập số tiền --}}
        <div class="form-group mb-3">
            <label for="total_money" class="form-label fw-bold">Số tiền cần đạt (VNĐ)</label>
            <input type="number" name="total_money" id="total_money" class="form-control" required placeholder="Ví dụ: 4500000">
        </div>

        {{-- Hiển thị số công tương ứng --}}
        <div class="alert alert-info" id="workdays-info" style="display: none;">
            Tương đương: <strong><span id="workdays-count">0</span> công</strong> (mỗi công = 300.000₫)
        </div>

        {{-- Nút lưu --}}
        <button type="submit" class="btn btn-primary w-100">💾 Thêm mục tiêu</button>
    </form>
</div>

{{-- Script tính số công realtime --}}
<script>
    const moneyInput = document.getElementById('total_money');
    const infoBox = document.getElementById('workdays-info');
    const countText = document.getElementById('workdays-count');

    moneyInput.addEventListener('input', () => {
        const money = parseInt(moneyInput.value) || 0;
        const workdays = Math.ceil(money / 300000);
        if (money > 0) {
            infoBox.style.display = 'block';
            countText.textContent = workdays;
        } else {
            infoBox.style.display = 'none';
        }
    });
</script>
@endsection
