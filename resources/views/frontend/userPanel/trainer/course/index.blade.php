@extends('frontend.userPanel.trainer.trainerMaster')

@section('title')
    Courses
@endsection

@section('userContent')
    <h1 class="content-dashboard-title">
        Courses
    </h1>
    @if (session()->has('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> {{ session()->get('success') }}.
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    @endif
    <div class="row">
        <div id="recent-transactions" class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Courses</h4>
                    <a class="heading-elements-toggle"><i class="la la-ellipsis-v font-medium-3"></i></a>
                    <a class="btn btn-primary" href="{{ route('trainer.course.create') }}">Add Course</a>
                </div>
                <div class="card-content">
                    <!-- Filter buttons -->
                    <div class="ml-2 mb-3">
                        <button class="btn btn-info" onclick="filterCourses('All')">All</button>
                        <button class="btn btn-info" onclick="filterCourses('Live')">Live</button>
                        <button class="btn btn-info" onclick="filterCourses('Recorded')">Recorded</button>
                    </div>
                    <div class="table-responsive">
                        <table id="recent-orders" class="table table-hover table-xl mb-0">
                            <thead>
                                <tr>
                                    <th class="border-top-0">Item No.</th>
                                    <th class="border-top-0">Title</th>
                                    <th class="border-top-0">Start Date</th>
                                    <th class="border-top-0">Batch No.</th>
                                    <th class="border-top-0">Schedule</th>
                                    <th class="border-top-0">Type</th>
                                    <th class="border-top-0">Total Module</th>
                                    <th class="border-top-0">Total Class</th>
                                    <th class="border-top-0">Status</th>
                                    <th class="border-top-0" width="20%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($courses as $course)
                                    <tr class="course-row" data-type="{{ strtolower($course->type) }}">
                                        <td class="text-truncate"><a href="#">{{ $loop->iteration }}</a></td>
                                        <td class="text-truncate"><span>{{ $course->title }}</span></td>
                                        <td class="text-truncate"><span>{{ $course->start_date }}</span></td>
                                        <td class="text-truncate"><span>{{ $course->batch_no }}</span></td>
                                        <td class="text-truncate"><span>{{ $course->schedule }}</span></td>
                                        <td class="text-truncate"><span class="danger">{{ $course->type }}</span></td>
                                        <td class="text-truncate"><span>{{ $course->total_module }}</span></td>
                                        <td class="text-truncate"><span>{{ $course->total_class }}</span></td>
                                        <td class="text-truncate">
                                            @if ($course->is_active == 1)
                                                <a href="{{ route('trainer.course.inactive', $course) }}"
                                                    class="badge badge-success">Active</a>
                                            @else
                                                <a href="{{ route('trainer.course.active', $course) }}"
                                                    class="badge badge-danger">Inactive</a>
                                            @endif
                                        </td>
                                        <td>
                                            <!-- Edit Button -->
                                            <a href="{{ route('trainer.course.edit', $course) }}"
                                                class="btn btn-primary btn-sm">
                                                <i class="la la-pencil"></i>
                                            </a>

                                            <!-- Delete Button -->
                                            <form action="{{ route('trainer.course.destroy', $course) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this course?')">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="pagination-wrapper mt-3">
                {{ $courses->links() }}
            </div>
        </div>
    </div>
    <script>
        function filterCourses(type) {
            const rows = document.querySelectorAll('.course-row');

            rows.forEach(row => {
                const rowType = row.getAttribute('data-type');
                if (type === 'All') {
                    row.style.display = '';
                } else {
                    row.style.display = (rowType === type.toLowerCase()) ? '' : 'none';
                }
            });
        }
    </script>
@endsection
