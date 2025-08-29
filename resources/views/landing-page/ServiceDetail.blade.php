@extends('landing-page.layouts.default')

@section('content')
@php
   
@endphp
<div class="divider" style="background: url('/images/flower.png');background-repeat: repeat-x;height: 3rem;margin: 0rem 0rem 0rem 0rem;">.</div>
<div class="section-padding service-detail" style=" background: url('images/cat-back.png'); background-size: contain; background-repeat:repeat-y; background-position: center; padding-top:10px">
<div class="divider" style="background: url('images/flower.png');background-repeat: repeat-x;height: 3rem;">.</div>


    <div class="container">
        <div class="row">
            <div class="col-lg-12 pe-xxl-5">
                <h3 class="text-capitalize mb-2">{{ $serviceData['service_detail']['name'] }}</h3>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <ul class="service-meta-list list-inline m-0 d-flex align-items-center flex-wrap">
                        <li>
                            <div class="d-flex align-items-center gap-2">
                                @if($serviceData['service_detail']['total_rating'] > 0 && $serviceData['service_detail']['total_review'] > 0)
                                <span class="ratting">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="14" viewBox="0 0 16 14"
                                        fill="none">
                                        <path
                                            d="M8.3819 0.452137L10.0821 3.74897C10.2074 3.98783 10.4465 4.1537 10.7222 4.19056L14.5412 4.72726C14.7642 4.75748 14.9666 4.87102 15.1033 5.04426C15.2385 5.2153 15.2966 5.43204 15.2637 5.64509C15.237 5.82202 15.1507 5.98569 15.0186 6.11101L12.2513 8.69938C12.0489 8.88 11.9573 9.14761 12.0061 9.40932L12.6874 13.0482C12.76 13.4876 12.4583 13.9019 12.0061 13.9852C11.8198 14.014 11.6288 13.9838 11.4608 13.9012L8.05423 12.1886C7.80141 12.0655 7.50277 12.0655 7.24995 12.1886L3.8434 13.9012C3.42484 14.1157 2.90622 13.9697 2.67326 13.5716C2.58695 13.4131 2.5564 13.2325 2.58466 13.0563L3.26597 9.41669C3.31485 9.15572 3.22243 8.88664 3.02079 8.70602L0.25354 6.11912C-0.0756579 5.81244 -0.0855873 5.30745 0.23139 4.98971C0.238264 4.98307 0.245902 4.9757 0.25354 4.96833C0.384914 4.83931 0.557533 4.75748 0.7439 4.7361L4.5629 4.19867C4.83787 4.16108 5.07694 3.99668 5.20297 3.75634L6.84208 0.452137C6.98797 0.169045 7.29043 -0.00714949 7.61887 0.000222678H7.72122C8.00611 0.0333974 8.25435 0.203695 8.3819 0.452137Z"
                                            fill="currentColor" />
                                    </svg>
                                </span>
                                <h6>{{ round($serviceData['service_detail']['total_rating'],1) }}<span class="text-body"> <a href="{{route('rating.all', ['service_id' => $serviceData['service_detail']['id']])}}"> ({{ $serviceData['service_detail']['total_review'] }} {{__('messages.reviews')}})</span></a></h6>
                                @endif
                            </div>
                        </li>
                        @if(!empty($serviceData['service_detail']['duration']))
                            <li>
                                <h6 class="text-body">
                                @php
               
                $durationParts = explode(':', $serviceData['service_detail']['duration']);
                $hours = intval($durationParts[0]);
                $minutes = intval($durationParts[1]);
            @endphp

            @if($hours > 0)
                ({{ $hours }} hrs @if($minutes > 0) {{ $minutes }} min @endif)
            @else
                ({{ $minutes }} min)
            @endif
        
                               

                                </h6>
                            </li>
                        @endif
                    </ul>

                </div>
                @if(!empty($serviceData['service_detail']['attchments']))
                    <div class="mt-5">
                        <section-thumbnail-section :attachments="{{ json_encode($serviceData['service_detail']['attchments']) }}"></section-thumbnail-section>
                    </div>
                @else
                    <img src="{{ asset('images/default.png') }}" alt="" class="img-fluid object-cover rounded-3 mt-4 w-100"/>
                @endif
                @if(!empty($serviceData['service_detail']['description']))
                    <div class="mt-5 pt-lg-5 pt-3">
                        <h5 class="mb-3">{{__('landingpage.about_service')}}</h5>
                        <p class="m-0">
                            {{ $serviceData['service_detail']['description'] }}
                        </p>
                    </div>
                @endif
                
                

                @if(!empty($serviceData['service_faq']))
                    <div class="mt-5 pt-lg-5 pt-3">
                        <div class="row">
                            <div class="col-12">
                                <h5 class="text-capitalize">{{__('landingpage.any_question')}}</h5>
                            </div>
                            <div class="col-12 mt-2">
                                <div class="service-accordian accordion" id="service-accordion">
                                    @foreach($serviceData['service_faq'] as $service_faq)
                                        <div class="accordion-item">
                                            <div class="accrodion-title collapsed" data-bs-toggle="collapse" data-bs-target="#q-{{$service_faq['id']}}" aria-expanded="false" aria-controls="q-{{$service_faq['id']}}">
                                                <div class="d-flex gap-2">
                                                    <h6 class="question text-primary flex-shrink-0">Q:</h6>
                                                    <h6 class="title m-0">{{ $service_faq['title'] }}</h6>
                                                </div>
                                                <span class="icon-accrodion icon-inactive">
                                                    <svg xmlns="http://www.w3.org/2000/svg" height="14" width="14" viewBox="0 0 448 512"><path d="M416 208H272V64c0-17.7-14.3-32-32-32h-32c-17.7 0-32 14.3-32 32v144H32c-17.7 0-32 14.3-32 32v32c0 17.7 14.3 32 32 32h144v144c0 17.7 14.3 32 32 32h32c17.7 0 32-14.3 32-32V304h144c17.7 0 32-14.3 32-32v-32c0-17.7-14.3-32-32-32z" fill="currentColor"/></svg>
                                                </span>
                                                <span class="icon-accrodion icon-active">
                                                    <svg xmlns="http://www.w3.org/2000/svg" height="14" width="14" viewBox="0 0 448 512"><path d="M416 208H32c-17.7 0-32 14.3-32 32v32c0 17.7 14.3 32 32 32h384c17.7 0 32-14.3 32-32v-32c0-17.7-14.3-32-32-32z" fill="currentColor"/></svg>
                                                </span>
                                            </div>
                                            <div id="q-{{$service_faq['id']}}" class="accordion-collapse collapse" data-bs-parent="#service-accordion">
                                                <div class="accordion-body">{{ $service_faq['description'] }}</div>
                                            </div>
                                        </div>
                                    @endforeach

                                  
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if($total_ratings->isNotEmpty())
                    <div class="section-padding px-0 pb-0">
                        <div class="row align-items-center mb-5">
                            <div class="col-sm-9">
                                <h5 class="mb-0">{{ count($total_ratings) }} {{__('landingpage.reviews_for')}} {{$serviceData['service_detail']['name']}}</h5>
                            </div>
                            @if(count($total_ratings)!== 0)          
                                <div class="col-sm-3 mt-sm-0 mt-3 text-sm-end">
                                    <a href="{{route('rating.all', ['service_id' => $serviceData['service_detail']['id']])}}">{{__('landingpage.View_All')}}</a>
                                </div>
                            @endif
                        </div>

                        <ul class="comment-list list-inline m-0">
                            @foreach($serviceData['rating_data'] as $ratingData)
                                <li class="comment mb-5 pb-5 border-bottom">
                                    <div class="comment-box">
                                        <div
                                            class="d-flex align-items-sm-center align-items-start flex-sm-row flex-column justify-content-between gap-3">
                                            <div
                                                class="d-inline-flex align-items-sm-center align-items-start flex-sm-row flex-column gap-3">
                                                <div class="user-image flex-shrink-0">
                                                    <img src="{{ $ratingData['profile_image'] }}"
                                                        class="avatar-70 object-cover rounded-circle" alt="comment-user" />
                                                </div>
                                                <div class="comment-user-info">
                                                    <h6 class="font-size-18 text-capitalize mb-2">{{ $ratingData['customer_name'] }}</h6>
                                                    <span class="text-primary">
                                                        <rating-component :readonly = true :showrating ="false" :ratingvalue="{{ $ratingData['rating'] }}" />
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="date text-capitalize">{{ date("$date_time->date_format", strtotime($ratingData['created_at'])) }}</div>
                                        </div>
                                        <div class="mt-4">
                                            <p class="commnet-content m-0">
                                                {{ $ratingData['review'] }}
                                            </p>
                                        </div>
                                    </div>
                                </li>
                            @endforeach

                        </ul>
                    </div>
                @endif
     
				<div class="mt-5 pt-lg-5 pt-3">
				
				
                    <input type="hidden" name="id" id="serviceid" value="{{ request()->route('id')}}">
					<input type="hidden" id="onlinepuja" value="{{$serviceData['service_detail']['visit_type']}}" />

					<label class="form-label">{{__('landingpage.location') }}</label>
					<div>
						<!-- <a @click="getCurrentLocation" class="btn btn-primary mt-5">Get Current Location</a> -->
						<a id="currentlocation" onClick="getCurrentLocation()" class="btn btn-primary mt-5">
						<span class="spinner-border spinner-border-sm" id="loadingadd" role="status" aria-hidden="true"></span>
						<span >Get Current Location</span>
						</a>
					</div>
					
					<br /><span> <strong>Enter your Full Address, or Click the Button above to get Current Location </strong></span>
					<div class="input-group icon-left custom-form-field">
						<span class="input-group-text align-items-start pt-4">
							<svg xmlns="http://www.w3.org/2000/svg" width="14" height="15"
							viewBox="0 0 14 15" fill="none">
								<path fill-rule="evenodd" clip-rule="evenodd"
								  d="M8.875 6.37538C8.875 5.33943 8.03557 4.5 7.00038 4.5C5.96443 4.5 5.125 5.33943 5.125 6.37538C5.125 7.41057 5.96443 8.25 7.00038 8.25C8.03557 8.25 8.875 7.41057 8.875 6.37538Z"
								  stroke="currentColor" stroke-width="1.5"
								  stroke-linecap="round" stroke-linejoin="round" />
								<path fill-rule="evenodd" clip-rule="evenodd"
								  d="M6.99963 14.25C6.10078 14.25 1.375 10.4238 1.375 6.42247C1.375 3.28998 3.89283 0.75 6.99963 0.75C10.1064 0.75 12.625 3.28998 12.625 6.42247C12.625 10.4238 7.89849 14.25 6.99963 14.25Z"
								  stroke="currentColor" stroke-width="1.5"
								  stroke-linecap="round" stroke-linejoin="round" />
							</svg>
						</span>
						<textarea class="form-control" placeholder="{{__('placeholder.address')}}" id="address" name="address"></textarea>

					</div>
					<span id="erroraddress" class="text-danger" style="display:none;">
					</span>
					<div>
						<!-- <a @click="getCurrentLocation" class="btn btn-primary mt-5">Get Current Location</a> -->
						<a id="addcustom" onClick="checkAddress()" class="btn btn-primary mt-5">
							<span >Submit</span>
						</a>
					</div>


                    <br>
				</div>
				<div class="mt-5 pt-lg-5 pt-3">			
					<h3 style="font-weight:bold;color: black;">Select Panditji</h3>
				</div>
				<div class="pt-lg-5 pt-5" style="margin-top: 65px;">				
						<div class="blog-list " style=" background: url('/images/cat-back.png'); background-repeat: repeat; margin-top: -4rem; background-repeat: no-repeat;">
								<div style="width:150px">
									<label for="selectedPriceRange">Price Range:</label>
									<select class="form-control" id="selectedPriceRange" name="filter[selectedPriceRange]">
										<option value="">Select Range</option>
										<option value="0-1000">0 - 1000</option>
										<option value="1001-2000">1001 - 2000</option>
										<option value="2001-3000">2001 - 3000</option>
										<option value="3001-4000">3001 - 4000</option>
										<option value="4001-5000">4001 - 5000</option>
										<option value="5001-10000">5001 - 10000</option>
									</select>
								</div>
								<div class="table-responsive rounded py-4">
									<table id="datatable" ref="tableRef" class="table custom-card-table">										
									</table>
								</div>

						</div>
				</div>
				
				 @if($serviceData['serviceaddon'])
                    <div class="mt-5 pt-lg-5 pt-3">
                    <h5 class="mb-3">{{__('landingpage.Add-ons')}}</h5>
                        @foreach($serviceData['serviceaddon'] as $serviceaddon)
                            <div class="mb-4 pb-4 border-bottom d-flex align-items-sm-center aling-items-center justify-content-between flex-sm-row flex-column ">
                                <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3">
                                    <div class="flex-shrink-0 provider-image-container">
                                    @if(isset($serviceaddon['serviceaddon_image']) && $serviceaddon['serviceaddon_image'])
                                        <img src="{{ $serviceaddon['serviceaddon_image'] }}" alt="service-image" class="img-fluid object-fit-cover" style="width: 100px; height:100px;">
                                    @else
                                        <img src="{{ asset('images/default.png') }}" alt="placeholder-image" class="img-fluid object-fit-cover" style="width: 100px; height:100px;">
                                    @endif
                                    </div>
                                    <div>
                                        <h5 class="text-capitalize mb-1">{{ $serviceaddon['name'] }}</h5>
                                        <h6>{{ getPriceFormat($serviceaddon['price']) }}</h6>
                                    </div>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input service-addon-checkbox" type="checkbox" value="" id="serviceaddon" data-addon-id="{{ $serviceaddon['id'] }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
                <div class="text-end">
                    @if(auth()->check() && auth()->user()->user_type == 'user')
                    <a href="" class="btn btn-lg btn-primary continue-button " id="continuebook" disabled>{{__('messages.continue')}}</a>
                    @else
                        <a href="{{ route('user.login', ['service_id' =>$serviceData['service_detail']['id']]) }}" class="btn btn-lg btn-primary ">{{__('messages.continue')}}</a>
                    @endif
                </div>
          

                <div class="mt-5 pt-lg-5 pt-3">
                    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                        <h5 class="text-capitalize">{{__('landingpage.related_services')}}</h5>
                        <a href="{{route('service.list', ['category_id' => $serviceData['service_detail']['category_id']])}}">{{__('landingpage.View_All')}}</a>
                     
                    </div>
                    <div class="position-relative overflow-hidden swiper swiper-general our-service" data-slide="2"
                        data-laptop="2" data-tab="2" data-mobile="1" data-mobile-sm="1" data-autoplay="true"
                        data-loop="true" data-navigation="false" data-pagination="false">
                        
                        <landing-servicedetailsection-section :service="{{ json_encode($serviceData['related_service']) }}" :user_id="{{$userId}}" :favourite="{{json_encode($favouriteServiceData)}}"></landing-servicedetailsection-section>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<!-- Share Modal -->
<div class="modal fade" id="share-modal" tabindex="-1" aria-labelledby="share-modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-capitalize">{{__('landingpage.share_this_service')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="input-group copy-link-form">
                    <input id="copy-link-input" type="text" class="form-control copy-link-input" readonly>
                    <button id="copy-link-btn" class="btn btn-primary copy-link-btn">{{__('landingpage.copy_link')}}</button>
                </div>
                <div class="social-login mt-3">
                    <ul class="list-inline d-flex flex-wrap align-items-center justify-content-center gap-3 m-0">
                        <li>
                            <a href="#">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"
                                    fill="none">
                                    <g>
                                        <path
                                            d="M16 8C16 3.58172 12.4183 0 8 0C3.58172 0 0 3.58172 0 8C0 11.993 2.92547 15.3027 6.75 15.9028V10.3125H4.71875V8H6.75V6.2375C6.75 4.2325 7.94438 3.125 9.77172 3.125C10.6467 3.125 11.5625 3.28125 11.5625 3.28125V5.25H10.5538C9.56 5.25 9.25 5.86672 9.25 6.5V8H11.4688L11.1141 10.3125H9.25V15.9028C13.0745 15.3027 16 11.993 16 8Z"
                                            fill="#3F53A5" />
                                    </g>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17"
                                    fill="none">
                                    <path
                                        d="M14.5377 7.19425H14.0007V7.16659H8.00065V9.83325H11.7683C11.2187 11.3856 9.74165 12.4999 8.00065 12.4999C5.79165 12.4999 4.00065 10.7089 4.00065 8.49992C4.00065 6.29092 5.79165 4.49992 8.00065 4.49992C9.02032 4.49992 9.94798 4.88459 10.6543 5.51292L12.54 3.62725C11.3493 2.51759 9.75665 1.83325 8.00065 1.83325C4.31898 1.83325 1.33398 4.81825 1.33398 8.49992C1.33398 12.1816 4.31898 15.1666 8.00065 15.1666C11.6823 15.1666 14.6673 12.1816 14.6673 8.49992C14.6673 8.05292 14.6213 7.61659 14.5377 7.19425Z"
                                        fill="#FFC107" />
                                    <path
                                        d="M2.10156 5.39692L4.2919 7.00325C4.88456 5.53592 6.3199 4.49992 7.99956 4.49992C9.01923 4.49992 9.9469 4.88459 10.6532 5.51292L12.5389 3.62725C11.3482 2.51759 9.75556 1.83325 7.99956 1.83325C5.4389 1.83325 3.21823 3.27892 2.10156 5.39692Z"
                                        fill="#FF3D00" />
                                    <path
                                        d="M7.99945 15.1667C9.72145 15.1667 11.2861 14.5077 12.4691 13.436L10.4058 11.69C9.73645 12.197 8.90445 12.5 7.99945 12.5C6.26545 12.5 4.79312 11.3943 4.23845 9.85132L2.06445 11.5263C3.16779 13.6853 5.40845 15.1667 7.99945 15.1667Z"
                                        fill="#4CAF50" />
                                    <path
                                        d="M14.537 7.19441H14V7.16675H8V9.83341H11.7677C11.5037 10.5791 11.024 11.2221 10.4053 11.6904C10.4057 11.6901 10.406 11.6901 10.4063 11.6897L12.4697 13.4357C12.3237 13.5684 14.6667 11.8334 14.6667 8.50008C14.6667 8.05308 14.6207 7.61675 14.537 7.19441Z"
                                        fill="#1976D2" />
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"
                                    fill="none">
                                    <g>
                                        <path
                                            d="M16 8C16 3.58172 12.4183 0 8 0C3.58172 0 0 3.58172 0 8C0 11.993 2.92547 15.3027 6.75 15.9028V10.3125H4.71875V8H6.75V6.2375C6.75 4.2325 7.94438 3.125 9.77172 3.125C10.6467 3.125 11.5625 3.28125 11.5625 3.28125V5.25H10.5538C9.56 5.25 9.25 5.86672 9.25 6.5V8H11.4688L11.1141 10.3125H9.25V15.9028C13.0745 15.3027 16 11.993 16 8Z"
                                            fill="#3F53A5" />
                                    </g>
                                </svg>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('after_script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.1/dist/sweetalert2.all.min.js"></script>
<script>
    var baseUrl = `{{ route('book.service', ['id' => $serviceData['service_detail']['id']]) }}`;
	var addons = "";
	var pandit = "";
	var lat = "";
	var lng = "";
	var address = "";
	var onlinepuja = "";
	
	$("#loadingadd").hide();
	function checkAddress(){
		if ($.trim($("#address").val())) {
			address = $('#address').val();
			lat = "";
			lng = "";
			if ( $.fn.DataTable.isDataTable('#datatable') ) {
				$("#datatable").DataTable().destroy();
			}
		
			getDatatable();
		}else{
			alert("Please enter Full Address, or use Get Location");
		}
		
	}
	
	document.addEventListener('DOMContentLoaded', (event) => {
			//
			onlinepuja = $('#onlinepuja').val();
			/*if(onlinepuja == "ONLINE"){
				getDatatable();
			}*/
      });
	  
	  function getDatatable(){
		 

            var serviceid = $("#serviceid").val();
			window.renderedDataTable = $('#datatable').DataTable({
					processing: true,
					serverSide: true,
					autoWidth: false,
					responsive: true,
					dom: '<"row align-items-center"><"table-responsive my-3" rt><"row align-items-center" <"col-md-6" l><"col-md-6 mt-md-0 mt-3" p>><"clear">',
					initComplete: function () {
						$("#datatable tbody").addClass('row row-cols-xl-4 row-cols-lg-3 row-cols-sm-2')
					},	
					ajax: {
					  "type"   : "GET",
					  "url"    : '{{ route("provider-puja.data")}}',
					  "data"   : function( d ) {
						d.search = {
						  value: $('.dt-search').val()
						};
						d.filter = {
						  selectedPriceRange: $('#selectedPriceRange').val()
						};
                        d.id= serviceid;
						d.lat=lat;
						d.lng = lng;
						d.address = address;
						d.onlinepuja = onlinepuja;
					  },
					},
					columns: [
						{
							data: 'name',
							name: 'name',
							orderable: true,
						}
					]
					
				});
		}
	  
	  $('#selectedPriceRange').change(function(){
		  
		 // alert(this.val());
		  $("#datatable").DataTable().destroy();
		  getDatatable();
	  });
	  
	   function moreinfo(id){
		$('#panditDetailModal-'+id).modal('show');
	  } 
	  
	  function selectpandit(btn, id){
		var serviceid = $("#serviceid").val();
		pandit = id;
		updateUrlParameter('pid', id);
		const buttons = document.querySelectorAll('.selectpandit');
		buttons.forEach(btn => {
			btn.textContent = "Select Pandit";
			btn.classList.remove('btn-selected');
		});
			
		btn.textContent = "Selected";
		btn.classList.add('btn-selected');
		
	//	$('#continuebook').attr('disabled', 'false');
		
	  }
	  
		$(document).on('click', '#continuebook', function() {
			if(pandit == "")
				alert("Please select PanditJi for Pooja");
		});

	function updateUrlParameter(paramName, paramValue) {
		
		let urlObj = new URL(baseUrl);

		let params = new URLSearchParams(urlObj.search);

		if (params.has(paramName)) {
			params.set(paramName, paramValue);
		} else {
			params.append(paramName, paramValue);
		}

		urlObj.search = params.toString();

		baseUrl=urlObj.toString();
		$('#continuebook').attr('href', baseUrl);
		
	}


    $(document).ready(function() {
        $('.service-addon-checkbox').on('change', function() {
            updateContinueButtonHref();
        });

        function updateContinueButtonHref() {
            var selectedAddonIds = $('.service-addon-checkbox:checked').map(function() {
                return $(this).data('addon-id');
            }).get();

			updateUrlParameter('addons', selectedAddonIds.join(',') );
            
        }
        const baseUrl = document.querySelector('meta[name="baseUrl"]').getAttribute('content');
    $('.save_fav').off('click').on('click', function () {

       const form = $(this).closest('form');

       const serviceId = form.find('.service_id').data('service-id');
       const userId = $('#user_id').val();

       $.ajax({
            url: baseUrl + '/api/save-favourite',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                service_id: serviceId,
                user_id: userId,
            },
            success: function (response) {
               Swal.fire({
               title: 'Done',
               text: response.message,
               icon: 'success',
               iconColor: '#5F60B9'
               }).then((result) => {
                  if (result.isConfirmed) {
                     window.location.reload();
                  }
               })
            },
            error: function (error) {
                console.error('Error:', error);
            }
        });
    });

    $('.delete_fav').off('click').on('click', function () {
       const form = $(this).closest('form');

       const serviceId = form.find('.service_id').data('service-id');
       const userId = $('#user_id').val();

       $.ajax({
            url: baseUrl + '/api/delete-favourite',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                service_id: serviceId,
                user_id: userId,
            },
            success: function (response) {
               Swal.fire({
               title: 'Done',
               text: response.message,
               icon: 'success',
               iconColor: '#5F60B9'
               }).then((result) => {
                  if (result.isConfirmed) {
                     window.location.reload();
                  }
               })
            },
            error: function (error) {
                console.error('Error', error);
            }
        });
    });
    });

    document.addEventListener("DOMContentLoaded", function() {
        var description = document.querySelector('.readmore-text');
        var readmoreBtn = document.querySelector('.readmore-btn');

        if (description.offsetHeight < description.scrollHeight) {
            readmoreBtn.style.display = 'block';
        } else {
            readmoreBtn.style.display = 'none';
        }
    });

	
	async function getCurrentLocation() {
	  

	  $("#loadingadd").show();
	  var googlemapkey = "AIzaSyDXQXyWEymtiC0iQhIsS-Hs8ueHRAZcoQ8";
	  navigator.geolocation.getCurrentPosition(async (position) => {
		try {
		  const currentLatitude = position.coords.latitude;
		  const currentLongitude = position.coords.longitude;

		  const response = await fetch(`https://maps.googleapis.com/maps/api/geocode/json?latlng=${currentLatitude},${currentLongitude}&key=${googlemapkey}`);
		  const data = await response.json();

		  const formattedAddress = data.results[0]?.formatted_address;
			lat = currentLatitude;
			lng = currentLongitude;
			address = formattedAddress;
		  document.getElementById('address').value = formattedAddress;
		  sessionStorage.setItem('address', formattedAddress);
			if ( $.fn.DataTable.isDataTable('#datatable') ) {
			$("#datatable").DataTable().destroy();
		}
		  getDatatable();
	
		  // Uncomment the lines below to store the latitude and longitude in localStorage
		  // localStorage.setItem('location_current_lat', currentLatitude);
		  // localStorage.setItem('location_current_long', currentLongitude);
		} catch (error) {
		  console.error('Error fetching current location:', error);
		} finally {
		  //isLoading = false; // Set isLoading to false after location is fetched
		  $("#loadingadd").hide();
		}
	  }, (error) => {
		console.error('Error getting current position:', error);
		$("#loadingadd").hide();
	  });
	  
	}

   
</script>

@endsection