<x-master-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-block card-stretch">
                    <div class="card-body p-0">
                        <div class="d-flex justify-content-between align-items-center p-3 flex-wrap gap-3">
                            <h5 class="font-weight-bold">{{ $pageTitle ?? trans('Samagri Package') }}</h5>
                            
                            <a href="" class="float-right btn btn-sm btn-primary"><i class="fa fa-angle-double-left"></i> {{ __('messages.back') }}</a>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                    <form method="POST" action="{{ route('updatesamagripackage', $samagriPackage->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name">Name:</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ $samagriPackage->name }}" required>
                        </div>
                        <div class="form-group">
                            <label for="samagri_id">Samagri IDs:</label>
                            <select name="samagri_id[]" id="samagri_id" class="select2js form-control category" multiple required>
                                @foreach($samagries as $samagri)
                                    <option value="{{ $samagri->id }}" {{ in_array($samagri->id, $samagriPackage->samagri_id) ? 'selected' : '' }}>
                                        {{ $samagri->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="amount">Amount:</label>
                            <input type="text" name="amount" id="amount" class="form-control" value="{{ $samagriPackage->amount }}" required>
                        </div>
                        {{ Form::submit( __('messages.update'), ['class'=>'btn btn-md btn-primary float-right']) }}
                        {{ Form::close() }}
                        </form>
                    </div>
                </div>

            </div>
    <script>

            const multiSelect = document.getElementById('multiSelect');
                    const selectedOptions = document.getElementById('selectedOptions');

                    function updateSelectedOptions() {
                        const selectedValues = Array.from(multiSelect.selectedOptions).map(option => option.value);
                        selectedOptions.value = selectedValues.join(', ');
                    }

                    multiSelect.addEventListener('change', updateSelectedOptions);

                    // Initial population if the form is pre-filled
                    updateSelectedOptions();
            
        function preview() {
            category_image_preview.src = URL.createObjectURL(event.target.files[0]);
        }
    </script>
</x-master-layout>