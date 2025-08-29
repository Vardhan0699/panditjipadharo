@extends('landing-page.layouts.default')


@section('content')
<div class="divider" style="background: url('images/flower.png');background-repeat: repeat-x;height: 3rem;margin: 0rem 0rem 0rem 0rem;">.</div>
<br>
<h3 style="font-weight:bold;color: black;text-align: center;">Panditji</h3>
<div class="blog-list section-padding " style=" background: url('images/cat-back.png'); background-repeat: repeat; margin-top: -4rem; background-repeat: no-repeat;">
    <div class="container">
        <provider-page link="{{ route('provider.data') }}"></provider-page>
    </div>
</div>
@endsection