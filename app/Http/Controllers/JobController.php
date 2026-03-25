<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Http\Controllers\Controller;


class JobController extends Controller
{
    public function index(){
        return view('jobs.index', ['jobs'=>Job::all()->sortByDesc('id')]);
    }

    public function create(){
        return view('jobs.create');
    }

    public function show(Job $job){
        return view('jobs.show', ['job' => $job]);
    }

    public function store(){
         request()->validate([
        'position' => ['required','min:3'],
        'salary' => ['required']
        ]);

        Job::create([
            'position' => request('position'),
            'salary' => request('salary'),
        ]);
    }

    public function edit(Job $job){
        return view('jobs.edit',['job'=>$job]);
    }

    public function update(Job $job){
        request()->validate([
        'position' => ['required','min:3'],
        'salary' => ['required']
    ]);
    $job->update([
        'position'=>request('position'),
        'salary'=>request('salary')
    ]);
    }

    public function destroy(Job $job){
        $job->delete();
        return redirect('/jobs');
    }
}