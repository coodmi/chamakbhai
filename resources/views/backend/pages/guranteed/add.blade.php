@extends('backend.master')

@section('content')
<div class="container overflow-auto pt-2">
     <div class="card">
         <div class="card-header">
             Update guranteed
         </div>
         <div class="card-body">
             <form action="{{ route('admin.guaranteed.update') }}" method="POST">
                 @csrf

                 <div>
                    <label for="heading">Heading <span class="text-danger">*</span></label>
                    <input type="text" name="heading" value="{{ $guranteed->heading ?? old('heading') }}" class="form-control @error('heading') is-invalid @enderror" id="heading">
                    <div>
                        @error('heading')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>
                </div>


                 <div>
                     <label for="title">Title <span class="text-danger">*</span></label>
                     <input type="text" name="title" value="{{ $guranteed->title ?? old('title') }}" class="form-control @error('title') is-invalid @enderror" id="title">
                     <div>
                         @error('title')
                             <span class="text-danger">
                                 <small>{{ $message }}</small>
                             </span>
                         @enderror
                     </div>
                 </div>

                 <div>
                    <label for="step_one">Step One <span class="text-danger">*</span></label>
                    <input type="text" name="step_one" value="{{ $guranteed->step_one ?? old('step_one') }}" class="form-control @error('step_one') is-invalid @enderror" id="step_one">
                    <div>
                        @error('step_one')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="step_two">Step Two <span class="text-danger">*</span></label>
                    <input type="text" name="step_two" value="{{ $guranteed->step_two ?? old('step_two') }}" class="form-control @error('step_two') is-invalid @enderror" id="step_two">
                    <div>
                        @error('step_two')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="step_three">Step Three <span class="text-danger">*</span></label>
                    <input type="text" name="step_three" value="{{ $guranteed->step_three ?? old('step_three') }}" class="form-control @error('step_three') is-invalid @enderror" id="step_three">
                    <div>
                        @error('step_three')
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