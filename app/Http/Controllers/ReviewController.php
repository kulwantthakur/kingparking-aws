<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Helper\Helpers;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function show(Review $review)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function edit(Review $review)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Review $review)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function destroy(Review $review)
    {
        //
    }

    public function reviewByLocationID($id)
    {
        $reviews=Review::where('location_id', $id)->where(function($q){
            $q->where('review_text', 'like', '%parking%');
            $q->orWhere('review_text', 'like', '%Parking%');
            $q->orWhere('review_text', 'like', '%PARKING%');
        })
        ->orderByDesc('review_date')->get();
        $data=[];
        foreach($reviews as $key=>$review){
            $data[$key]['author_name']=$review->author_name;
            $data[$key]['review_date']=Helpers::getStringDate($review->review_date);
            $data[$key]['review_text']=$review->review_text;
            $data[$key]['time_description']=Carbon::parse($review->review_date)->diffForHumans();
        }
        return collect($data);
    }    
}
