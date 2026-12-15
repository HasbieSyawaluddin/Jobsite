<?php

namespace App\Http\Controllers;

use App\Models\Apply;
use App\Models\Job;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class ProfileController extends Controller
{
    function index()
    {
        $getidcompany = Auth::guard('companies')->id();
        $dataapply = Apply::where('idcompany', $getidcompany)->get();

        if ($dataapply != null) {
            if ($dataapply->idcompany = $getidcompany) {
                $idUser = array();
                $idJob = array();
                foreach ($dataapply as $key => $value) {
                    array_push($idUser, $value->iduser);
                    array_push($idJob, $value->idjob);
                }

                $getuser = DB::table('applies')->join('users', 'users.id', '=', 'applies.iduser')->where('idcompany', $getidcompany)->get();
                $getjob = DB::table('applies')->join('jobs', 'jobs.id', '=', 'applies.idjob')->where('applies.idcompany', $getidcompany)->get();
                return view('/pages/profile', compact('getuser', 'getjob', 'dataapply'));
            }
        } else {
            return view('/pages/profile', compact('dataapply'));
        }



        // if ($request->ajax()) {
        //     return Datatables::of($datajob)
        //             ->addIndexColumn()
        //             ->addColumn('action', function($row){

        //                     $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';

        //                     return $btn;
        //             })
        //             ->rawColumns(['action'])
        //             ->make(true);
        // }
    }
    function user()
    {
        $getiduser = Auth::guard('web')->id();
        $dataapply = Apply::where('iduser', $getiduser)->get();

        if ($dataapply != null) {
            if ($dataapply->iduser = $getiduser) {
                $idCompany = array();
                $idJob = array();
                foreach ($dataapply as $key => $value) {
                    array_push($idCompany, $value->idcompany);
                    array_push($idJob, $value->idjob);
                }
                

                $getcompany = DB::table('applies')->join('companies', 'companies.id', '=', 'applies.idcompany')->where('iduser', $getiduser)->get();
                $getjob = DB::table('applies')->join('jobs', 'jobs.id', '=', 'applies.idjob')->where('applies.iduser', $getiduser)->get();
                return view('/pages/user-profile', compact('getcompany', 'getjob', 'dataapply'));
            }
        } else {
            return view('/pages/profile', compact('dataapply'));
        }



        // if ($request->ajax()) {
        //     return Datatables::of($datajob)
        //             ->addIndexColumn()
        //             ->addColumn('action', function($row){

        //                     $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';

        //                     return $btn;
        //             })
        //             ->rawColumns(['action'])
        //             ->make(true);
        // }
    }
}
