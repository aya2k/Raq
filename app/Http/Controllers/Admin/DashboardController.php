<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Audio;


class DashboardController extends Controller
{
    public function index()
    {

        $usersCount = User::count();


        $adminsCount = Admin::count();

        $categoriesCount = Category::count();

        $recitersCount = Audio::count();

        $usersWithPayments =User::has('payments')->count();
        $usersWithoutPayments = $usersCount - $usersWithPayments;
        $loggedInUsers = User::whereNotNull('last_login_at')->count();


        $latestUsers = User::latest()->take(5)->get();



        return view('admin.dashboard', compact(
            'usersCount',
            'adminsCount',
            'categoriesCount',
            'recitersCount',
            'usersWithPayments',
            'usersWithoutPayments',
            'latestUsers',
            'loggedInUsers'
            

        ));
    }
}
