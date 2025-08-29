<x-master-layout>
    <!-- {{ Form::open(['route' => ['provider.destroy', $providerdata->id], 'method' => 'delete','data--submit'=>'provider'.$providerdata->id]) }}
    {{ Form::close() }}-->
    <div class="container-fluid">
        @include('partials._provider')
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-block card-stretch">
                    <div class="card-body p-0">
                        <div class="d-flex justify-content-between align-items-center p-3 flex-wrap gap-3">
                            <h5 class="font-weight-bold">{{ $pageTitle ?? trans('messages.list') }}</h5>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="float-right ">
                <div class="d-flex justify-content-end">


                </div>
            </div>
            <form action="{{ route('savepuja') }}" method="POST">
                @csrf

                 <div class="card">
                        <div class="card-body">
                            <div class="container">
                                @foreach($service_data->chunk(2) as $serviceChunk)
                                <div class="row">
                                    @foreach($serviceChunk as $service)
                                    
                                    @php
                                        $pref=$preference->firstWhere('service_id',$service->id);
                                        $ischecked=$pref && $pref->status === 1;
                                        $pprice = $pref ? $pref->price : '';
                                    
                                    @endphp
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group d-flex justify-content-between align-items-center">
                                            <label for="pselect-{{ $service->id }}" class="mb-0">{{ $service->name }}</label>
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" id="pselect-{{ $service->id }}" name="pselect[{{$service->id}}][selected]" value="1" @if($ischecked == 1) ? checked : '' @endif />
                                                <label class="custom-control-label" for="pselect-{{ $service->id }}"></label>
                                                <label for="price-{{ $service->id }}">Price</label>
                                                <input id="price-{{ $service->id }}" name="pselect[{{$service->id}}][price]" value="{{$pprice}}" />
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="d-flex justify-content-end p-3">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </form>
</x-master-layout>