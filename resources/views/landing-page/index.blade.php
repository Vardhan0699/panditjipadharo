@extends('landing-page.layouts.default')
@section('content')

<!-- Banner -->
<div class="top-section-background padding-top-bottom-90 bg-light" style="background: url('images/background-bg.png');background-size: cover;width:100%;">
    <div class="container-fluid">
        <div class="row align-items-center ">
			
            <div class="col-xl-1"></div>
            <div class="col-xl-6">
                <div class="me-0 pe-0 me-xl-5 pe-xl-5">
                    <!-- <img src="{{ asset('images/bg-main.jpg') }}" /> -->
                    @if ($sectionData && isset($sectionData['section_1']) && $sectionData['section_1']['section_1'] == 1)
                    <div class="iq-title-box mb-5">
                        <div class="iq-title-box" style="margin-top: 7rem;">
                        <p style="font-weight: bold;color: gold;">We Believe in God !</p>
                            <h2 class="text-capitalize line-count-3" style="color:white;width: 100%;font-size: 2.8rem;font-weight: bold;">
                            {{ $sectionData['section_1']['title']}}

                                <!-- Your Instant Connection to Right -->
                                <span class="highlighted-text">
                                    <span class="highlighted-text-swipe"></span>
                                    <span class="highlighted-image">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="254" height="11" viewBox="0 0 254 11" fill="none">
                                            <path d="M2 9C3.11607 8.76081 129.232 -2.95948 252 4.4554" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                </span>
                            </h2>
                            <p class="iq-title-desc line-count-3 text-body mt-3 mb-0" style="color: white !important;">
                                {{ $sectionData['section_1']['description']}}
                            </p>

                        </div>
                    </div>
                    <location-search :user_id="{{json_encode($auth_user_id)}}" :postjobservice="{{$postjobservice}}"></location-search>
                    @endif

                </div>
            </div>

			
            <div class="col-xl-1"></div>
            <div class="col-xl-3  mt-5">
                <div class="position-relative swiper iq-team-slider overflow-hidden mySwiper">
                    <div class="swiper-wrapper">
                        @foreach($sectionData['section_4']['service_id'] as $providerId)
                        @php
                        $user = App\Models\Service::where('id',$providerId)->where('status',1)->first();
                        @endphp
                        @if($user)
                        <div class="swiper-slide">
                            <div class="mt-5 justify-content-center service-slide-items-1">
                                <div class="col">
                                    <div class="iq-banner-img position-relative">
                                        <img src="{{ getSingleMedia($user, 'service_attachment',null) }}" alt="service-image" class="img-fluid border-radius-12 position-relative">
                                        <div class="position-relative d-flex justify-content-center card-box">
                                            <div class="card-description d-inline-block text-center rounded-3">
                                                <div class="card-content">
                                                    <h6 class="heading text-capitalize fw-500">{{ $user->name ?? null }}</h6>
                                                    <span class="desc text-white d-flex align-items-center justify-content-center mt-2">
                                                        <div class="d-flex align-items-center gap-1 flex-wrap">
                                                        </div>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        @endforeach  
                    </div>
                </div>
            </div>
			<div class="col-xl-1"></div>
        </div>
        <div class="row align-items-center ">
			<div class="col-md-4 col-sm-6 p-0 mb-2">
				<div class="card-container d-flex justify-content-center flex-wrap">
					<div class="card text-center" style="width: 250px; height: 130px; border: 1px solid #ccc; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1); transition: box-shadow 0.3s;">
						<a href="{{route('service.list')}}" style="text-decoration: none; display: block;">
							<div class="card-body d-flex flex-column justify-content-center align-items-center" style="padding: 10px;">
								<img src="https://www.satvikstore.in/cdn/shop/products/61qFK_yoRoL._SL1200.jpg?v=1681297673" class="rounded-circle mb-2" alt="Image 1" style="width: 80px; height: 80px; object-fit: cover;">
								<p class="card-text mb-0" style="font-size: 14px; color: black;">Book Your Panditji</p>
							</div>
						</a>
					</div>
				</div>
			</div>
			<div class="col-md-4 col-sm-6 p-0 mb-2">
				<div class="card-container d-flex justify-content-center flex-wrap">
					<div class="card text-center" style="width: 250px; height: 130px; border: 1px solid #ccc; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1); transition: box-shadow 0.3s;">
						<a href="https://panditjipadharo.com/category-details/45" style="text-decoration: none; display: block;">
							<div class="card-body d-flex flex-column justify-content-center align-items-center" style="padding: 10px;">
								<img src="https://miro.medium.com/v2/resize:fit:1120/1*-iJBSZ5EUf07-4G-X28WCw.png" class="rounded-circle mb-2" alt="Image 2" style="width: 80px; height: 80px; object-fit: cover;">
								<p class="card-text mb-0" style="font-size: 14px; color: black;">Jyotish Shastra</p>
							</div>
						</a>
					</div>
				</div>
			</div>
			<div class="col-md-4 col-sm-6 p-0 mb-2">
				<div class="card-container d-flex justify-content-center flex-wrap">
					<div class="card text-center" style="width: 250px; height: 130px; border: 1px solid #ccc; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1); transition: box-shadow 0.3s;">
						<a href="{{route('pind-daan')}}" style="text-decoration: none; display: block;">
							<div class="card-body d-flex flex-column justify-content-center align-items-center" style="padding: 10px;">
								<img src="https://panditjipadharo.com/storage/439/ancestral.PNG" class="rounded-circle mb-2" alt="Image 3" style="width: 80px; height: 80px; object-fit: cover;">
								<p class="card-text mb-0" style="font-size: 14px; color: black;">Pind Daan At Gaya</p>
							</div>
						</a>
					</div>
				</div>
			</div>
        </div>
    </div>
