<?php

namespace App\Http\Controllers\PageList;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function Home() 
    {
        return view('page.Home');
    }

    public function Login() 
    {
        return view('page.Login');
    }

    public function Signup() 
    {
        return view('page.Signup');
    }

    public function Dashboard() 
    {
        return view('page.dashboard_client.Dashboard');
    }

    
    public function Organiser() 
    {
        return view('page.dashboard_client.Organiser');
    }


    public function List_reunion_jour() 
    {
        return view('page.dashboard_client.List_reunion_jour');
    }

    public function List_reunion_prochain() 
    {
        return view('page.dashboard_client.List_reunion_prochain');
    }

    public function List_reunion_pass() 
    {
        return view('page.dashboard_client.List_reunion_pass');
    }

    public function Rejoindre() 
    {
        return view('page.reunion.Rejoindre');
    }

    public function Room() 
    {
        return view('page.reunion.room');
    }




    public function AdminLogin() 
    {
        return view('dashboard.Login');
    }


    public function AdminSign() 
    {
        return view('dashboard.Sign');
    }

    public function AdminAccueil() 
    {
        return view('dashboard.Accueil');
    }

    public function AdminList() 
    {
        return view('dashboard.Liste_reunion');
    }

    public function Reunion() 
    {
        return view('dashboard.Reunion');
    }

}
