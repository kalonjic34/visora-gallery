<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SettingController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [new Middleware('auth')];
    }
    public function edit(Request $request){
        return view("setting",[
            'user'=>$request->user()
        ]);
    }
    public function update(Request $request){
        $request->user()->updateSettings($request->get_data());

        return back()->with('message','your changes have been saved');
    }
}
