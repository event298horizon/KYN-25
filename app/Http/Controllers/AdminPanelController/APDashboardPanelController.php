<?php

namespace App\Http\Controllers\AdminPanelController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class APDashboardPanelController extends Controller
{

    public function adminDashboard()
    {
        return view('panels.adminPanel.panelPages.adminDashboardPanel');
    }

    public function adminEducators()
    {

        $GetEducator = DB::table('educators')->orderByDesc('educator_id', 'desc')->get();
        return view('panels.adminPanel.panelPages.educator', compact('GetEducator'));
    }

    public function adminAddEducator(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'educator_name' => 'required',
                'educator_about' => 'required',
                'educator_email' => 'required',
                'educator_password' => 'nullable',
                'educator_phone' => 'nullable',
                'educator_profile_picture' => 'nullable',
                'educator_twitter_url' => 'nullable',
                'educator_instagram_url' => 'nullable',
                'educator_facebook_url' => 'nullable',
                'educator_linkedin_url' => 'nullable',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->route('admin.educatorsPanel')->with('error', implode(', ', $errors));
            }

            $data['educator_name'] = $request->educator_name;
            $data['educator_about'] = $request->educator_about;
            $data['educator_email'] = $request->educator_email;
            $data['educator_password'] = $request->educator_password ?? '0000';
            $data['educator_phone'] = $request->educator_phone;
            $data['educator_twitter_url'] = $request->educator_twitter_url;
            $data['educator_instagram_url'] = $request->educator_instagram_url;
            $data['educator_facebook_url'] = $request->educator_facebook_url;
            $data['educator_linkedin_url'] = $request->educator_linkedin_url;
            $data['educator_status'] = 0;
            $data['created_at'] = time();

            if ($request->hasFile('educator_profile_picture')) {
                $image = $request->file('educator_profile_picture');
                $imageName = env('APP_URL') . 'assets/panelImagesUpload/Educators/' . $image->getClientOriginalName();
                $image->move(public_path('assets/panelImagesUpload/Educators'), $image->getClientOriginalName());
                $data['educator_profile_picture'] = $imageName;
            }

            DB::table('educators')->insert($data);

            return redirect()->route('admin.educatorsPanel')->with('success', 'Educator added successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.educatorsPanel')->with('error', 'An error occurred while adding educator');
        }
    }

    public function adminFetchEducator($id)
    {
        try {
            $fetchCategory = DB::table('educators')
                ->where('educator_id', $id)
                ->first();

            return response()->json(['status' => 'success', 'data' => $fetchCategory]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateEducator($id, Request $request)
    {
        $dataUpdate['educator_name'] = $request->educator_name;
        $dataUpdate['educator_about'] = $request->educator_about;
        $dataUpdate['educator_email'] = $request->educator_email;
        $dataUpdate['educator_password'] = $request->educator_password;
        $dataUpdate['educator_phone'] = $request->educator_phone;
        $dataUpdate['educator_twitter_url'] = $request->educator_twitter_url;
        $dataUpdate['educator_instagram_url'] = $request->educator_instagram_url;
        $dataUpdate['educator_facebook_url'] = $request->educator_facebook_url;
        $dataUpdate['educator_linkedin_url'] = $request->educator_linkedin_url;
        $dataUpdate['educator_status'] = 0;
        $dataUpdate['updated_at'] = time();

        if ($request->hasFile('educator_profile_picture')) {
            $image = $request->file('educator_profile_picture');
            $imageName = env('APP_URL') . 'assets/panelImagesUpload/Educators/' . $image->getClientOriginalName();
            $image->move(public_path('assets/panelImagesUpload/Educators'), $image->getClientOriginalName());
            $dataUpdate['educator_profile_picture'] = $imageName;
        }

        $UpdateEducator = DB::table('educators')->where('educator_id', $id)->update($dataUpdate);

        if ($UpdateEducator) {
            return redirect()->route('admin.educatorsPanel')->with('success', 'Educator Updated Successfully');
        } else {
            return redirect()->route('admin.educatorsPanel')->with('error', 'Educator Not Updated');
        }
    }

    public function adminUpdateEducatorStatus($id, Request $request)
    {
        $productStatus = $request->productStatus;

        try {
            $updateStatus = DB::table('educators')
                ->where('educator_id', $id)
                ->update(['educator_status' => $productStatus]);

            if ($updateStatus) {
                return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
            } else {
                return response()->json(['status' => 401, 'error' => 'Status Not Updated']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 401, 'error' => 'Exception occurred: ' . $e->getMessage()]);
        }
    }

    public function adminContactList()
    {
        $GetContact = DB::table('contactForm')->orderByDesc('contact_id', 'desc')->get();
        return view('panels.adminPanel.panelPages.contactFormEnquiry', compact('GetContact'));
    }

    public function adminSessions()
    {
        return view('panels.adminPanel.panelPages.sessions');
    }

}
