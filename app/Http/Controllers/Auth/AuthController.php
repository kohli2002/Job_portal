<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    // ─── Candidate ───────────────────────────────────────────────────────────

    public function showCandidateLogin()
    {
        return view('auth.candidate-login');
    }

    public function candidateLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(array_merge($credentials, ['role' => 'candidate']), $request->remember)) {
            $request->session()->regenerate();
            return redirect()->route('candidate.dashboard')->with('success', 'Welcome back!');
        }

        return back()->withErrors(['email' => 'Invalid credentials or account type.'])->onlyInput('email');
    }

    public function showCandidateRegister()
    {
        return view('auth.candidate-register');
    }

    public function candidateRegister(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users',
            'phone'      => 'nullable|string|max:20',
            'category'   => 'nullable|string',
            'password'   => ['required', 'confirmed', Rules\Password::defaults()],
            'agree'      => 'accepted',
        ]);

        $user = User::create([
            'name'     => $request->first_name . ' ' . $request->last_name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'candidate',
            'phone'    => $request->phone,
            'category' => $request->category,
        ]);

        Auth::login($user);

        return redirect()->route('candidate.dashboard')->with('success', 'Account created successfully!');
    }

    // ─── Company ─────────────────────────────────────────────────────────────

    public function showCompanyLogin()
    {
        return view('auth.company-login');
    }

    public function companyLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(array_merge($credentials, ['role' => 'company']))) {
            $request->session()->regenerate();
            return redirect()->route('company.dashboard')->with('success', 'Welcome back!');
        }

        return back()->withErrors(['email' => 'Invalid credentials or account type.'])->onlyInput('email');
    }

    public function showCompanyRegister()
    {
        return view('auth.company-register');
    }

    public function companyRegister(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'industry'     => 'nullable|string',
            'size'         => 'nullable|string',
            'founded_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'website'      => 'nullable|url',
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users',
            'password'     => ['required', 'confirmed', Rules\Password::defaults()],
            'agree'        => 'accepted',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'company',
        ]);

        Company::create([
            'user_id'      => $user->id,
            'company_name' => $request->company_name,
            'industry'     => $request->industry,
            'size'         => $request->size,
            'founded_year' => $request->founded_year,
            'website'      => $request->website,
            'status'       => 'active',
        ]);

        Auth::login($user);

        return redirect()->route('company.dashboard')->with('success', 'Company registered successfully!');
    }

    // ─── Logout ──────────────────────────────────────────────────────────────

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'You have been logged out.');
    }
}
