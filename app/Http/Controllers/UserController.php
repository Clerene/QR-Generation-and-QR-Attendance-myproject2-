<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\UserService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;



class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        $users = $this->userService->getAllUsers();
        return view('Page1', compact('users'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:user,email',
            'password' => 'required|min:8',
        ]);

        $data['password'] = bcrypt($data['password']);
        $data['created_at'] = now();

        $user = $this->userService->createUser($data);

        // Ensure folder exists
        $qrDir = storage_path('app/public/qrcodes');
        if (!file_exists($qrDir)) {
            mkdir($qrDir, 0775, true);
        }
        $fileName = 'user_' . $user->id . '.svg';
        $filePath = $qrDir . '/' . $fileName;

        // ✅ Generate SVG (does NOT use Imagick)
        $svgData = \QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->generate($user->id);

        // ✅ Save as SVG file
        file_put_contents($qrDir . '/user_' . $user->id . '.svg', $svgData);

        Mail::raw("Hello {$user->name},\n\nHere is your QR code attached.", function ($message) use ($user, $filePath, $fileName) {
            $message->to($user->email)
                ->subject('Your QR Code')
                ->attach($filePath, [
                    'as' => $fileName,
                    'mime' => 'image/svg+xml',
                ]);
        });

        return redirect()->back()->with('success', 'User added and QR code generated (SVG format)!');
    }


    public function update(Request $request, $id)
    {
        $data = $request->only(['name', 'email']);

        $this->userService->updateUser($id, $data);

        return redirect()->back()->with('success', 'User updated successfully!');
    }

    public function delete($id)
    {
        $user = $this->userService->findUser($id);

        if ($user) {
            if ($user->qr_code && Storage::disk('public')->exists($user->qr_code)) {
                Storage::disk('public')->delete($user->qr_code);
            }

            $this->userService->deleteUser($id);

            return redirect()->back()->with('success', 'User and QR code deleted successfully!');
        }

        return redirect()->back()->with('error', 'User not found.');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        if ($this->userService->checkUser($credentials)) {
            $user = Auth::user();

            if ($user->role === 'Admin') {
                return redirect()->route('user.data')->with('success', 'Welcome, Admin!');
            }

            if ($user->role === 'User') {
                return redirect()->route('dashboard')->with('success', 'Welcome back!');
            }

            return redirect()->route('home')->with('success', 'Login successful!');
        }


        return back()->with('error', 'Invalid credentials.');
    }


}