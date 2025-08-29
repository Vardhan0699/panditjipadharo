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
                            <h5 class="font-weight-bold">{{ $pageTitle ?? trans('Pooja Request') }}</h5>
                            <a href="{{route('poojarequest_create')}}"
                                class="float-right mr-1 btn btn-sm btn-primary"><i class="fa fa-plus-circle"></i>
                                {{ trans('messages.add_form_title', ['form' => trans('Pooja Request')]) }}</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row justify-content-between">
                <div>
                    <div class="col-md-12">
                        <form action="{{ route('booking.bulk-action') }}" id="quick-action-form"
                            class="form-disabled d-flex gap-3 align-items-center">
                            @csrf
                            <select name="action_type" class="form-control select2" id="quick-action-type"
                                style="width:100%" disabled>
                                <option value="">{{__('messages.no_action')}}</option>
                                <option value="delete">{{__('messages.delete')}}</option>
                                <option value="restore">{{__('messages.restore')}}</option>
                                <option value="permanently-delete">{{__('messages.permanent_dlt')}}</option>
                            </select>

                            <button id="quick-action-apply" class="btn btn-primary" data-ajax="true"
                                data--submit="{{ route('booking.bulk-action') }}" data-datatable="reload"
                                data-confirmation='true' data-title="{{ __('booking', ['form' => __('booking')]) }}"
                                title="{{ __('booking', ['form' => __('booking')]) }}"
                                data-message='{{ __("Do you want to perform this action?") }}'
                                disabled>{{__('messages.apply')}}</button>
                    </div>
                </div>

                <div class="d-flex justify-content-end">

                    <div class="input-group ml-2">
                        <span class="input-group-text" id="addon-wrapping"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control dt-search" placeholder="Search..." aria-label="Search"
                            aria-describedby="addon-wrapping" aria-controls="dataTableBuilder">
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="datatable" class="table table-striped border"><br>
                        <thead class="thead-blue">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($poojas as $pooja)
                                <tr>
                                    <td>{{$pooja->id}}</td>
                                    <td>{{$pooja->name}}</td>
                                    <td>{{$pooja->status}}</td>
                                    <td>
                                        @if(auth()->user()->user_type == 'admin')
                                            <a href="{{route('poojarequest_approve', $pooja->id)}}"
                                                class="btn btn-success">Accept</a>
                                            <a href="{{route('poojarequest_decline', $pooja->id)}}"
                                                class="btn btn-warning">Decline</a>
                                        @elseif(auth()->user()->user_type == 'provider')
                                            <a href="{{route('poojarequest_destory', $pooja->id)}}"
                                                class="btn btn-danger">Delete</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-master-layout>