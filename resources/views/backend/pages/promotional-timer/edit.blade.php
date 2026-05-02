@extends('backend.master')

@section('content')
<div class="container-fluid overflow-auto pt-2">
    <div class="card">
        <div class="card-header">
            Edit Promotional Timer
            <a href="{{ route('admin.promotional-timer.index') }}" class="float-right btn btn-sm btn-secondary">Back to List</a>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.promotional-timer.update', $promotionalTimer) }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="title">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $promotionalTimer->title) }}" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="is_active">Status</label>
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" {{ old('is_active', $promotionalTimer->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="promo_text">Promotional Text <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="promo_text" name="promo_text" rows="3" required>{{ old('promo_text', $promotionalTimer->promo_text) }}</textarea>
                    <small class="form-text text-muted">This text will be displayed in the countdown banner.</small>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="end_time">End Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" id="end_time" name="end_time" value="{{ old('end_time', $promotionalTimer->end_time->format('Y-m-d\TH:i')) }}" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Start Time</label>
                            <input type="text" class="form-control" value="{{ $promotionalTimer->start_time->format('M d, Y H:i') }}" readonly>
                            <small class="form-text text-muted">Timer started when it was created. Cannot be modified.</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="variant">Timer Variant <span class="text-danger">*</span></label>
                            <select class="form-control" id="variant" name="variant" required>
                                @foreach(\App\Models\PromotionalTimer::getVariantOptions() as $value => $label)
                                    <option value="{{ $value }}" {{ old('variant', $promotionalTimer->variant) == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Choose the visual style for your countdown timer.</small>


                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="background_color">Background Color</label>
                            <input type="color" class="form-control" id="background_color" name="background_color" value="{{ old('background_color', $promotionalTimer->background_color) }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="text_color">Text Color</label>
                            <input type="color" class="form-control" id="text_color" name="text_color" value="{{ old('text_color', $promotionalTimer->text_color) }}">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Update Timer</button>
                    <a href="{{ route('admin.promotional-timer.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set minimum end time to current time
    const now = new Date();
    const currentDateTime = now.toISOString().slice(0, 16);
    document.getElementById('end_time').min = currentDateTime;


});
</script>
@endsection
