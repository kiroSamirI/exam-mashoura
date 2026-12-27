@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center" dir="rtl">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    الكود السري لإمتحان كورس مفاهيم إيمانية "مركز البابا ديسقورس للدراسات اللاهوتية"
</div>
                <div class="card-body">
                    <form method="POST" action="/examConsert">
                        @csrf

                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">رقم الهاتف الخاص بك </label>

                            <div class="col-md-6">
                                <input id="email" type="number" class="form-control @error('email') is-invalid @enderror" name="phoneNumber" >

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">   الإسم رباعي "باللغة العربية فقط"</label>

                            <div class="col-md-6">
                                <input id="password" type="text" class="form-control @error('password') is-invalid @enderror" name="name" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                            
                        </div>
    <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">الإيبارشية التابع لها </label>

                            <div class="col-md-6">
                                <input id="password" type="text" class="form-control @error('password') is-invalid @enderror" name="elEbroshia" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                            
                        </div>

                        
                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                     دخول
                                </button>

                           
                            </div>
                        </div>
                       
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