</div>

<div class="divider" style="background: url('images/flower.png');background-repeat: repeat-x;height: 3rem;margin: 0rem 0rem 0rem 0rem;">.</div><br><br>
@if ($sectionData && isset($sectionData['section_6']) && $sectionData['section_6']['section_6'] == 1)
<div class="section-details  our-pandit-details" style="padding-bottom: 25px;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-5 col-sm-4">
                <img src="{{ asset('images/ganesh.png') }}" class="img-fluid" />
            </div>
            <div class="col-md-7">
                <!-- <p style="color: red;font-weight:bold;">About Godpray</p> -->
                <h3 style="font-weight:bold;color: orange;">{{ $sectionData['section_6']['title']}}</h3>

                <div>{{ $sectionData['section_6']['description']}} </div>


                <span>
                    <img src="{{ asset('images/diya.png') }}" style="width:100px;" />&nbsp &nbsp
                    <span style="color: orange;">Hindu pooja services</span>
                </span>
                &nbsp &nbsp
                <span>
                    <img src="{{ asset('images/diya-2.png') }}" style="width:100px;" />&nbsp
                    <span style="color: orange;">Believe in God !</span>
                </span>
                <br>
                <br>
                <br>

                <div>
                    <a href="/service-list" class="btn btn-lg btn-danger">Book Now</a>
                </div>

            </div>

        </div>

    </div>
</div>
@endif

<div class="scroll-slide">
    <marquee width="100%" direction="left" height="50px" style="background: rgb(218, 5, 5);color: white;font-size: x-large;">
            ॐ भूर् भुवः स्वः। तत् सवितुर्वरेण्यं। भर्गो देवस्य धीमहि। धियो यो नः प्रचोदयात् ॥
    </marquee>
</div>
<div class="divider" style="background-color:rgba(237, 125, 6, 0.09); background-image: url('images/divider.png');background-repeat: repeat;background-repeat: round;position: relative;">.</div>
@if ($sectionData && isset($sectionData['section_4']) && $sectionData['section_4']['section_4'] == 1)
<div class="container-fluid" style="background:rgba(237, 125, 6, 0.09);  padding: 20px; border-radius: 10px;">
    <div class="demo" style="display: flex; align-items: center;">
        <div class="image" style="flex-shrink: 0; margin-right: 20px;">
        </div>
        <div class="content" style="flex: 1;text-align: center;">

            <!-- <p style="color: red; margin: 0;">Insights</p> -->
            <h3 style="font-weight:bold;color: black;">Our Poojas</h3>
			
            <!-- <div class="image-container" style="margin: 10px 0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="155" height="12" viewBox="0 0 155 12" fill="none">
                    <path d="M2.5 9.5C3.16964 9.26081 78.8393 -2.45948 152.5 4.9554" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div> -->

        </div>

    </div>
    <service-slider-section :user_id="{{ json_encode($auth_user_id) }}" :favourite="{{ json_encode($favourite) }}" :type="'cleaning'" />
    
