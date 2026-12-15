<?php

namespace App\Http\Controllers;

use App\Mail\CompanyMail;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class CompanyController extends Controller
{
    function index()
    {
        return view('/auth/company/login');
    }
    function login(Request $request)
    {

        // $credentials = $request->validate([
        //     'email' => ['required', 'email'],
        //     'password' => ['required'],
        // ], [
        //     'email.required' => 'Alamat Email Wajib diisi',
        //     'password.required' => 'Password Email Wajib diisi'
        // ]);

        $infologin = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ],[
            'email.required' => 'Alamat Email Wajib diisi',
            'password.required' => 'Password Wajib diisi',
        ]);

        $checkCompanyExist = Company::where('email', $request->email)
            ->first();

        $checkCompanyVerif = Company::where('email', $request->email)
            ->where('is_verify', true)
            ->first();

        if ($checkCompanyExist) {
            if (Auth::guard('companies')->attempt($infologin)) {
                if ($checkCompanyVerif != null) {
                    return redirect('/')->with('Berhasil Login');
                } else {
                    Auth::logout();
                    return redirect()->route('logincompany')->withErrors('Akun anda belum aktif. Harap verifikasi terlebih dahulu');
                }
            }
        } else {
            return redirect()->route('logincompany')->withErrors('Akun tidak ada');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->onlyInput('email');
        
    }
    function create(Request $request)
    {
        $str = Str::random(100);
        $request->validate([
            'email' => 'required|unique:companies|email',
            'name' => 'required|min:5',
            'telp' => 'required|numeric|digits_between:10,13',
            'password' => 'required|min:8',
        ], [
            'email.required' => 'Alamat Email Wajib diisi',
            'email.unique' => 'Alamat Email Telah Terdaftar',
            'name.required' => 'Nama Lengkap Wajib diisi',
            'name.min' => 'Nama Lengkap Minimal 5 Karakter',
            'telp.required' => 'No Telepon Harus diisi',
            'telp.numeric' => 'No Telepon Harus Berupa Angka',
            'password.required' => 'Password Wajib diisi',
            'password.min' => 'Password Minimal 8 Karakter',
        ]);

        $inforegister = [
            'email' => $request->email,
            'name' => $request->name,
            'telp' => $request->telp,
            'role' => 'perusahaan',
            'password' => Hash::make($request->password),
            'verify_key' => $str,
        ];

        Company::create($inforegister);

        $detail = [
            'email' => $inforegister['email'],
            'name' => $inforegister['name'],
            'role' => 'Perusahaan',
            'datetime' => date('Y-m-d H:i:s'),
            'website' => 'Jobsite',
            'url' => ' http://' . request()->getHttpHost() . "/" . "verify-perusahaan/" . $inforegister['verify_key'],
        ];

        Mail::to($inforegister['email'])->send(new CompanyMail($detail));

        return redirect()->route('logincompany')->with('success', 'Link Verifikasi telah dikirim melalui email anda. Cek email anda untuk melakukan verifikasi');
    }
    function verify($verify_key)
    {
        $keyCheck = Company::select('verify_key')
            ->where('verify_key', $verify_key)
            ->exists();

        if ($keyCheck) {
            $company = Company::where('verify_key', $verify_key)->update(
                [
                    'created_at' => date('Y-m-d H:i:s'),
                    'is_verify' => true
                ]
            );

            return redirect()->route('logincompany')->with('success', 'Verifikasi Berhasil');
        } else {
            return redirect()->route('logincompany')->withErrors('Keys tidak valid')->withInput();
        }
    }

    function register()
    {
        return view('auth/company/register');
    }

    function logout()
    {
        Auth::guard('companies')->logout();
        return redirect("/");
    }   
}
