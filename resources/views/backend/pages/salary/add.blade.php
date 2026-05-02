@extends('backend.master')

@section('content')
    <div class="container-fluid overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Create a new salary range
                <a href="{{ route('admin.salary.index') }}" class="float-right btn btn-sm btn-primary">Manage</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.salary.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label for="from">From <span class="text-danger">*</span></label>
                        <input type="number" name="from" class="form-control @error('from') is-invalid @enderror"
                            id="from">
                        <div>
                            @error('from')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="to">To <span class="text-danger">*</span></label>
                        <input type="number" name="to" class="form-control @error('to') is-invalid @enderror"
                            id="to">
                        <div>
                            @error('to')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="frequency">Frequency <span class="text-danger">*</span></label>
                        <select name="frequency" class="form-control @error('frequency') is-invalid @enderror"
                            id="frequency">
                            <option value="" disabled selected>Select frequency</option>
                            <option value="monthly">Monthly</option>
                            <option value="yearly">Yearly</option>
                        </select>
                        <div>
                            @error('frequency')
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