</div>

@endif



@if ($sectionData && isset($sectionData['section_4']) && $sectionData['section_4']['section_4'] == 1)
	
<style>
		
			.circle-clip-effect::after{
				background: #a72b20;
			}
			
		</style>
		
<div class="container-fluid" style="background:rgba(237, 125, 6, 0.09);  padding: 20px; border-radius: 10px;" id="pandit_section">


            <!-- <p style="color: red; margin: 0;">Insights</p> -->
            <h3 style="font-weight:bold;color: black;text-align: center;">Our Panditji</h3>
            <!-- <div class="image-container" style="margin: 10px 0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="155" height="12" viewBox="0 0 155 12" fill="none">
                    <path d="M2.5 9.5C3.16964 9.26081 78.8393 -2.45948 152.5 4.9554" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div> -->
			
		
		<div class="position-relative swiper iq-pandit-slider overflow-hidden mySwiper">
                    <div class="swiper-wrapper">
				@foreach($sectionData['section_1']['provider_id'] as $providerId)
					@php
						$user = App\Models\User::where('id',$providerId)->where('status',1)->first();
					@endphp
					@if($user)
						<div class="swiper-slide" >
							<div class="service-box-card bg-light rounded-3 mt-5">
								<div class="iq-image position-relative text-center">
									<img src="{{ getSingleMedia($user, 'profile_image',null) }}" alt="service-image" class="service-img w-100 object-cover img-fluid rounded-3">
									<div class="position-relative d-flex justify-content-center card-box">
										<div class="card-description d-inline-block text-center rounded-3">
											<div class="card-content" style="text-align:center;">
												<h6 class="heading text-capitalize fw-200">{{ $user->display_name ?? null }}</h6>
												<h6 class="heading text-capitalize fw-500">{{ $user->designation ?? null }}</h6>
												<span class="desc text-white d-flex align-items-center justify-content-center mt-2">
													<div class="d-flex align-items-center gap-1 flex-wrap">
													</div>
												</span>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					@endif
				@endforeach
			</div>
			<div class="swiper-button-next"></div>
			<div class="swiper-button-prev"></div>
			<div class="swiper-pagination"></div>
		</div>
        <div class="card-content" style="margin-top: 10px; text-align:center; ">
            <a href="/provider-list "class="btn btn-primary" style="background-color: #a72b20; font-weight:bold; text-decoration: none; ">{{__('landingpage.View_All')}}</a>
        </div>
</div>

@endif

<div class="divider" style="background: url('images/divider.png');background-repeat: repeat;background-repeat: round;position: relative;">.</div>
<!-- Categories -->

@if ($sectionData && isset($sectionData['section_2']) && $sectionData['section_2']['section_2'] == 1)
<div class="section-padding" style="padding-top:10px;">
    <div class="container section-padding-color">
    <h3 style="font-weight:bold;color: black;text-align: center;">Our Spiritual Services</h3>

        <div class="iq-title-box mb-0">

            <!-- <span class="highlighted-image">
                <svg xmlns="http://www.w3.org/2000/svg" width="155" height="12" viewBox="0 0 155 12" fill="none">
                    <path d="M2.5 9.5C3.16964 9.26081 78.8393 -2.45948 152.5 4.9554" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                </svg>


        </div> -->
       <style>
		.card-body:hover{
			background-color: #a72b20;
		}
	   </style>
        <category-section></category-section>
    </div>
</div>  
@endif

