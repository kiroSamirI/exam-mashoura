@extends('layouts.app')

@section('content')
<div class="container" dir="rtl" style="text-align: right;">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h4 mb-4">تسجيل دخول المسؤول</h2>

                    @if (session('success'))
                        <div class="alert alert-success" role="status">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.submit') }}">
                        @csrf
                        <div class="form-group">
                            <label for="username">اسم المستخدم</label>
                            <input id="username" name="username" type="text" class="form-control"
                                   value="{{ old('username') }}" autocomplete="username" required autofocus>
                        </div>
                        <div class="form-group">
                            <label for="password">كلمة المرور</label>
                            <input id="password" name="password" type="password" class="form-control"
                                   autocomplete="current-password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">تسجيل الدخول</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
