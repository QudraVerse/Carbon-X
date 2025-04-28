<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Candidat;
use App\Models\Skills;
use App\Models\Preferences;
use App\Models\likes;
use App\Models\Matchs;
use App\Models\Experiencecandidates;
use Illuminate\Http\Request;
use App\Models\Mission;
use App\Models\ChatMessage;
use App\Models\ChatNotification;
use App\Models\ChatThread;
use App\Models\ChatUnreadCount;
use App\Models\Recruiter;
use App\Models\Companies;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line

class ChatController extends Controller
{
    // Show list of all ChatThreads (admin panel)
    public function index(Request $request)
    {
        $query = ChatThread::query()
            ->select(
                'chat_threads.id',
                'chat_threads.mission_id',
                'chat_threads.candidate_id',
                'chat_threads.updated_at',
                'm.title as mission_title',
                'u_candidate.name as candidate_name',
                'u_recruiter.name as recruiter_name'
            )
            ->leftJoin('mission as m', 'chat_threads.mission_id', '=', 'm.id')
            ->leftJoin('users as u_candidate', 'chat_threads.candidate_id', '=', 'u_candidate.id')
            ->leftJoin('users as u_recruiter', 'm.user_id', '=', 'u_recruiter.id');
    
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('u_candidate.name', 'like', '%' . $request->search . '%')
                  ->orWhere('m.title', 'like', '%' . $request->search . '%');
            });
        }
    
        $threads = $query->orderBy('chat_threads.updated_at', 'desc')
                         ->paginate($request->per_page ?? 10);
    
        return view('backend.chatthreads.index', compact('threads'));
    }
    
 
     // Show messages for a specific ChatThread
        public function show($id)
        {
            // Get the thread
            $thread = ChatThread::findOrFail($id);
        
            // Fetch candidate name
            $candidate = User::find($thread->candidate_id);
        
            // Fetch recruiter name
            $recruiter = null;
            $mission = Mission::find($thread->mission_id);
            if ($mission) {
                $recruiter = User::find($mission->user_id);
            }
        
            // Fetch all messages in this thread
            $messages = ChatMessage::where('thread_id', $thread->id)
                            ->orderBy('created_at', 'asc')
                            ->get();
        
            return view('backend.chatthreads.show', compact('thread', 'messages', 'candidate', 'recruiter'));
        }
     
}