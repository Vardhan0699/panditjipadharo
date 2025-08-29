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
                        <form action="{{route('store.samagripackage')}}" method="POST">
                        @csrf
                            <div class="container">
                                <label for="packagename"> Package Name:</label><br>
                                <input type="text" id="packagename" name="name" required>
                            </div>
                            <div class="container">
                                <!-- <label for="multiSelect">Select Samagri:</label>
                                <select name="samagri_id[]" id="multiSelect" multiple size="$samagries.length" class="select2js form-group category">
                                    @foreach($samagries as $samagri)
                                       <option value="{{$samagri->id}}">{{$samagri->name}}</option>
                                    @endforeach
                                </select> -->
                                <label for="multiSelect">Select Samagri:</label>
                                <select name="samagri_id[]" id="multiSelect" multiple class="select2js form-control category">
                                    @foreach($samagries as $samagri)
                                        <option value="{{ $samagri->id }}">{{ $samagri->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <br>
                            <div class="container">
                                <label for="amt">Amount:</label><br>
                                <input type="text" id="amt" name="amount">
                            </div>


                       
                    
                        {{ Form::submit( __('messages.save'), ['class'=>'btn btn-md btn-primary float-right']) }}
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