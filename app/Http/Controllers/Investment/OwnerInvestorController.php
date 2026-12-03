<?php

namespace App\Http\Controllers\Investment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OwnerInvestorController extends Controller
{
    public function index()
    {
        abort(501, 'Investor list is not available yet.');
    }

    public function send(Request $request, $investorProfile)
    {
        abort(501, 'Not available yet.');
    }
}