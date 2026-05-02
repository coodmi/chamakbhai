@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Edit skill
                <a href="{{ route('admin.skill.index') }}" class="float-right btn btn-sm btn-primary">Manage</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.skill.update', $skill->id) }}" method="POST">
                    @csrf
                    <div>
                        <label for="name">Skill <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ $skill->name ?? old('name') }}"
                            class="form-control @error('name') is-invalid @enderror" id="name">
                        <div>
                            @error('name')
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
