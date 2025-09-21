<?php

namespace App\Http\Controllers\AdminPanelController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MetaAndSchemaPanelController extends Controller
{
    public function metaDetailsPage()
    {
        return view('panels.adminPanel.panelPages.metaDetailPanel');
    }

    public function fetchMetaDetails()
    {

        try {

            $metaDetails = DB::table('metaDetails')->first();

            if ($metaDetails) {
                return response()->json(['status' => 201, 'data' => $metaDetails]);
            } else {
                return response()->json(['status' => 401, 'error' => 'No data found']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 401, 'error' => $e->getMessage()]);
        }
    }

    public function updateMetaDetails(Request $request)
    {

        $updateMetaDetail['metaTitleHome'] = $request->metaTitleHome;
        $updateMetaDetail['metaDescHome'] = $request->metaDescHome;
        $updateMetaDetail['metaKeywordsHome'] = $request->metaKeywordsHome;
        $updateMetaDetail['metaTitleAbout'] = $request->metaTitleAbout;
        $updateMetaDetail['metaDescAbout'] = $request->metaDescAbout;
        $updateMetaDetail['metaKeywordsAbout'] = $request->metaKeywordsAbout;
        $updateMetaDetail['metaTitleUpCommingEvent'] = $request->metaTitleUpCommingEvent;
        $updateMetaDetail['metaDescUpCommingEvent'] = $request->metaDescUpCommingEvent;
        $updateMetaDetail['metaKeywordsUpCommingEvent'] = $request->metaKeywordsUpCommingEvent;
        $updateMetaDetail['metaTitlePastEvents'] = $request->metaTitlePastEvents;
        $updateMetaDetail['metaDescPastEvents'] = $request->metaDescPastEvents;
        $updateMetaDetail['metaKeywordsPastEvents'] = $request->metaKeywordsPastEvents;
        $updateMetaDetail['metaTitleBlog'] = $request->metaTitleBlog;
        $updateMetaDetail['metaDescBlog'] = $request->metaDescBlog;
        $updateMetaDetail['metaKeywordsBlog'] = $request->metaKeywordsBlog;
        $updateMetaDetail['metaTitleContact'] = $request->metaTitleContact;
        $updateMetaDetail['metaDescContact'] = $request->metaDescContact;
        $updateMetaDetail['metaKeywordsContact'] = $request->metaKeywordsContact;

        try {

            $metaDataUpdate = DB::table('metaDetails')->update($updateMetaDetail);

            if ($metaDataUpdate) {
                return redirect()->back()->with('success', 'Meta Details Updated Successfully');
            } else {
                return redirect()->back()->with('error', 'Meta Details Not Updated');
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 401, 'error' => $e->getMessage()]);
        }
    }

    // public function schemaDetailsPage()
    // {
    //     return view('adminPanel.panelPages.schemaDetailsPanel');
    // }

    // public function fetchSchemaDetails()
    // {

    //     try {

    //         $schemaDetails = DB::table('schemaDetails')->first();

    //         if ($schemaDetails) {
    //             return response()->json(['status' => 201, 'data' => $schemaDetails]);
    //         } else {
    //             return response()->json(['status' => 401, 'error' => 'No data found']);
    //         }
    //     } catch (\Exception $e) {
    //         return response()->json(['status' => 401, 'error' => $e->getMessage()]);
    //     }
    // }

    // public function updateSchemaDetails(Request $request)
    // {
        
    //     $updateSchemaDetail['schemaHomePage'] = $request->schemaHomePage;
    //     $updateSchemaDetail['schemaDetailsAboutPage'] = $request->schemaDetailsAboutPage;
    //     $updateSchemaDetail['schemaDetailsUpCommingPage'] = $request->schemaDetailsUpCommingPage;
    //     $updateSchemaDetail['schemaDetailsPastEventsPage'] = $request->schemaDetailsPastEventsPage;
    //     $updateSchemaDetail['schemaDetailsBlogsPage'] = $request->schemaDetailsBlogsPage;
    //     $updateSchemaDetail['schemaDetailsContactPage'] = $request->schemaDetailsContactPage;
        
    //     try {

    //         $schemaDataUpdate = DB::table('schemaDetails')->update($updateSchemaDetail);

    //         if ($schemaDataUpdate) {
    //             return redirect()->back()->with('success', 'Schema Details Updated Successfully');
    //         } else {
    //             return redirect()->back()->with('error', 'Schema Details Not Updated');
    //         }
    //     } catch (\Exception $e) {
    //         \Log::error('Schema Update Error: ' . $e->getMessage());
    //         return redirect()->back()->with('error', 'An unexpected error occurred.');
    //     }
    // }
}
