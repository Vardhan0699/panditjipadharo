@extends('landing-page.layouts.default')

@section('content')
<div class="section-padding" style=" background: url('images/cat-back.png'); background-size: contain; background-repeat:repeat-y; background-position: center; padding-top:10px">
<div class="divider" style="background: url('images/flower.png');background-repeat: repeat-x;height: 3rem;">.</div>
<br>
<h3 style="font-weight:bold;color: black;text-align: center;">Pooja</h3>
    <div class="container">
        <div class="row">
            <div class="col-12">

                <!-- Tab panes -->
                <service-page link="{{ route('service.data', ['id' => $id, 'type' => $type, 'latitude' => $latitude, 'longitude' => $longitude]) }}"></service-page>


            </div>
        </div>
    </div>
</div>

@endsection