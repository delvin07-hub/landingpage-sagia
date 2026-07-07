<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    public function show(TeamMember $teamMember): View
    {
        return view('team-members.show', compact('teamMember'));
    }
}
