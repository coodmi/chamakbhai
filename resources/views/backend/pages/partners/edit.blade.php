@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Update partner info
                <a href="{{ route('admin.partner.index') }}" class="float-right btn btn-sm btn-primary">Show Data</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.partner.update',$partner->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mt-2">
                        <label for="logo">partner image</label>
                        <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" value="{{ old('logo', $partner?->logo) }}" id="logo" accept=".png,.jpg,.jpeg,.webp,.svg">
                        <div class="mt-2">
                            <img src="{{ $partner?->logo }}" height="120" class="rounded" alt="partner image" accept=".jpg,.png,.jpeg,.webp,.svg" onerror="this.onerror=null; this.src='{{ asset(\App\Constants\Constants::DEFAULT_IMAGE_PATH) }}';">
                        </div>
                        <div>
                            @error('logo')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-sm btn-primary mt-3">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection