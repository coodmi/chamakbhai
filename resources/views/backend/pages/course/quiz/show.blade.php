@extends('backend.master')
@section('content')
    <div class="container-fluid overflow-auto py-2">
        <div class="card">
            <div class="card-header">
                Quiz details information
                <a href="{{ route('admin.quiz.create') }}" class="float-right btn btn-sm btn-primary ml-2">Add new</a>
                <a href="{{ route('admin.quiz.index',$quiz->id) }}" class="float-right btn btn-sm btn-warning">Quizes</a>
            </div>
            <div class="p-3">
                <div class="text-center">
                </div>
            </div>
        </div>
    </div>
@endsection