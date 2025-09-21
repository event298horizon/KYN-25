<?php

namespace App\Http\Controllers;

use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Google\Service\Calendar\EventDateTime;
use Google\Service\Calendar\ConferenceData;
use Google\Service\Calendar\ConferenceSolutionKey;
use Google\Service\Calendar\CreateConferenceRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

use Illuminate\Http\Request;

use Session;

class MeetingController extends Controller
{

    private function getClient()
    {
        $client = new Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        $client->addScope(Calendar::CALENDAR_READONLY);
        $client->setAccessType('offline');
        $client->setPrompt('select_account consent');

        return $client;
    }

    // Redirect to Google OAuth
    public function redirectToGoogle()
    {
        $client = $this->getClient();
        return redirect()->away($client->createAuthUrl());
    }

    // Handle Google OAuth Callback
    public function handleGoogleCallback(Request $request)
    {
        $client = $this->getClient();
        $token = $client->fetchAccessTokenWithAuthCode($request->input('code'));
        Session::put('google_token', $token);

        return $this->getMeet();
    }

    // Fetch and Display Calendar Events
    // public function listEvents()
    // {
    //     $client = $this->getClient();
    //     if (!Session::has('google_token')) {
    //         return redirect('/google/auth');
    //     }

    //     $client->setAccessToken(Session::get('google_token'));
    //     $service = new Calendar($client);

    //     $calendarId = 'primary';
    //     $events = $service->events->listEvents($calendarId, [
    //         'orderBy' => 'startTime',
    //         'singleEvents' => true,
    //         'timeMin' => date('c'),
    //     ]);

    //     return view('calendar', ['events' => $events->getItems()]);
    // }

    public function getMeet()
    {

        $client = $this->getClient();
        if (!Session::has('google_token')) {
            return $this->redirectToGoogle();
        }

        $accessToken = session('google_token');

        // dd($accessToken);
        if (!$accessToken) {
            return response()->json(['error' => 'User not authenticated with Google.'], 401);
        }
        // Load Google Client
        $client->setAccessToken($accessToken);
        $client->setApplicationName("Laravel Google Calendar");
        $client->addScope(Calendar::CALENDAR_EVENTS);
        $client->addScope(Calendar::CALENDAR);

        // Initialize Google Calendar Service
        $service = new Calendar($client);

        // Retrieve events from the primary calendar
        $calendarId = 'primary';
        $events = $service->events->listEvents($calendarId);

        // Get the list of events
        $events = $events->getItems();

        return $events;
        // return view('panels.schoolAdminPanel.components.googleCalender',compact('events'));

        // // Extract the event details
        // $meetings = []; 
        // foreach ($eventList as $event) {
        //     $meetings[] = [
        //         'id' => $event->getId(),
        //         'summary' => $event->getSummary(),
        //         'description' => $event->getDescription(),
        //         'start_time' => $event->getStart()->getDateTime(),
        //         'end_time' => $event->getEnd()->getDateTime(),
        //         'meet_link' => $event->getHangoutLink(),
        //     ];
        // }

        // return response()->json($meetings);
    }
    public function scheduleMeet(Request $request)
    {
        // try {
            // Validate Request Input
            $request->validate([
                'cs_start_time' => 'required', // Ensure correct format
                'cs_duration' => 'required', // Duration in minutes\
                'cs_name' => 'required', // Client Session Name
            ]);

            // Get the stored access token
            $accessToken = session('google_token');
            // dd($accessToken);
            if (!$accessToken) {
                return response()->json(['error' => 'User not authenticated with Google.'], 401);
            }


            // Convert cs_start_time to RFC3339 format
            $startTime = Carbon::parse($request->cs_start_time)->toRfc3339String() ?? '';
            $endTime = Carbon::parse($request->cs_start_time)->addMinutes($request->cs_duration)->toRfc3339String() ?? '';
            $sessionName = $request->cs_name;

            // Load Google Client
            $client = new Client();
            $client->setAccessToken($accessToken);
            $client->setApplicationName("Laravel Google Calendar");
            $client->addScope(Calendar::CALENDAR_EVENTS);
            $client->addScope(Calendar::CALENDAR);

            // Initialize Google Calendar Service
            $service = new Calendar($client);

            // Define Event Details
            $event = new Event([
                'summary' => $sessionName,
                'description' => 'Discussion on Laravel Google API integration.',
                'start' => [
                    'dateTime' => $startTime,
                    'timeZone' => 'Asia/Kolkata',
                ],
                'end' => [
                    'dateTime' => $endTime,
                    'timeZone' => 'Asia/Kolkata',
                ],
                'conferenceDataVersion' => 1,
            ]);

            // Add Google Meet Conference
            $conferenceRequest = new CreateConferenceRequest();
            $conferenceRequest->setRequestId(uniqid());

            $conferenceSolutionKey = new ConferenceSolutionKey();
            $conferenceSolutionKey->setType('hangoutsMeet');

            $conferenceRequest->setConferenceSolutionKey($conferenceSolutionKey);

            $conferenceData = new ConferenceData();
            $conferenceData->setCreateRequest($conferenceRequest);
            $event->setConferenceData($conferenceData);


            try {

                // Insert Event into Google Calendar
                $calendarId = 'primary';

                // dd($service);
                $event = $service->events->insert($calendarId, $event, ['conferenceDataVersion' => 1]);
            } catch (\Google\Service\Exception $e) {    
               
                if ($e->getCode() == 401) {
                   
                    $this->refreshGoogleToken();
                   
                    $client->setAccessToken(session('google_token'));
                   
                    $event = $service->events->insert($calendarId, $event, ['conferenceDataVersion' => 1]);
                } else {
                    return response()->json(['error' => $e->getMessage()], $e->getCode());
                }
            }

            // Get Google Meet Link
            $meetLink = $event->getHangoutLink() ?? 'No Meet Link';

            return response()->json([
                'message' => 'Meeting scheduled successfully!',
                'meet_link' => $meetLink,
            ]);
        // } catch (Exception $e) {
        //     return response()->json(['error' => 'Failed to schedule meeting.', 'message' => $e->getMessage()], 500);
        // }
    }


    function refreshGoogleToken()
    {
        $refreshToken = session('google_refresh_token');

        if (!$refreshToken) {
            return response()->json(['error' => 'No refresh token found'], 400);
        }

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => env('GOOGLE_CLIENT_ID'),
            'client_secret' => env('GOOGLE_CLIENT_SECRET'),
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        ]);

        if ($response->successful()) {
            $data = $response->json();

            // Store new token in session
            session([
                'google_token' => $data['access_token'],
                'token_expires_in' => $data['expires_in'],
            ]);

            return response()->json([
                'message' => 'Token refreshed successfully!',
                'new_token' => $data['access_token'],
                'expires_in' => $data['expires_in'],
            ]);
        }

        return response()->json(['error' => 'Failed to refresh token'], 400);
    }
}
