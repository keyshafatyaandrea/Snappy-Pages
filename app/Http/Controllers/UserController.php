<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Magazine;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class UserController extends Controller
{
    // Form to add user
    public function create()
    {
        return view('admin.user.create');
    }

    // Register new user
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'required|email:dns|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $createUser = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        return $createUser
            ? redirect()->route('admin.users')->with('success', 'User successfully added!')
            : redirect()->back()->with('error', 'Failed to add user, please try again.');
    }

    // Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $data = $request->only(['email', 'password']);

        if (Auth::attempt($data)) {
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Login successful as admin!');
            } else {
                return redirect()->route('home')->with('success', 'Login successful!');
            }
        }

        return redirect()->back()->withErrors([
            'email' => 'Email or password is incorrect',
        ]);
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Successfully logged out! Please log in again for full access');
    }

    // Login form
    public function showLoginForm()
    {
        return view('login');
    }

    // Registration form
    public function showRegisterForm()
    {
        return view('register');
    }

    // Admin dashboard
    public function adminDashboard()
    {
        $usersCount = User::count();
        $magazinesCount = Magazine::count();
        $categoriesCount = Category::count();
        $transactionsCount = Transaction::count();

        return view('admin.dashboard', compact(
            'usersCount',
            'magazinesCount',
            'categoriesCount',
            'transactionsCount'
        ));
    }

    // Admin registration form
    public function showAdminRegisterForm()
    {
        return view('admin.user.register');
    }

    // Admin registration process
    public function storeAdmin(Request $request)
    {
        $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Admin successfully created!');
    }

    // Edit user form
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    // Update user
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,user',
        ]);

        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users')->with('success', 'User successfully updated');
    }

    // Delete user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User successfully deleted');
    }

    // Account Menu page
    public function account()
    {
        $user = Auth::user(); 

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to access account page.');
        }

        return view('account.menu', compact('user'));
    }

    // Account Settings page
    public function settings()
    {
        $user = Auth::user();
        return view('account.settings', compact('user'));
    }

    // Re-access magazine from transaction history
    public function reaccess($id)
    {
        // for example: check if transaction is valid
        $transaction = \App\Models\Transaction::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $magazine = $transaction->magazine;

        return view('magazine.read', compact('magazine'));
    }

    // Show all active users
    public function index()
    {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    // Show deleted users (trash bin)
    public function trash()
    {
        $users = User::onlyTrashed()->get();
        return view('admin.user.trash', compact('users'));
    }

    // Restore user from trash
    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();
        return redirect()->route('admin.users.trash')->with('success', 'User successfully restored');
    }

    // Permanently delete user
    public function forceDelete($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->forceDelete();
        return redirect()->route('admin.users.trash')->with('success', 'User permanently deleted');
    }

    // Export excel
    public function exportExcel()
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }

    // Export PDF
    public function exportPdf()
    {
        $users = \App\Models\User::all();

        $pdf = Pdf::loadView('admin.user.pdf', compact('users'));
        return $pdf->download('user-data.pdf');
    }

    // ============ NEW ADDITION: METHOD FOR CHART DATA ============
    public function getChartData(Request $request)
    {
        $type = $request->query('type', 'monthly');
        $year = $request->input('year', date('Y'));

        if ($type === 'status') {
            // Data for Pie Chart (Transaction Status)
            $successCount = Transaction::where('payment_status', 'success')->count();
            $pendingCount = Transaction::where('payment_status', 'pending')->count();
            $failedCount = Transaction::where('payment_status', 'failed')->count();

            return response()->json([
                'labels' => ['Success', 'Pending', 'Failed'],
                'data' => [$successCount, $pendingCount, $failedCount]
            ]);
        }

        // Data for Bar Chart (Transactions per Month)
        $months = [];
        $transactionData = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthName = date('M', mktime(0, 0, 0, $month, 1)); // Jan, Feb, etc.

            // Count transactions in that month
            $count = Transaction::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count();

            $months[] = $monthName;
            $transactionData[] = $count;
        }

        return response()->json([
            'months' => $months,
            'transaction_data' => $transactionData
        ]);
    }
}