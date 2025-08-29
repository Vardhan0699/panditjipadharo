<template>
	<div class="booking-list-content">
	  <h5 class="mt-5 mb-0 text-capitalize">{{ $t('landingpage.payment_option') }}</h5>
	  <div class="mt-0">
		<form @submit="formSubmit">
		  <template v-if="!isChildComponentVisible">
			<!-- <input type="hidden" name="_token" :value="csrfToken"> -->
  
			<h6 class="mb-2 mt-3 text-capitalize">{{ $t('messages.payment_method') }}</h6>
			<div class="d-flex align-items-center flex-wrap gap-3">
  
			  <div class="form-check">
				<input class="form-check-input" type="radio" name="payment_method" v-model="payment_method" id='wallet' value='wallet' :checked="payment_method == 'wallet'"/>
  
				<label class="form-check-label h6 fw-normal text-capitalize"
				  for="wallet">{{$t('messages.wallet')}}</label>
			  </div>
			  <div>
				<!-- Render payment options -->
				<div v-for="payment in paymentGatewayList" :key="payment.type">
  
				  <label>
					<input type="radio" class="form-check-input" name="payment_method" v-model="payment_method" :id="payment.type" :value="payment.type" @change="handlePaymentMethodChange(payment.type)">
					{{ payment.title }}
				  </label><br>
  
				  <div :class="'payment-details' + payment.type" v-if="selectedPaymentType === payment.type">
  
					<div :id="payment.type + 'payment'">
					  <div v-show="payment.type !== 'phonepe' && payment_method !== 'wallet'">
						{{ payment.value }}
  
						<a v-if="payment.type === 'upi'" :href="'upi://pay?pa=' + encodeURIComponent(payment.value) + '&am=' + advance_payment_amount.value + '&cu=INR'" class="btn btn-primary">OPEN UPI APP</a>
					  </div>
					</div>
				  </div>
				</div>
			  </div>
			</div>
  
			<div class="form-group" v-if="selectedPaymentType === 'upi' || selectedPaymentType === 'bank'">
			  <label for="txn_id" class="col-sm-6 form-control-label">Transaction Id:</label>
			  <div class="col-sm-12">
				<input type="text" class="form-control" id="txnId" name="txnId" v-model="txnId">
			  </div>
			</div>
			<p>{{ $t('messages.wallet_balance') }}: {{formatCurrencyVue(wallet_amount)}}</p>
			<div class="mt-3">
			  <div class="d-inline-flex align-items-center flex-wrap gap-3">
				<button class="btn btn-primary" type="submit"> <span v-if="IsLoading==1" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> <span v-else>{{ $t('landingpage.Proceed_To_Payment') }}</span></button>
			  </div>
			</div>
		  </template>
		  <component :is="currentComponent" :service="service" :booking_id="booking_id" :discount="discount" :advance_payment_amount="advance_payment_amount" :customer_id="customer_id" :wallet_amount = "wallet_amount" v-if="isChildComponentVisible" />
		</form>
	  </div>
	</div>
  </template>
  
  <script setup>
  import { ref, defineProps, computed, onMounted } from 'vue';
  import * as yup from 'yup'
  import { useField, useForm } from 'vee-validate'
  import { GET_PAYMENT_METHOD, GET_STRIPE_PAYMENT_URL, WALLET_PAYMENT_API, PAYMENT_GATEWAY_LIST, PHONEPE } from '../data/api';
  import Swal from 'sweetalert2';
  import { confirmcancleSwal, confirmcancleWallet } from '../data/utilities';
  import Wallet from '../components/Wallet.vue';
  const props = defineProps(['booking_id', 'customer_id', 'discount', 'total_amount', 'advance_payment_amount', 'wallet_amount','useWallet']);
  
  const paymentGatewayList = ref([]);
  const fetchPaymentGatewayList = async () => {
	try {
	  const response = await fetch(PAYMENT_GATEWAY_LIST);
	  if (response.ok) {
		const responseData = await response.json();
		paymentGatewayList.value = Array.isArray(responseData.data) ? responseData.data : [];
	  } else {
		throw new Error('Failed to fetch payment gateway list');
	  }
	} catch (error) {
	  console.error('Error fetching payment gateway list:', error);
	}
  };
  
  const selectedPaymentType = ref('');
  
  
  onMounted(async () => {
	await fetchPaymentGatewayList();
	setFormData(defaultData());
  });
  
  const isStripeEnabled = computed(() => {
	return Array.isArray(paymentGatewayList.value) && paymentGatewayList.value.some(gateway => gateway.type === 'stripe' && gateway.status === 1);
  });
  
  const IsLoading = ref(0);
  
  const defaultData = () => {
	errorMessages.value = {}
	return {
	  payment_method: 'wallet',
	}
  }
  
  const setFormData = (data) => {
	resetForm({
	  values: {
		payment_method: data.payment_method,
	  }
	})
  }
  
  const validationSchema = yup.object({})
  
  const { handleSubmit, errors, resetForm } = useForm({
	validationSchema
  })
  
  const { value: payment_method } = useField('payment_method')
  const { value: txnId } = useField('txnId')
  
  const errorMessages = ref({})
  
  const formSubmit = handleSubmit(async (values) => {
	values.booking_id = props.booking_id;
	values.customer_id = props.customer_id;
	values.discount = props.discount;
	values.payment_type = values.payment_method;
	values.txn_id = txnId.value; // Correctly map txnId
	values.wallet_amount = props.wallet_amount;
  
	const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  
	if (props.advance_payment_amount != null) {
	  values.total_amount = props.advance_payment_amount;
	  values.type = 'advance_payment';
	  values.payment_status = 'advanced_paid';
	} else {
	  values.total_amount = props.total_amount;
	  values.type = 'full_payment'
	  values.payment_status = 'paid';
	}
	values.total_amount = Number(values.total_amount).toFixed(2);

	if(values.wallet_amount > 0 && values.total_amount < values.wallet_amount){
		if(values.type == 'advance_payment'){
			values.payment_status = 'advanced_paid'; 
		}
	}else{
		if(values.type == 'advance_payment'){
			values.payment_status = 'advanced_paid'; 
		}else{
			values.payment_status = 'paid';
		}
	}
  
	if (values.payment_method == "bank" || values.payment_method == "upi") {
	  const response = await fetch(WALLET_PAYMENT_API, {
		method: 'POST',
		headers: {
		  'Content-Type': 'application/json',
		  'X-CSRF-TOKEN': csrfToken,
		},
		body: JSON.stringify(values),
	  });
	  if (response.ok) {
		IsLoading.value = 0;
  
		const responseData = await response.json();
		Swal.fire({
		  title: 'Done',
		  text: responseData.message,
		  icon: 'success',
		  iconColor: '#5F60B9'
		}).then((result) => {
  
		  if (result.isConfirmed) {
			const baseUrl = document.querySelector('meta[name="baseUrl"]').getAttribute('content');
			window.location.href = baseUrl + '/booking-list';
		  }
  
		});
  
	  } else {
		IsLoading.value = 0;
		Swal.fire({
		  title: 'Error',
		  text: 'Something Went Wrong!',
		  icon: 'error',
		  iconColor: '#5F60B9'
		}).then((result) => {
  
		});
	  }
  
	} else if (values.payment_method == "wallet") {
	  confirmcancleSwal({ title: title, subtitle: subtitle }).then(async (result) => {
		IsLoading.value = 0;
		if (!result.isConfirmed) return;
		IsLoading.value = 1;
  
		const response = await fetch(WALLET_PAYMENT_API, {
		  method: 'POST',
		  headers: {
			'Content-Type': 'application/json',
			'X-CSRF-TOKEN': csrfToken,
		  },
		  body: JSON.stringify(values),
		});
		if (response.ok) {
		  IsLoading.value = 0;
  
		  const responseData = await response.json();
		  Swal.fire({
			title: 'Done',
			text: responseData.message,
			icon: 'success',
			iconColor: '#5F60B9'
		  }).then((result) => {
  
			if (result.isConfirmed) {
			  const baseUrl = document.querySelector('meta[name="baseUrl"]').getAttribute('content');
			  window.location.href = baseUrl + '/booking-list';
			}
  
		  });
  
		} else {
		  IsLoading.value = 0;
		  Swal.fire({
			title: 'Error',
			text: 'Something Went Wrong!',
			icon: 'error',
			iconColor: '#5F60B9'
		  }).then((result) => {
  
		  });
		}
  
	  })
	} else if (values.payment_method == "phonepe") {
	  const url = PHONEPE;
	  const response = await fetch(url,
		{
		  method: 'POST',
		  headers: {
			'Content-Type': 'application/json',
			'X-CSRF-TOKEN': csrfToken,
		  },
		  body: JSON.stringify(values),
		});
  
	  if (response.ok) {
		IsLoading.value = 0;
  
		const responseData = await response.json();
		Swal.fire({
		  title: 'Done',
		  text: responseData.message,
		  icon: 'success',
		  iconColor: '#5F60B9'
		}).then((result) => {
  
		  if (result.isConfirmed) {
			const baseUrl = document.querySelector('meta[name="baseUrl"]').getAttribute('content');
			window.location.href = baseUrl + '/booking-list';
		  }
  
		});
  
	  } else {
		IsLoading.value = 0;
		Swal.fire({
		  title: 'Error',
		  text: 'Something Went Wrong!',
		  icon: 'error',
		  iconColor: '#5F60B9'
		}).then((result) => {
  
		});
	  }
  
	}
  
  });
  
  const Openstripepayment = async (data) => {
  
	const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  
	const res = await fetch(GET_STRIPE_PAYMENT_URL, {
	  method: 'POST',
	  headers: {
		'Content-Type': 'application/json',
		'X-CSRF-TOKEN': csrfToken,
	  },
	  body: JSON.stringify(data),
	});
	if (res.ok) {
  
	  const responseData = await res.json();
  
	  if (responseData.message) {
  
		Swal.fire({
		  title: 'Error',
		  text: responseData.message,
		  icon: 'error',
		  iconColor: '#5F60B9'
		}).then((result) => {
  
		})
	  } else {
		window.location.href = responseData.url;
	  }
  
  
	} else {
  
	  Swal.fire({
		title: 'Error',
		text: 'Something Went Wrong!',
		icon: 'error',
		iconColor: '#5F60B9'
	  }).then((result) => {
  
	  })
	}
  
  
  }
  
  const formatCurrencyVue = (value) => {
  
	if (window.currencyFormat !== undefined) {
	  return window.currencyFormat(value)
	}
	return value
  }
  
  const isChildComponentVisible = ref(false);
  const currentComponent = ref(null);
  
  const showChildComponent = () => {
	currentComponent.value = Wallet;
	isChildComponentVisible.value = true;
  };
  
  const handlePaymentMethodChange = (type) => {
	selectedPaymentType.value = type;
  };
  
  </script>
  