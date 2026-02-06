<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(User::with('emails')->get());
    }

    public function show($id)
    {
        $user = User::with('emails')->findOrFail($id);
        return response()->json($user);
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'phone_number' => 'required|string|unique:users,phone_number',
            'emails' => 'required|array|min:1',
            'emails.*' => 'required|email|distinct'
        ]);

        $user = User::create($request->only('first_name', 'last_name', 'phone_number'));

        foreach ($request->emails as $email) {
            $user->emails()->create(['email' => $email]);
        }

        return response()->json($user->load('emails'), 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name' => 'sometimes|string',
            'last_name' => 'sometimes|string',
            'phone_number' => 'sometimes|string',
            'emails' => 'sometimes|array|min:1',
            'emails.*' => 'required|email|distinct'
        ]);

        $user = User::findOrFail($id);
        $user->update($request->only('first_name', 'last_name', 'phone_number'));

        if ($request->has('emails')) {
            $user->emails()->delete();
            foreach ($request->emails as $email) {
                $user->emails()->create(['email' => $email]);
            }
        }

        return response()->json($user->load('emails'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(['message' => 'User deleted successfully.']);
    }

    public function sendWelcome($id, UserService $userService)
    {
        $user = User::with('emails')->findOrFail($id);
        $userService->sendWelcomeEmails($user);

        return response()->json(['message' => 'Welcome emails sent.']);
    }
}
