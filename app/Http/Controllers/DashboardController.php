<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

/**
 * DashboardController
 * 
 * Handles the main dashboard view after login.
 * Fetches group member data from the database and passes 
 * the server indicator for load balancer visualization.
 */
class DashboardController extends Controller
{
    /**
     * Display the main dashboard.
     * 
     * Fetches all group members from the database and reads
     * the SERVER_INDICATOR environment variable to display
     * which server instance is handling the request.
     */
    public function index()
    {
        // Fetch all group members from the MySQL database
        $members = Member::orderBy('id')->get();

        // Read the server indicator from the .env file
        // Each server instance will have a different value set
        $serverIndicator = env('SERVER_INDICATOR', 'Local');

        return view('dashboard', compact('members', 'serverIndicator'));
    }
}
