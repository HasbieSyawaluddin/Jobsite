<?php

namespace App\Http\Controllers;

use App\Mail\AuthMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    function index(){
        return view('auth/user/login');
    }

    function login(Request $request){
        $infologin = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ],[
            'email.required' => 'Alamat Email wajib diisi',
            'password.required' => 'Password wajib diisi',]);

        $checkCompanyExist = User::where('email', $request->email)
            ->first();

        $checkCompanyVerif = User::where('email', $request->email)
            ->where('is_verify', true)
            ->first();

        if ($checkCompanyExist) {
            if (Auth::guard('web')->attempt($infologin)) {
                if ($checkCompanyVerif != null) {
                    return redirect('/')->with('Berhasil Login');
                } else {
                    Auth::logout();
                    return redirect()->route('login')->withErrors('Akun anda belum aktif. Harap verifikasi terlebih dahulu');
                }
            }
        } else {
            return redirect()->route('login')->withErrors('Akun tidak ada');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->onlyInput('email');
    }
    function create(Request $request){
        $str = Str::random(100);
        $request->validate([
            'email' => 'required|unique:users|email',
            'name' => 'required|min:5',
            'telp' => 'required|numeric|digits_between:10,13',
            'password' => 'required|min:8',
        ],[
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
            'role' => 'user',
            'password' => $request->password,
            'verify_key' => $str,
        ];

        User::create($inforegister);

        $detail =[
            'email' => $inforegister['email'],
            'name' => $inforegister['name'],
            'role' => 'Pengguna',
            'datetime' => date('Y-m-d H:i:s'),
            'website' => 'Jobsite',
            'url' =>' http://'.request()->getHttpHost() . "/" . "verify/" . $inforegister['verify_key'],
        ];

        Mail::to($inforegister['email'])->send(new AuthMail($detail));

        return redirect()->route('login')->with('success','Link Verifikasi telah dikirim melalui email anda. Cek email anda untuk melakukan verifikasi');
    }
    function verify($verify_key){
        $keyCheck = User::select('verify_key')
        ->where('verify_key',$verify_key)
        ->exists();

        if($keyCheck){
            $user = User::where('verify_key',$verify_key)->update(
                [
                    'created_at' => date('Y-m-d H:i:s'),
                    'is_verify' => true
                ]);
            return redirect()->route('login')->with('success', 'Verifikasi Berhasil');
        } else {
            return redirect()->route('login')->withErrors('Keys tidak valid')->withInput();
        }
    }

    function register(){
        return view('auth/user/register');
    }

    function logout(){
        Auth::logout();
        return redirect("/");
    }

}
