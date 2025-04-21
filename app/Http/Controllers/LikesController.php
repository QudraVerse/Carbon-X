<?php
namespace App\Http\Controllers;


use App\Models\Mission;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Companies;
use App\Models\Candidat;
use App\Models\Likes;
use App\Models\Matchs;
use App\Models\ChatMessage;
use App\Models\ChatNotification;
use App\Models\ChatThread;
use App\Models\ChatUnreadCount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line
use App\Models\Pagesstyle;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator; // Add this line to import the Validator facade

class LikesController extends Controller
{
    public function index()
    {
        $likes = Likes::with(['userrr', 'mission.recruiter.user', 'mission.recruiter.company'])->get();
        return view('backend.likes.index', compact('likes'));
    }

    public function create()
    {
        $candidates = Candidat::with('user')->get();
        $missions = Mission::with('recruiter.company')->get();
        $type = ["candidat", "recruiter"];
        return view('backend.likes.create', compact('candidates', 'missions' , 'type'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
            'mission_id' => 'required|exists:mission,id',
            'type' => 'required|in:candidat,recruiter',
        ]);

        $candidate_id = $validated['candidate_id'];
        $mission_id = $validated['mission_id'];
        $type = $validated['type'];

        $existing_like = Likes::where('candidate_id', $candidate_id)
                              ->where('mission_id', $mission_id)
                              ->first();

        if (!$existing_like) {
            Likes::create([
                'candidate_id' => $candidate_id,
                'mission_id' => $mission_id,
                'type' => $type
            ]);

            return redirect()->route('likes.index')->with('success', 'Like added successfully.');
        }

        // Check for recruiter like and create match
        $match = Matchs::create([
            'candidate_id' => $candidate_id,
            'mission_id' => $mission_id,
            'match_time' => now(),
        ]);

        $thread = ChatThread::create([
            'candidate_id' => $candidate_id,
            'mission_id' => $mission_id,
            'last_message_at' => now(),
        ]);

        $recruiter_id = Mission::find($mission_id)->user_id;

        ChatMessage::create([
            'thread_id' => $thread->id,
            'sender_id' => $recruiter_id,
            'sender_type' => 'recruiter',
            'message' => 'matched!',
            'is_seen' => false,
        ]);

        ChatMessage::create([
            'thread_id' => $thread->id,
            'sender_id' => $candidate_id,
            'sender_type' => 'candidat',
            'message' => 'matched!',
            'is_seen' => false,
        ]);

        $existing_like->delete();

        return redirect()->route('likes.index')->with('success', 'Match created successfully.');
    }

    public function edit($id)
    {
        $like = Likes::findOrFail($id);
        $candidates = Candidat::with('user')->get();
        $missions = Mission::with('recruiter.company')->get();
        $type = ["candidat", "recruiter"];
        return view('backend.likes.edit', compact('like', 'candidates', 'missions', 'type'));
    }

    public function update(Request $request, $id)
    {
        $like = Likes::findOrFail($id);
        $validated = $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
            'mission_id' => 'required|exists:missions,id',
            'type' => 'required|in:candidat,recruteur'
        ]);

        $like->update($validated);
        return redirect()->route('likes.index')->with('success', 'Like updated.');
    }

    public function destroy($id)
    {
        $like = Likes::findOrFail($id);
        $like->delete();
        return redirect()->route('likes.index')->with('success', 'Like deleted.');
    }
}
