@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
     <div class="card">
         <div class="card-header">
             Create a new one
             <a href="{{ route('admin.whatyouget.index') }}" class="float-right btn btn-sm btn-primary">Manage</a>
         </div>
         <div class="card-body">
             <form action="{{ route('admin.whatyouget.store') }}" method="POST" enctype="multipart/form-data">
                 @csrf

                 <div>
                     <label for="title">Title <span class="text-danger">*</span></label>
                     <input type="text" name="title" value="{{ $whatYouGet->title ?? old('title') }}" placeholder="Enter title" class="form-control @error('title') is-invalid @enderror" id="title">
                     <div>
                         @error('title')
                             <span class="text-danger">
                                 <small>{{ $message }}</small>
                             </span>
                         @enderror
                     </div>
                 </div>

                 <div>
                    <label for="short_description">Short Description <span class="text-danger">*</span></label>
                    <input type="text" name="short_description" value="{{ $whatYouGet->short_description ?? old('short_description') }}" placeholder="Enter Short Description" class="form-control @error('short_description') is-invalid @enderror" id="short_description">
                    <div>
                        @error('short_description')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>
                </div>
                
                 <div>
                     <label for="logo">Logo <span class="text-danger">*</span></label>
                     <input type="file" name="logo" value="{{ old('logo') }}" class="form-control @error('logo') is-invalid @enderror" id="logo" accept=".png,.jpg,.jpeg,.webp,.svg">
                     @if(!empty($whatYouGet) && !empty($whatYouGet->logo))
                        <img src="{{ asset($whatYouGet->logo) }}" class="logo-img" />
                    @else
                        <img src="{{ asset(\App\Constants\Constants::DEFAULT_IMAGE_PATH) }}" class="logo-img" />
                     @endif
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
                     <a href="{{ route('admin.whatyouget.index') }}" class="btn btn-sm btn-danger mt-3">Cancel</a>
                 </div>
             </form>
         </div>
     </div>
 </div>
@endsection