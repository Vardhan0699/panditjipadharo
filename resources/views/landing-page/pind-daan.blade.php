@extends('landing-page.layouts.default')

@section('content')


<div class="divider" style="background: url('/images/flower.png');background-repeat: repeat-x;height: 3rem;margin: 0rem 0rem 0rem 0rem;">.</div>
<div class="section-padding service-detail" style=" background: url('images/cat-back.png'); background-size: contain; background-repeat:repeat-y; background-position: center; padding-top:10px">
    <div class="divider" style="background: url('images/flower.png');background-repeat: repeat-x;height: 3rem;">.</div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12 pe-xxl-5">
                <h3 class="text-capitalize mb-2">Pind Daan at Gaya</h3><br>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <img src="https://static.toiimg.com/photo/msid-71151922,width-96,height-65.cms" alt="" style="width: 100%; ">
                </div>

                <div class="mt-5 pt-lg-5 pt-3">
                    <h5 class="mb-3">{{__('landingpage.about_service')}}</h5>
                    <p class="m-0">
                    <p>{{ $category->description ?? 'No description available' }}</p>
                    </p>
                </div>

                <div class="mt-5 pt-lg-5 pt-3">
                    <h3 style="font-weight:bold;color: black;">Select Panda</h3>
                    <div class="container">
                        @if(auth()->check())
                            @if(empty($users))
                                <div class="alert alert-info">
                                    No panda users found.
                                </div>
                            @else
                                <div class="row">
                                    @foreach($users as $panda)
                                        <div class="col-md-4">
                                            <div class="card mb-4 panda-card" data-panda-id="{{ $loop->index }}">
                                                <img src="{{ $panda['image'] }}" alt="Panda" class="card-img-top img-fluid">
                                                <div class="card-body text-center">
                                                    <h5 class="card-title">{{ $panda['first_name'] }} {{ $panda['last_name'] }}</h5>
                                                    <button class="btn btn-primary select-panda-btn">Select Panda</button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="alert alert-warning">
                                <strong>Please login first!</strong>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="text-end">
                    @if(auth()->check() && auth()->user()->user_type == 'user')
                        <a href="" class="btn btn-lg btn-primary continue-button" id="continuebook" disabled>{{__('messages.continue')}}</a>
                    @else
                        <a href="{{ route('user.login') }}" class="btn btn-lg btn-primary ">{{__('messages.continue')}}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('after_script')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let selectedPanda = null;

        // Handle select panda button click
        document.querySelectorAll('.select-panda-btn').forEach(button => {
            button.addEventListener('click', function() {
                if (selectedPanda) {
                    selectedPanda.classList.remove('btn-selected');
                    selectedPanda.textContent = 'Select Panda';
                }

                this.classList.add('btn-selected');
                this.textContent = 'Selected Panda';
                selectedPanda = this;

                const pandaId = this.closest('.panda-card').getAttribute('data-panda-id');
                updateUrlParameter('panda', pandaId);
                document.getElementById('continuebook').disabled = false;
            });
        });

        // Handle hover effect
        document.querySelectorAll('.panda-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 0 15px rgba(0,0,0,0.3)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.boxShadow = 'none';
            });
        });

        function updateUrlParameter(paramName, paramValue) {
            let baseUrl = window.location.origin + window.location.pathname;
            let urlObj = new URL(baseUrl);
            let params = new URLSearchParams(urlObj.search);

            if (params.has(paramName)) {
                params.set(paramName, paramValue);
            } else {
                params.append(paramName, paramValue);
            }

            urlObj.search = params.toString();
            document.getElementById('continuebook').setAttribute('href', urlObj.toString());
        }
    });
</script>
@endsection