@if ($sectionData && isset($sectionData['section_7']) && $sectionData['section_7']['section_7'] == 1)
<div class="section-padding">
<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 mb-4" style="background-color: #A72B20; color: white; border-radius: 10px; padding: 20px;">
            <br>
                <p class="border-bottom pb-2 mb-4" style="font-size: 2rem;">{{__('landingpage.our_mission')}}</p>
                <p>{{__('landingpage.mission_desc')}}</p><br>
                <br>
                <br>
                
                <p class="border-bottom pb-2 mt-4 mb-4" style="font-size: 2rem;">{{__('landingpage.our_vision')}}</p>
                <p>{{__('landingpage.vision_desc')}}</p>
            </div>
            <div class="col-md-3 text-center mb-4" style="padding-top:15px;">
                <h5 style="font-weight: bold; color: orange; margin-bottom: 1rem;">Experience profound peace and divine blessings!</h5>
                <br>
                <ul style="padding: 0; list-style: none; text-align: center;">
                    <li style="color:white; background-color: #FF9933; padding: 15px; margin-bottom: 15px; border: 1px solid orange; border-radius: 5px;">Expert Guidance</li>
                    <li style="color:white; background-color: #FF9933; padding: 15px; margin-bottom: 15px; border: 1px solid orange; border-radius: 5px;">Divine Blessings</li>
                    <li style="color:white; background-color: #FF9933; padding: 15px; margin-bottom: 15px; border: 1px solid orange; border-radius: 5px;">Cultural Connection</li>
                    <li style="color:white; background-color: #FF9933; padding: 15px; margin-bottom: 15px; border: 1px solid orange; border-radius: 5px;">Personal Milestones</li>
                    <li style="color:white; background-color: #FF9933; padding: 15px; margin-bottom: 15px; border: 1px solid orange; border-radius: 5px;">Holistic Experience</li>
                    <li style="color:white; background-color: #FF9933; padding: 15px; margin-bottom: 15px; border: 1px solid orange; border-radius: 5px;">Integrative Exploration</li>
                    
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <div style="max-width: 100%; overflow: hidden; border-radius: 10px;">
                    <img src="{{ asset('images/pooja.jpg') }}" style="width: 100%; height: auto; border-radius: 10px;">
                </div>
                <div style="max-width: 100%; overflow: hidden; border-radius: 10px; margin-top: 10px;">
                    <img src="https://st2.depositphotos.com/1039098/8530/i/450/depositphotos_85307166-stock-photo-om-shanti.jpg" style="width: 100%; height: auto; border-radius: 10px;">
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@if($auth_user_id)
<!-- Recently Viewed Service -->
@if ($sectionData && isset($sectionData['section_8']) && $sectionData['section_8']['section_8'] == 1)
@php
$recentlyViewed = session()->get('recently_viewed:' . $auth_user_id, []);
session(['recently_viewed:' . $auth_user_id => $recentlyViewed]);
@endphp
@if (!empty($recentlyViewed))
<div class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-2 col-md-none"></div>
            <div class="col-lg-8 col-md-12">
                <div class="iq-title-box text-center center">
                    <h3 class="text-capitalize line-count-1">{{ $sectionData['title'] }}
                        <span class="highlighted-text">
                            <span class="highlighted-text-swipe"></span>
                            <span class="highlighted-image">
                                <svg xmlns="http://www.w3.org/2000/svg" width="130" height="11" viewBox="0 0 130 11" fill="none">
                                    <path d="M2 9C2.5625 8.76081 66.125 -2.95948 128 4.4554" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </span>
                    </h3>
                    <p class="iq-title-desc line-count-3 text-body mt-3 mb-0">{{ $sectionData['section_8']['description'] }}</p>

                </div>
            </div>
            <div class="col-lg-2 col-md-none"></div>
        </div>

        <div class="row">
            <div class="col-12">
                <service-slider-section :user_id="{{json_encode($auth_user_id)}}" :favourite="{{json_encode($favourite)}}" :type="'recently_view'" />
            </div>
        </div>
    </div>
</div>
@endif
@endif
@endif

<!-- Provider -->


