<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Message;
use App\Models\UserNotification;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Send a message inside an appointment thread.
     * The receiver is derived from the appointment (never from user input),
     * so nobody can message arbitrary users.
     */
    public function store(Request $request, Appointment $appointment)
    {
        $user = $request->user();
        $ownerId = $appointment->salon->owner_id;

        abort_unless($appointment->customer_id === $user->id || $ownerId === $user->id, 403);

        $data = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $receiverId = $user->id === $ownerId ? $appointment->customer_id : $ownerId;

        Message::create([
            'sender_id' => $user->id,
            'receiver_id' => $receiverId,
            'appointment_id' => $appointment->id,
            'content' => $data['content'],
        ]);

        UserNotification::send($receiverId, "New message from {$user->name}.", 'message', $appointment->id);

        return redirect()->route('appointments.show', $appointment)->withFragment('thread');
    }
}
