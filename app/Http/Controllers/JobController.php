<?php

namespace App\Http\Controllers;

use App\Models\Apply;
use App\Models\Company;
use App\Models\Job as posting;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;


class JobController extends Controller
{
    function index()
    {
        $job = posting::orderby('id', 'desc')->get();
        return view('/pages/index', compact('job'));
    }

    function form()
    {
        return view('/pages/createjob');
    }

    function create(Request $request)
    {

        $getid = Auth::guard('companies')->id();
        $request->validate([
            'type' => 'required',
            'job' => 'required',
            'place' => 'required',
            'desk' => 'required',
            'req' => 'required',
        ], [
            'type.required' => 'Tipe Pekerjaan Wajib diisi',
            'job.required' => 'Nama Pekerjaan Wajib diisi',
            'place.required' => 'Tempat Bekerja Wajib diisi',
            'desk.required' => 'Deskripsi Pekerjaan Wajib diisi',
            'req.required' => 'Kebutuhan Pekerjaan Wajib diisi',
        ]);

        $infojob = [
            'idcompany' => $getid,
            'type' => $request->type,
            'job' => $request->job,
            'place' => $request->place,
            'desk' => $request->desk,
            'req' => $request->req,

        ];

        Job::create($infojob);

        return redirect("/");
    }

    function detail(Request $request)
    {

        $getid = $request->id;
        $detail = posting::where('id', $getid)->first();
        $getidcompany = $detail->idcompany;
        $detailcompany = Company::where('id', $getidcompany)->first();

        return view('/pages/details', compact('detail', 'detailcompany'));
    }

    function apply(Request $request)
    {
        // dd($request->file('cv')->getClientOriginalName());
        // $apply = new Apply();
        $fileName = time() . '_' . $request->file('cv')->getClientOriginalName();
        // $apply->$request->file('cv')->storeAs('cv', $fileName);
        // $request->file('cv')->storeAs('public', $fileName);

        Storage::putFileAs(
            'cv', $request->file('cv'), $fileName
        );

        
        $getid = Auth::guard('web')->id();

        $applyjob = [
            'idjob' => $request->getidjob,
            'iduser' => $getid,
            'idcompany' => $request->getidcompany,
            'cv' => $fileName,
            'status' => 0

        ];
        Apply::create($applyjob);
        
        // dd($request);
        // dd(Auth::user()->id);
        // $apply = new Apply;
        // $apply->idjob = '1';
        // $apply->iduser = '1';
        // $apply->idcompany = '1';
        // $apply->cv = $fileModel;
        // $apply->save();

        return redirect('/')->with('success', 'Berhasil Melamar!!');
    }

    function search(Request $request){
        $data = $request->input('search');

        $search = DB::table('jobs')->where('job', 'like', '%'. $data . '%')->get();

        return view('/pages/search', compact('search'));
    }

    function acc(String $id){
        $post = Apply::find($id);
        // dd($post);
        $post->update([
            'status' => 1
        ]);
        return redirect('/profile')->with('success', 'Berhasil Menerima Karyawan');
    }
}
