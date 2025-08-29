<x-master-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-block card-stretch">
                    <div class="card-body p-0">
                        <div class="d-flex justify-content-between align-items-center p-3 flex-wrap gap-3">
                            <h5 class="font-weight-bold">{{ $pageTitle ?? trans('messages.list') }}</h5>
                            
                            <a href="{{ route('samagri_list') }}" class="float-right btn btn-sm btn-primary"><i class="fa fa-angle-double-left"></i> {{ __('messages.back') }}</a>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                    {{ Form::open([ 'method'=>'post','route'=>['samagri.save'],'data-toggle'=>"validator" ] ) }}
                            <div class="row">
                                <div class="form-group col-md-4">
                                    {{ Form::label('name', __('messages.samagri_name',),['class'=>'form-control-label']) }} 
                                    <br />
                                    {{ Form::text('name')}}
                                </div>
                                                           
                            </div>
                        {{ Form::submit( __('messages.save'), ['class'=>'btn btn-md btn-primary float-right']) }}
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
    <script>
        function preview() {
            category_image_preview.src = URL.createObjectURL(event.target.files[0]);
        }
    </script>
</x-master-layout>