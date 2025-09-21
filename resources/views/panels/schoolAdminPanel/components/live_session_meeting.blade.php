<style>
    #live_session_card {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        max-width: 500px;
        background: white;
        margin: 20px 0;
    }

    .live_session_date_box {
        background: #eceff4;
        padding: 10px;
        border-radius: 8px;
        text-align: center;
        min-width: 50px;
    }

    .live_session_date_box span {
        display: block;
        font-size: 14px;
        color: gray;
    }

    .live_session_date_box strong {
        font-size: 18px;
    }

    .live_session_details {
        flex-grow: 1;
    }

    .live_session_title {
        font-size: 16px;
        font-weight: bold;
        text-align: start;
    }

    .live_session_host {
        font-size: 12px;
        color: gray;
        margin: 3px 0;
        text-align: start;
    }

    .live_session_time {
        font-size: 12px;
        color: gray;
        display: flex;
        align-items: center;
        gap: 8px;
        text-align: start;
    }

    .live_session_time span {
        display: flex;
        align-items: center;
    }

    .live_session_attendees {
        display: flex;
        align-items: center;
        font-size: 12px;
        color: gray;
    }

    .live_session_dots_menu {
        cursor: pointer;
        padding: 10px;
    }

    .live_session_dots_menu:hover {
        background-color: #f1f1f1;
        border-radius: 10%;
        padding: 10px;
    }

    @media (max-width: 400px) {
        #live_session_card {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    .start_button {
        background-color: #0d1117;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .start_button:hover {
        background-color: #161b22;
    }

    .session-meeting-anchor {
        color: white !important;
    }
</style>

<div class="row">
    <div class="col-md-6">
        Calendar
        @include('panels.schoolAdminPanel.components.googleCalender')
    </div>
    <div class="col-md-6">
        <button id="btn-schedule-session" class="unique-btn unique-btn-schedule" data-toggle="modal"
            data-target="#addscheduleSessions">
            <i class="fas fa-calendar-alt"></i>
        </button>
        @foreach ($SessionsMeetingLists as $meetLinks)
            <div id="live_session_card">
                <div class="live_session_date_box">
                    <span>{{ date('M', (int) $meetLinks->cs_start_time) }}</span>
                    <strong>{{ date('d', (int) $meetLinks->cs_start_time) }}</strong>
                </div>
                <div class="live_session_details">
                    <div class="live_session_title">{{ $meetLinks->cs_name }}</div>
                    <div class="live_session_host"><span>{{ date('M, h:i a', (int) $meetLinks->cs_start_time) }}</span>
                    </div>
                    <div class="live_session_time">
                        <span>{{ $meetLinks->cs_duration }}</span>
                        <span>&bull;</span>
                        <span class="live_session_attendees">0</span>
                    </div>
                </div>
                <button class="start_button"><a class="session-meeting-anchor"
                        href="{{ $meetLinks->cs_google_meet_link }}" target="_blank"><i class="fas fa-video"></i>
                        Start</a></button>
                <div class="live_session_dots_menu" id="pickTheSessionDetails"
                    data-session-meetId="{{ $meetLinks->cs_id }}" data-session-meetName="{{ $meetLinks->cs_name }}"
                    data-session-meetDate="{{ $meetLinks->cs_start_time }}">
                    <div class="dropdown d-inline-block">&#8226;&#8226;&#8226;
                        <div class="dropdown-menu dropdown-menu-right">
                            {{-- <button type="button" class="dropdown-item" data-toggle="modal"
                                data-target="#editscheduleSessions">
                                <i class="fa-solid fa-pen dropdown_fa_icons"></i> Edit
                            </button> --}}
                            <form
                                action="{{ route('school.coursesManageSessionsStatusToDeleteSession', $meetLinks->cs_id) }}"
                                method="POST">
                                @csrf
                                <input type="hidden" name="status_delete" value="4">
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fa-solid fa-trash dropdown_fa_icons"></i> Delete
                                </button>
                            </form>

                            <form
                                action="{{ route('school.coursesManageSessionsStatusToDeleteSession', $meetLinks->cs_id) }}"
                                method="POST">
                                @csrf
                                <input type="hidden" name="status_delete" value="3">
                                <button type="submit" class="dropdown-item text-secondary">
                                    <i class="fa-solid fa-times-circle dropdown_fa_icons"></i> Cancel session
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
