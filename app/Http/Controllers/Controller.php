<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    
    public function podcasts(Request $request){
    $query = Podcast::query();

    if($request->filled('title')) $query->where('title','like','%'.$request->title.'%');
    if($request->filled('host'))  $query->whereHas('host', fn($q)=>$q->where('first_name','like','%'.$request->host.'%'));
    if($request->filled('category')) $query->where('category',$request->category);

    return $query->with('host','episodes')->get();
}

}