@if ($sectionData && isset($sectionData['section_9']) && $sectionData['section_9']['section_9'] == 1)
<div class="section-padding bg-light px-0" style="background: antiquewhite;">
    <div class="container-fluid px-xxl-3">
        <div class="row">
            <div class="col-12">
                <div class="iq-title-box text-center center mb-2">
                    <h3 class="text-capitalize line-count-1">{{ $sectionData['section_9']['title'] }}
                        <span class="highlighted-text">
                            <!-- <span class="highlighted-text-swipe">our trusted clients</span> -->
                            <span class="highlighted-image">

                            </span>
                        </span>
                    </h3>
                </div>


                <div class="text-center mb-5">
                    <div class="d-inline-flex align-items-center flex-sm-row flex-column bg-body py-3 px-5 rounded-5 gap-2">
                        <div class="vertical-center lh-1">
                            <!-- <rating-component :readonly="true" :showrating="false" :ratingvalue="{{$totalRating}}" /> -->
                            {{-- {{>components/widgets/filter-rating rating="4"}} --}}
                        </div>

                    </div>
                    <h6 class="mt-4"> {{ $sectionData['section_9']['description'] }}</h6>
                </div>
            </div>
            <div class="col-12">
                <testimonial-section />
            </div>
        </div>
    </div>
</div>
@endif


<!-- Footer  -->


