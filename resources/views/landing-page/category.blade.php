@extends('landing-page.layouts.default')


@section('content')
<div class="section-padding" style=" background: url('images/cat-back.png'); background-size: contain; background-repeat:repeat-y; background-position: center; padding-top:10px">
<div class="divider" style="background: url('images/flower.png');background-repeat: repeat-x; height: 3rem;">.</div>
<br>
<h3 style="font-weight:bold;color: black;text-align: center;">Spiritual Services</h3>
    <div class="container">
        <!-- <landing-category-section></landing-category-section> -->
        <category-page link="{{ route('category.data') }}"></category-page>
    </div>
</div>
@endsection