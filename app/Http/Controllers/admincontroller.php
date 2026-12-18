<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\Return_;
use Illuminate\Support\Facades\Session;
use File;
use Auth;
use Hash;

class admincontroller extends Controller
{
    // Process Auth
    public function login(Request $req)
    {
        try {
            $username = $req->username;
            $kategori = $req->kategori;
            $pass = $req->password;
            $login = DB::table("account")->where("username",$username)->first();
            if (!$login || !Hash::check($pass, $login->pass)) {
                return redirect('/login-admin')->with(["stslogin" => 1]);
            }
            $req->session()->regenerate();
            session()->put([
                'namaowner' => $login->nama,
                'kategori' => $kategori,
                'idadmin' => $login->Id,
                'role' => $login->kategori,
                'loginadmin' => true,
            ]);
            return redirect('/history')->with(["stslogin" => 0]);
        } catch (\Throwable $th) {
            return redirect('/login-admin')->with(["stslogin" => 1]);
        }
    }
    public function logout()
    {   
        session()->forget("namaowner");
        session()->forget("kategori");
        session()->forget("loginadmin");
        session()->forget("sts");
        session()->forget("role");
        return redirect()->to('/login-admin')->with(["stslogin" => 2]);
    
    }
    
    // Process Menu
    public function tmpMenu()
    {
        $barang = DB::table("menu")->get();
        return view('admin/menuCafe', compact('barang'));
    }
    public function postMenu(Request $req)
    {
        // return $req->all();
        $file = $req->file('image');
        $imagename = $file->getClientOriginalName();
        $file->move(base_path() ."/public/images/menu", $imagename );
        $date = date("Y-m-d H:i:s");
        $idAdmin = session()->get('idadmin');
        $namaakun = session()->get('namaowner');
        $title = $req->namaMenu;
        $cate = $req->kategori;
        $tipe = $req->tipe;

        DB::table("menu")->insert([
            "id" => null,
            "name"   => $title,
            "price"   => $req->price,
            "category" => $cate,
            "image"  => $imagename,
            "tipe"   => $tipe,
        ]);
        $menu = DB::table("menu")->select('id')->where('name', $title)->where('category', $cate)->limit(1)->get();
        foreach ($menu as $paramId) {
            $pIdActivity = $paramId->id;
        }
        DB::table("activity")->insert([
            "id" => null,
            "nama_account" => $namaakun,
            "activity"   => "Melakukan Penginputan Menu ".$title,
            "date"   => $date,
        ]);
        
        return redirect('/menuCafe');
    }
    public function ubhMenu(Request $req)
    {
        // return $req->all();
        $paramId = $req->id;
        DB::table("menu")->where('id', $paramId)->update([
            "name"   => $req->namaMenu,
            "price"   => $req->harga,
            "category" => $req->kategori,
            "tipe"   => $req->tipe,
        ]);

        $date = date("Y-m-d H:i:s");
        $idAdmin = session()->get('idadmin');
        $namaakun = session()->get('namaowner');
        DB::table("activity")->insert([
            "id" => null,
            "nama_account" => $namaakun,
            "activity"   => "Melakukan Perubahan Data Menu ".$req->namaMenu,
            "date"   => $date,
        ]);
        
        return redirect('/menuCafe');
    }
    public function hpsMenu(Request $req)
    {   
            $paramId = $req->id;
            DB::table("menu")->where("id",$paramId
            )->delete();

            $date = date("Y-m-d H:i:s");
            $idAdmin = session()->get('idadmin');
            $namaakun = session()->get('namaowner');
            DB::table("activity")->insert([
                "id" => null,
                "nama_account" => $namaakun,
                "activity"   => "Melakukan Penghapusan Menu ".$req->name,
                "date"   => $date,
            ]);
            return redirect('/menuCafe');
    }

    // Process History
    public function tmpHistory()
    {
        $history = DB::table("activity")
        // ->join('account', 'account.id', '=', 'activity.id_account')
        ->orderBy('date', 'DESC')
        ->get();
        
        return view('admin/history', compact('history'));
    }

    // Process Create Account
    public function tmpUser()
    {
        if (session()->get("role") == "superadmin") {
            $account = DB::table("account")->get();
            return view('admin/createUser', compact('account'));
        } else {
            return abort('403', 'Hanya Super Admin Yang Bisa Mengakses Halaman Ini');
            // return redirect('/');
        }
        
    }
    public function ubhUser(Request $req)
    {

        if (session()->get("role") == "superadmin") {
            $paramId = $req->id;
            DB::table("account")->where('id', $paramId)->update([
                "nama"   => $req->name,
                "username"   => $req->username,
                "pass" => bcrypt($req->password),
            ]);
    
            $date = date("Y-m-d H:i:s");
            $idAdmin = session()->get('idadmin');
            $namaakun = session()->get('namaowner');
            DB::table("activity")->insert([
                "id" => null,
                "nama_account" => $namaakun,
                "activity"   => "Melakukan Perubahan Data Akun ".$req->name,
                "date"   => $date,
            ]);
            
            return redirect('/createUser');
        } else {
            return abort('403', 'Hanya Super Admin Yang Bisa Mengakses Halaman Ini');
            // return redirect('/');
        }
    }
    public function postUser(Request $req)
    {        
        if (session()->get("role") == "superadmin") {
            $date = date("Y-m-d H:i:s");
            $idAdmin = session()->get('idadmin');
            $namaakun = session()->get('namaowner');
            $name = $req->name;
            $username = $req->username;
            $password = $req->password;

            DB::table("account")->insert([
                "Id" => null,
                "nama"   => $name,
                "username"   => $username,
                "pass" => bcrypt($password),
                "kategori"  => "owner",
            ]);

            DB::table("activity")->insert([
                "id" => null,
                "nama_account" => $namaakun,
                "activity"   => "Melakukan Penginputan Akun ".$name,
                "date"   => $date,
            ]);
            
            return redirect('/createUser');
        } else {
            return abort('403', 'Hanya Super Admin Yang Bisa Mengakses Halaman Ini');
        }
    }
    public function hpsUser(Request $req)
    {   
        if (session()->get("role") == "superadmin") {
            $paramId = $req->id;
            DB::table("account")->where("id",$paramId
            )->delete();

            $date = date("Y-m-d H:i:s");
            $idAdmin = session()->get('idadmin');
            $namaakun = session()->get('namaowner');
            DB::table("activity")->insert([
                "id" => null,
                "nama_account" => $namaakun,
                "activity"   => "Melakukan Penghapusan Akun ".$req->name,
                "date"   => $date,
            ]);
        
            return redirect('/createUser');
        } else {
            return abort('403', 'Hanya Super Admin Yang Bisa Mengakses Halaman Ini');
        }
    }

