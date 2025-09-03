<?php

namespace App\Http\Controllers;

use App\Models\SideSlider;
use Illuminate\Http\Request;

use function PHPUnit\Framework\returnSelf;

class SideSliderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('backend.website_settings.sideSlider.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.website_settings.sideSlider.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request;

        $request->validate([
            'photo' => 'required|image',
        ]);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $filePath = 'uploads/all/side-slider/' . $fileName;


            $file->move(public_path('uploads/all/side-slider'), $fileName);


            $photo = SideSlider::create([
                'link' => $request->link,
                'photo' => $filePath,
                'status' => $request->status | 'active',
            ]);

            return redirect()->route('side-slider.index')->with('success', 'Side Slider added successfully!');
        }

        return redirect()->route('side-slider.index')->with('error', 'Side Slider upload failed!');

        // return response()->json([
        //     'success' => false,
        //     'message' => 'Side Slider upload failed'
        // ], 400);
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SideSlider  $sideSlider
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $slider = SideSlider::findOrFail($id);
        $slider->delete();
        return redirect()->route('side-slider.index')->with('success', 'Side Slider deleted successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SideSlider  $sideSlider
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $slider = SideSlider::findOrFail($id);
        return view('backend.website_settings.sideSlider.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SideSlider  $sideSlider
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        // return $request;
        $request->validate([
            'photo' => 'nullable|image',
            'link' => 'nullable',
            'status' => 'required|in:active,inactive',
        ]);

        $photo = SideSlider::findOrFail($id);

        // Handle file upload if a new file is provided
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $filePath = 'uploads/all/side-slider/' . $fileName;

            // Delete old file if exists
            if (file_exists(public_path($photo->photo))) {
                unlink(public_path($photo->photo));
            }

            // Move new file to the directory
            $file->move(public_path('uploads/all/side-slider'), $fileName);

            // Update file path in the database
            $photo->photo = $filePath;
        }

        // Update other fields
        $photo->link = $request->link;
        $photo->status = $request->status;
        $photo->save();


        return redirect()->route('side-slider.index')->with('success', 'Side Slider updated successfully');


    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SideSlider  $sideSlider
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return $id;
    }
}
