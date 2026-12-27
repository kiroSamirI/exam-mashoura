@extends('layouts.app')

@section('content')

<div class="card"  style="text-align:right">
  <h5 class="card-header">الابن ملود من ... ؟</h5>
  <div class="card-body" >
   
    <div dir="rtl">
  <div class="alert alert-danger">      
<input name="group" id="group1" type="radio" value="group1" />
<label for="group1">الابن</label> 
</div>
<div class="alert alert-success">
<input name="group" id="group2" type="radio" value="group2" />
<label for="group2">الاب</label>
</div>
<div class="alert alert-danger">
<input name="group" id="group3" type="radio" value="group3" />
<label for="group3">الروح</label>
</div>
<div class="alert alert-danger">
<input name="group" id="group4" type="radio" value="group4" />
<label for="group4">منبثق</label>
</div>
</div>
</div>
@endsection