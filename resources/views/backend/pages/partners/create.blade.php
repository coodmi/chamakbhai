@extends('backend.master')
@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Create new partner
                <a href="{{ route('admin.partner.index') }}" class="float-right btn btn-sm btn-primary">Show Data</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.partner.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label for="image">Image</label>
                    <div class="d-flex align-items-center mb-2" style="gap:0.6rem">
                        <input type="file" name="logo[]" class="flex-grow-1 form-control border-bottom" id="image">
                        <span>
                            <img src="" alt="" class="rounded" value="{{ old('logo') }}" id="image_preview" accept=".jpg,.png,.jpeg,.webp,.svg" style="height: 45px;object-fit: cover;">
                        </span>
                        <span><button type="button" id="add" class="btn btn-sm btn-primary"><i class="fa fa-plus"></i></button></span>
                    </div>
                    <div>
                        @error('logo')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>
                    <div id="dynamic-container">
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary mt-3">Submit</button>
                </form>
            </div>
        </div>
    </div>
    @push('script')
    <script>
        $(document).ready(function() {
            function handleImagePreview(input) {
                var file = input.files[0];
                var reader = new FileReader();
                var $preview = $(input).siblings('span').find('img');

                if (file) {
                    reader.onload = function(e) {
                        $preview.attr('src', e.target.result);
                    };
                    reader.readAsDataURL(file);
                } else {
                    $preview.attr('src', '');
                }
            }

            $('#image').change(function() {
                handleImagePreview(this);
            });

            $('#add').click(function() {
                var newDiv = $('<div class="d-flex align-items-center mt-2" style="gap:0.6rem"></div>');
                newDiv.append('<input type="file" name="logo[]" class="flex-grow-1 form-control border-bottom">');
                newDiv.append('<span><img src="" alt="" class="rounded" accept=".jpg,.png,.jpeg,.webp,.svg" style="height: 45px;object-fit: cover;"></span>');
                newDiv.append('<button type="button" class="remove btn btn-sm btn-danger"><i class="fa fa-minus"></i></button>');

                $('#dynamic-container').append(newDiv);
            });

            $('#dynamic-container').on('click', '.remove', function() {
                $(this).parent().remove();
            });

            $('#dynamic-container').on('change', 'input[type="file"]', function() {
                handleImagePreview(this);
            });
        });
    </script>
    @endpush
@endsection