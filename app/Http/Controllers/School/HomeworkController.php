<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Homework;
use App\Models\HomeworkDetail;
use App\Models\HomeworkAttachment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class HomeworkController extends Controller
{
public function storeHomework(Request $request, $client)
{
    changeDB($client);
    // 1. Validation
    $validator = Validator::make($request->all(), [
        'staff_id' => 'required',
        'class_slug' => 'required',
        'subject_slug' => 'required',
        'topics_taught_today' => 'required',
        'submission_date' => 'required',
        'homework_data' => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => 'ERROR', 'errors' => $validator->errors()], 422);
    }

    try {
        $homework = null;

        // STEP 1: Pehle sirf Homework aur Details save karein
        DB::transaction(function () use ($request, &$homework) {
            $homework = Homework::create([
                'staff_id'            => $request->staff_id,
                'class_slug'          => $request->class_slug,
                'section'             => $request->section ?? 'ALL',
                'stream'              => $request->stream ?? 'ALL',
                'side'                => $request->side ?? 'ALL',
                'medium'              => $request->medium ?? 'ALL',
                'subject_slug'        => $request->subject_slug,
                'subject_part'        => $request->subject_part ?? 'THEORY',
                'topics_taught_today' => $request->topics_taught_today,
                'youtube_link'        => $request->youtube_link,
                'submission_date'     => $request->submission_date,
                'session'             => $request->session ?? '2025-2026',
            ]);

            $details = json_decode($request->homework_data, true);
            if (is_array($details)) {
                foreach ($details as $item) {
                    $homework->details()->create([
                        'chapter_id'   => $item['chapter_id'],
                        'chapter_name' => $item['chapter_name'],
                        'exercise'     => $item['exercise'],
                    ]);
                }
            }
        });

        // STEP 2: Transaction khatam hone ke baad (Jab ID database mein commit ho chuki ho)
        // Ab images save karein
        if ($homework && $request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $fileName = 'hw_' . $homework->id . '_' . time() . '_' . $index . '.' . $file->getClientOriginalExtension();
                
                // Helper call
                $savedPath = uploadClientFile($client, 'homework', $file, $fileName);

                // Ab ye error nahi dega kyunki parent ID (homework_id) ab database mein exist karti hai
                HomeworkAttachment::create([
                    'homework_id' => $homework->id,
                    'file_path'   => $savedPath,
                ]);
            }
        }

        // STEP 3: Cleanup
        Homework::deleteOldHomeworkData();

        return response()->json([
            'status' => 'SUCCESS', 
            'message' => 'Homework uploaded successfully!',
            'id' => $homework->id
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'ERROR', 
            'message' => 'Failed: ' . $e->getMessage()
        ], 500);
    }
}
}