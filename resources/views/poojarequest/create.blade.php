<x-master-layout>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-block card-stretch">
                    <div class="card-body p-0">
                        <div class="d-flex justify-content-between align-items-center p-3 flex-wrap gap-3">
                            <h5 class="font-weight-bold">{{ $pageTitle ?? trans('messages.pooja_request') }}</h5>

                            <a href="{{ route('poojarequest_index') }}" class="float-right btn btn-sm btn-primary"><i
                                    class="fa fa-angle-double-left"></i> {{ __('messages.back') }}</a>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{route('poojarequest_store')}}" method="post">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-4">
                                      <label for="text">Add Pooja Name</label>
                                      <input type="text" name="name" class="form-control" placeholder="Enter Name" aria-describedby="helpId">  
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </form>
                    </div>
                </div>
            </div>
</x-master-layout>