@if (@isset($courseLists))

    @foreach ($courseLists as $course)
        <label class="course-item">
            <input type="checkbox" name="selected_courses_id[]" value="{{ $course->course_id }}"
                {{ $course->status == 1 ? 'checked' : '' }} class="course-checkbox">
            <div class="course-info">
                <span class="course-title">{{ $course->course_name }}</span>
                <span class="course-desc">{{ $course->category_name }}</span>
            </div>
        </label>
    @endforeach
@endif
