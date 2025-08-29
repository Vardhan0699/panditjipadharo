<x-master-layout>
    <head>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    </head>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-block card-stretch">
                    <div class="card-body p-0">
                        <div class="d-flex justify-content-between align-items-center p-3 flex-wrap gap-3">
                            <h5 class="font-weight-bold">{{ $pageTitle ?? trans('messages.list') }}</h5>
                            @if($auth_user->can('booking add'))
                            <a href="{{ route('booking.create') }}" class="float-right mr-1 btn btn-sm btn-primary"><i class="fa fa-plus-circle"></i> {{ __('messages.add_form_title',['form' => __('messages.booking')  ]) }}</a>
                            @endif
                        </div>
                       
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                    {{ Form::open([ 'method'=>'post','route'=>['samagri.update', $samagri->id],'data-toggle'=>"validator" ] ) }}
                            {{ Form::hidden('id') }}
                            <div class="row">                            
                                <div class="form-group col-md-4">

                                    {{ Form::label('name', __('messages.samagri_name',),['class'=>'form-control-label']) }}
                                    <br />
                                    {{ Form::text('name', $samagri->name,['class'=>"form-control"])}}
                                </div>
                                
                    </div>
                    {{ Form::submit( __('messages.update'), ['class'=>'btn btn-md btn-primary float-right']) }}
                    {{ Form::close() }}
                </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
</x-master-layout>