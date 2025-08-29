<x-master-layout>
    <div class="container-fluid">
		<div class="row">
			<div class="col-lg-12">
				<div class="card card-block card-stretch">
					<div class="card-body">
					
						@if($payment->payment_status != 'paid')
							<h3>Onboarding Fees</h3>
								
							@if($payment->payment_status != 'pending')
								<span  class="text-danger"> **kindly pay your onboarding fees first**</span>
							@endif
							<div class="col-sm-12" style="display:flex;justify-content:space-around;padding-top:50px">
								<div class="col-lg-6">
									<div class="card card-block card-stretch">
										<div class="card-body ">
											<h4>What are Onboarding Fees?</h4>
											<p>Onboarding fees are one-time charges associated with the initial
											setup and integration of new clients or members into our services.
											These fees cover administrative costs, account setup, and any necessary
											training or resources provided during the onboarding process.</p>

										</div> 
									</div>
								</div>
								<div class="col-lg-6">
									<div class="card card-block card-stretch">
										<div class="card-body ">
											@if($payment->payment_status == 'pending')
												<span  class="text-danger"> **Kindly wait for the admin to confirm your payment**</span>
											@else
												<h4>Receipt:</h4>
												<div class="card card-block card-stretch">
													<div class="card-body">
														@if($user_type == 'provider')
															<p>Amount: {{$onboarding->value}} <span>&#8377;</span></p>
															<div class="payment-options">
																<h5>Select Payment Method:</h5>
																
																<div class="pt-2">
																	<form action="{{route('subscription.store')}}" method="post">
																		@csrf
																		<input type="hidden" name="total_amount" id="total_amount" value="{{$onboarding->value}}">
																		@foreach($paymentMethod as $payment)
																		<label>
																				<input type="radio" name="payment_type" id="payment_type{{$payment->type}}" value="{{$payment->type}}">
																				{{$payment->title}}
																			</label><br>
																	
																
																		<div class="payment-details{{$payment->type}} mt-3" id="payment-details{{$payment->type}}" style="display: none;">
																			<!-- Initially hidden payment details -->
																			
																		<div class="{{$payment->type}}payment" id="{{$payment->type}}payment" >
																				@if($payment->type != 'phonepe')
																					{{$payment->value}}
																					
																					@if ($payment->type == 'upi')
																						<a href="upi://pay?pa={{$payment->value}}&am={{$onboarding->value}}&cu=INR" class="btn btn-primary " > OPEN UPI APP </a>
																					@endif
																				@endif
																			</div>
																		</div>
																		@endforeach
																		<div class="form-group">
																			<label for="txn_id" class="col-sm-6 form-control-label">Transaction Id:</label>
																			<div class="col-sm-12">
																				<input type="text" class="form-control" id="txn_id" name="txn_id" value="">

																				<button class="btn btn-primary " type="submit">Submit</button>
																			
																			</div>
																		</div>
																	</form>
																</div>
															</div>
														@elseif($user_type == 'panda')
															<div class="pt-2">
																<form action="{{route('storeSubscrip.store')}}" method="post">
																	@csrf
																	<p>Amount: <s>{{$onboarding_panda->value}}</s><span>&#8377;</span> </p>
																	<p>Amount: 0 <span>&#8377;</span> </p>

																	<div class="col-sm-12">

																		<button class="btn btn-primary " type="submit">Submit</button>
																			
																	</div>
																</form>
															</div>
														@endif
													</div>
												</div>
											@endif 
										</div>
									</div>
								</div>
							</div>
						@endif
					</div>
				</div>	
			</div>
		</div>
	</div>
    
@section('bottom_script')
<script>

	$(document).ready(function() {
		$('#payment_typeupi').on('click', function(){
			$('#payment-detailsupi').show();
			$('#upipayment').show();
			$('#bankpayment').hide();
		});
		$('#payment_typebank').on('click', function(){
			$('#payment-detailsbank').show();
			$('#bankpayment').show();
			$('#upipayment').hide();
		});
		
	});
</script>
@endsection
</x-master-layout>