    // Process Event
    public function tmpEvent()
    {
        $event = DB::table("event")->get();
        return view('admin/event', compact('event'));
    }
    public function postEvent(Request $req)
    {
        // return $req->all();
        $file = $req->file('image');
        $imagename = $file->getClientOriginalName();
        $file->move(base_path() ."/public/images/event", $imagename );

        $date = date("Y-m-d H:i:s");
        $idAdmin = session()->get('idadmin');
        $namaakun = session()->get('namaowner');
        $title = $req->event;
        $cate = $req->kategori;

        DB::table("event")->insert([
            "id" => null,
            "name"   => $title,
            "category"   => $cate,
            "time" => $req->time,
            "image"  => $imagename,
        ]);

        $event = DB::table("event")->select('id')->where('name', $title)->where('category', $cate)->limit(1)->get();
        foreach ($event as $paramId) {
            $pIdActivity = $paramId->id;
        }
        DB::table("activity")->insert([
            "id" => null,
            "nama_account" => $namaakun,
            "activity"   => "Melakukan Penginputan Event ".$title,
            "date"   => $date,
        ]);
        
        return redirect('/event');
    }
    public function ubhEvent(Request $req)
    {
        $paramId = $req->id;
        DB::table("event")->where('id', $paramId)->update([
            "name"   => $req->namaEvent,
            "time"   => $req->waktu,
            "category" => $req->kategori,
        ]);

        $date = date("Y-m-d H:i:s");
        $idAdmin = session()->get('idadmin');
        $namaakun = session()->get('namaowner');
        DB::table("activity")->insert([
            "id" => null,
            "nama_account" => $namaakun,
            "activity"   => "Melakukan Perubahan Data Event ".$req->namaEvent,
            "date"   => $date,
        ]);
        
        return redirect('/event');
    }
    public function hpsEvent(Request $req)
    {   
            $paramId = $req->id;
            DB::table("event")->where("id",$paramId
            )->delete();

            $date = date("Y-m-d H:i:s");
            $idAdmin = session()->get('idadmin');
            $namaakun = session()->get('namaowner');
            DB::table("activity")->insert([
                "id" => null,
                "nama_account" => $namaakun,
                "activity"   => "Melakukan Penghapusan Event ".$req->name,
                "date"   => $date,
            ]);
            
            return redirect('/event');
    }

    // Process Announcement
    public function tmpAnnouncement()
    {
        $announcement = DB::table("announcement")->get();
        return view('admin/announcement', compact('announcement'));
    }
    public function postAnnouncement(Request $req)
    {
        $title = $req->title;
        $desc = $req->desc;
        $date = date("Y-m-d H:i:s");
        $idAdmin = session()->get('idadmin');
        $namaakun = session()->get('namaowner');
        DB::table("announcement")->insert([
            "id" => null,
            "title"   => $req->title,
            "text"   => $req->desc,
        ]);
        $announcement = DB::table("announcement")->select('id')->where('title', $title)->where('text', $desc)->limit(1)->get();
        foreach ($announcement as $paramId) {
            $pIdActivity = $paramId->id;
        }
        DB::table("activity")->insert([
            "id" => null,
            "nama_account" => $namaakun,
            "activity"   => "Melakukan Penginputan Pengumuman ".$title,
            "date"   => $date,
        ]);
        
        return redirect('/announcement');
    }
    public function ubhAnnouncement(Request $req)
    {
        $paramId = $req->id;
        DB::table("announcement")->where('id', $paramId)->update([
            "title"   => $req->title,
            "text"   => $req->desc,
        ]);

        $date = date("Y-m-d H:i:s");
        $idAdmin = session()->get('idadmin');
        $namaakun = session()->get('namaowner');
        DB::table("activity")->insert([
            "id" => null,
            "nama_account" => $namaakun,
            "activity"   => "Melakukan Perubahan Data Pengumuman ".$req->title,
            "date"   => $date,
        ]);
        
        return redirect('/announcement');
    }
    public function hpsAnnouncement(Request $req)
    {   
            $paramId = $req->id;
            DB::table("announcement")->where("id",$paramId
            )->delete();

            $date = date("Y-m-d H:i:s");
            $idAdmin = session()->get('idadmin');
            $namaakun = session()->get('namaowner');
            DB::table("activity")->insert([
                "id" => null,
                "nama_account" => $namaakun,
                "activity"   => "Melakukan Penghapusan Pengumuman ".$req->name,
                "date"   => $date,
            ]);
            
            return redirect('/announcement');
    }
}
