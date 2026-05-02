@extends('frontend.userPanel.student.studentMaster')

@section('title')
    Tutor details
@endsection

@section('userContent')

    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <strong>Tutor details of {{ $tutor->title }} course</strong>
            </div>
            <div class="card-body">
                <div class="text-center mb-2">
                    <img src="{{ $tutor->trainer->avatar }}" alt="Tutor image" style="border: 2px solid gray">
                    <br /><strong>{{ $tutor->trainer->first_name }} {{ $tutor->trainer->last_name }}</strong>
                </div>
                <p><strong>Qualification : </strong>{{ $tutor->trainer->qualification }}</p>
                <p><strong>Email : </strong>{{ $tutor->trainer->email }}</p>
                <p><strong>Phone : </strong>{{ $tutor->trainer->phone }}</p>
                <p><strong>Address : </strong>{{ $tutor->trainer->address }}</p>
                <p><strong>Country : </strong>{{ $tutor->trainer->country }}</p>
                <h4 class="my-2"><strong>Your supporting tutor</strong></h4>
                <p><strong>Name : </strong>{{ $tutor->support_instructor }}</p>
                <p><strong>Qualification : </strong>{{ $tutor->support_instructor_qualification }}</p>
            </div>
        </div>
    </div>
@endsection