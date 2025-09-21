<div class="container">
    <h2>Google Calendar Events</h2>
    <ul class="list-group">
        @foreach($events as $event)
            @php
                $start = \Carbon\Carbon::parse($event->start->dateTime ?? $event->start->date);
                $now = \Carbon\Carbon::now();
            @endphp
            <li class="list-group-item">
                <strong>{{ $event->summary }}</strong> <br>
                Date: {{ $start->format('d M Y, h:i A') }} <br>
                Status:
                @if($start->isPast())
                    <span class="badge bg-danger">Past</span>
                @elseif($start->isToday())
                    <span class="badge bg-success">Ongoing</span>
                @else
                    <span class="badge bg-primary">Upcoming</span>
                @endif
            </li>
        @endforeach
    </ul>
</div>