@endsection
@section('bottom_script')
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
	<script>

	$(document).ready(function(){
		
		$('.pagination-dots .dot.active').attr('style', 'background-color: #007bff;');
	//	$('.swiper-slide-active h6').attr('style', 'color: #fff');
		    let currentIndex = 0;
    const slides = $('.slide');
    const totalSlides = slides.length;
    const slidesPerPage = 4; // Number of slides to show at a time

    // Function to show slides based on current index
    function showSlide(index) {
        const maxIndex = Math.ceil(totalSlides / slidesPerPage) - 1;
        if (index < 0) {
            currentIndex = 0;
        } else if (index > maxIndex) {
            currentIndex = maxIndex;
        } else {
            currentIndex = index;
        }
        const offset = -currentIndex * (100 / slidesPerPage) + '%';
        $('.slider').css('transform', 'translateX(' + offset + ')');
        
        // Update the active dot
        $('.dot').removeClass('active');
        $('.dot').eq(currentIndex).addClass('active');
    }

    // Create dots dynamically based on slidesPerPage
    const totalPages = Math.ceil(totalSlides / slidesPerPage);
    for (let i = 0; i < totalPages; i++) {
        $('.pagination-dots').append('<span class="dot" data-index="' + i + '"></span>');
    }

    // Handle dot click event
    $('.dot').click(function() {
        const index = $(this).data('index');
        showSlide(index);
    });

    // Handle swipe left event
    $('.slider-container').on('swipeleft', function() {
        showSlide(currentIndex + 1);
    });

    // Handle swipe right event
    $('.slider-container').on('swiperight', function() {
        showSlide(currentIndex - 1);
    });

    // Initialize the first slide
    showSlide(currentIndex);
	});

    document.addEventListener("DOMContentLoaded", function() {
        var $sliders = jQuery(document).find('.iq-team-slider');
        if ($sliders.length > 0) {
            $sliders.each(function() {
                let slider = jQuery(this);
                var navNext = (slider.data('navnext')) ? "#" + slider.data('navnext') : "";
                var navPrev = (slider.data('navprev')) ? "#" + slider.data('navprev') : "";
                var pagination = (slider.data('pagination')) ? "#" + slider.data('pagination') : "";
                var sliderAutoplay = slider.data('autoplay');
                if (sliderAutoplay) {
                    sliderAutoplay = {
                        delay: slider.data('autoplay')
                    };
                } else {
                    sliderAutoplay = false;
                }
                var iqonicPagination = {
                    el: pagination,
                    clickable: true,
                    dynamicBullets: true,
                };
                var swSpace = {
                    1200: 30,
                    1500: 30
                };
                var breakpoint = {
                    0: {
                        slidesPerView: 1,
                        centeredSlides: false,
                        virtualTranslate: false
                    },
                    576: {
                        slidesPerView: 1,
                        centeredSlides: false,
                        virtualTranslate: false
                    },
                    768: {
                        slidesPerView: 1,
                        centeredSlides: false,
                        virtualTranslate: false
                    },
                    1200: {
                        slidesPerView: 1,
                        spaceBetween: swSpace["1200"],
                    },
                    1500: {
                        slidesPerView: 1,
                        spaceBetween: swSpace["1500"],
                    },
                };
                var sw_config = {
                    loop: true,
                    speed: 1000,
                    spaceBetween: 30,
                    centeredSlides: true,
                    autoplay: true,
                    virtualTranslate: false,
                    breakpoints: breakpoint,
                };
                var swiper = new Swiper(slider[0], sw_config);
            });
            jQuery(document).trigger('after_slider_init');
        }
		
		var $pslider = jQuery(document).find('.iq-pandit-slider');
        if ($pslider.length > 0) {
            $pslider.each(function() {
                let pslider = jQuery(this);
                var navNext = (pslider.data('navnext')) ? "#" + pslider.data('navnext') : "";
                var navPrev = (pslider.data('navprev')) ? "#" + pslider.data('navprev') : "";
                var pagination = (pslider.data('pagination')) ? "#" + pslider.data('pagination') : "";
                var sliderAutoplay = pslider.data('autoplay');
                if (sliderAutoplay) {
                    sliderAutoplay = {
                        delay: pslider.data('autoplay')
                    };
                } else {
                    sliderAutoplay = false;
                }
                var iqonicPagination = {
                    el: pagination,
                    clickable: true,
                    dynamicBullets: true,
                };
                var swSpace = {
                    1200: 30,
                    1500: 30
                };
                var breakpoint = {
                    0: {
                        slidesPerView: 1,
                        centeredSlides: false,
                        virtualTranslate: false
                    },
                    576: {
                        slidesPerView: 1,
                        centeredSlides: false,
                        virtualTranslate: false
                    },
                    768: {
                        slidesPerView: 2,
                        centeredSlides: false,
                        virtualTranslate: false
                    },
                    1200: {
                        slidesPerView: 3,
                        spaceBetween: swSpace["1200"],
                    },
                    1500: {
                        slidesPerView: 3,
                        spaceBetween: swSpace["1500"],
                    },
                };
                var sw_config = {
                    loop: true,
                    speed: 1000,
                    loopedSlides: 3,
                    spaceBetween: 30,
                    slidesPerView: 3,
                    centeredSlides: false,
                    autoplay: true,
                    virtualTranslate: false,
					pagination: {
						el: ".swiper-pagination",
						type: "fraction",
					},
					navigation: {
						nextEl: ".swiper-button-next",
						prevEl: ".swiper-button-prev",
					},
                    on: {
                        slideChangeTransitionStart: function() {
                            var currentElement = jQuery(this.el);
                            var lastBullet = currentElement.find(".swiper-pagination-bullet:last");
                            if (this.slides.length - (this.loopedSlides + 1) === this.activeIndex) {
                                lastBullet.addClass("js_prefix-disable-bullate");
                            } else {
                                lastBullet.removeClass("js_prefix-disable-bullate");
                            }
                            if (jQuery(window).width() > 1199) {
                                var innerTranslate = -(160 + swSpace[this.currentBreakpoint]) * (this.activeIndex);
                                currentElement.find(".swiper-wrapper").css({
                                    "transform": "translate3d(" + innerTranslate + "px, 0, 0)"
                                });
                                currentElement.find('.swiper-slide:not(.swiper-slide-active)').css({
                                    width: "476px"
                                });
                                currentElement.find('.swiper-slide.swiper-slide-active').css({
                                    width: "476px"
                                });
                            }
                        },
                        resize: function() {
                            var currentElement = jQuery(this.el);
                            if (jQuery(window).width() > 1199) {
                                if (currentElement.data("loop")) {
                                    var innerTranslate = -(160 + swSpace[this.currentBreakpoint]) * this.loopedSlides;
                                    currentElement.find(".swiper-wrapper").css({
                                        "transform": "translate3d(" + innerTranslate + "px, 0, 0)"
                                    });
                                }
                                currentElement.find('.swiper-slide:not(.swiper-slide-active)').css({
                                    width: "476px"
                                });
                                currentElement.find('.swiper-slide.swiper-slide-active').css({
                                    width: "476px"
                                });
                            }
                        },
                        init: function() {
                            var currentElement = jQuery(this.el);
                            currentElement.find('.swiper-slide').css({
                                'max-width': 'auto'
                            });
                        }
                    },
                    breakpoints: breakpoint,
                };
                var swiper = new Swiper(pslider[0], sw_config);
            });
            jQuery(document).trigger('after_slider_init');
        }
    });
</script>
@endsection