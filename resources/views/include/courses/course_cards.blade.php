@foreach ($courses as $course) 
<div class="col-lg-4 col-sm-6 ">
    @include('include.courses.course_card', ['course' => $course])
</div>
@endforeach
<div class="custom_pagination">{{ $courses->links() }}</div>