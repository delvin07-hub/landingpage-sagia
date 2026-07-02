<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;

class TeamMemberController extends Controller
{
    public function show(TeamMember $teamMember)
    {
        return view('team-members.show', compact('teamMember'));
    }
}
