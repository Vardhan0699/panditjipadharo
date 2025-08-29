@extends('landing-page.layouts.default')


@section('content')
<div class="blog-list section-padding " style=" background: url('images/cat-back.png'); background-size: contain; background-repeat:repeat-y; background-position: center; padding-top:10px">
<div class="divider" style="background: url('images/flower.png');background-repeat: repeat-x;height: 3rem;">.</div>
<br>
<h3 style="font-weight:bold;color: black;text-align: center;">Blogs</h3>
  <div class="container">
    <blog-page link="{{ route('blog.data') }}"></blog-page>
  </div>
</div>
</div>
@endsection