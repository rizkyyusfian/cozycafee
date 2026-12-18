<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Datetime;
use File;

class frontendcontroller extends Controller
{
    public function index()
    {
        if(isset($_GET["sortMenu"])){
            switch ($_GET["sortMenu"]) {
                case "termurah":
                    $menu = DB::table("menu")->limit(1)->orderBy('price', 'ASC')->get();
                    break;
                case "termahal":
                    $menu = DB::table("menu")->limit(4)->orderBy('price', 'DESC')->get();
                    break;
                default:
                    $menu = DB::table("menu")->limit(1)->orderBy('price', 'ASC')->get();
            }
        }else{
            $menu = DB::table("menu")->where('tipe', 'best seller')->limit(4)->orderBy('price', 'ASC')->get();
        }
        
        if(isset($_GET["sortEvent"])){
            switch ($_GET["sortEvent"]) {
                case "liveMusic":
                    $event = DB::table("event")->where("category", "Live Music")->orderBy('time', 'ASC')->limit(4)->get();
                    break;
                case "nobar":
                    $event = DB::table("event")->where("category", "Nobar")->orderBy('time', 'ASC')->limit(4)->get();
                    break;
                case "esport":
                    $event = DB::table("event")->where("category", "Esport")->orderBy('time', 'ASC')->limit(4)->get();
                    break;
                default:
                    $event = DB::table("event")->orderBy('time', 'ASC')->limit(4)->get();
            }
        }else{
            $event = DB::table("event")->where('time', '>', now())->orderBy('time', 'ASC')->limit(4)->get();
        }

        $announcement = DB::table("announcement")->limit(4)->orderBy('created_at', 'DESC')->get();
        return view('frontend/index', compact('menu','event', 'announcement'));
    }

    public function announcement()
    {
        
        $announcement = DB::table("announcement")->orderBy('created_at', 'DESC')->get();

        return view('frontend/announcement', compact('announcement'));
    }

    public function menu()
    {
        if(isset($_GET["sortMenu"])){
            switch ($_GET["sortMenu"]) {
                case "termurah":
                    $menu = DB::table("menu")->orderBy('price', 'ASC')->get();
                    break;
                case "termahal":
                    $menu = DB::table("menu")->orderBy('price', 'DESC')->get();
                    break;
                default:
                    $menu = DB::table("menu")->orderBy('price', 'ASC')->get();
            }
        }else{
            $menu = DB::table("menu")->orderBy('price', 'ASC')->get();
        }
        

        return view('frontend/menu', compact('menu'));
    }

    public function event()
    {
        if(isset($_GET["sortEvent"])){
            switch ($_GET["sortEvent"]) {
                case "liveMusic":
                    $event = DB::table("event")->where("category", "Live Music")->orderBy('time', 'DESC')->get();
                    break;
                case "nobar":
                    $event = DB::table("event")->where("category", "Nobar")->orderBy('time', 'DESC')->get();
                    break;
                case "esport":
                    $event = DB::table("event")->where("category", "Esport")->orderBy('time', 'DESC')->get();
                    break;
                default:
                    $event = DB::table("event")->orderBy('time', 'DESC')->get();
            }
        }else{
            $event = DB::table("event")->orderBy('time', 'DESC')->get();
        }

        return view('frontend/event', compact('event'));
    }
}
