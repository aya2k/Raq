<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FAQ;
use App\Http\Resources\FAQResource;

class FAQController extends Controller
{
    public function index()
    {
        return FAQResource::collection(Faq::all());
    }
}
