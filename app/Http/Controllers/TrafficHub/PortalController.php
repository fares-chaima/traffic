<?php

namespace App\Http\Controllers\TrafficHub;

use App\Http\Controllers\Controller;
use App\Models\TrafficHubToken;
use App\Models\Alert;
use App\Models\TrackingData;
use App\Models\User;
use TrafficHub\Core\TrafficAnalyzer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Hash;

class PortalController extends Controller
{
    /**
     * Display the user dashboard with API keys and usage
     */
    public function dashboard()
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        
        $tokensQuery = TrafficHubToken::with('user');
        if (!$isAdmin) {
            $tokensQuery->where('user_id', $user->id);
        }
        $tokens = $tokensQuery->latest()->get();

        // Get usage stats for each token
        $tokensWithUsage = $tokens->map(function ($token) {
            $token->usage_count = $token->last_used_at ? $token->last_used_at : 0;
            return $token;
        });

        return view('traffic_hub.dashboard', compact('tokens', 'tokensWithUsage'));
    }

    /**
     * Display signals/alerts
     */
    public function signals()
    {
        // Get all alerts with pagination
        $signals = Alert::where('type', 'road_incident')
            ->latest()
            ->paginate(15);

        return view('traffic_hub.signals', compact('signals'));
    }

    /**
     * Generate a new API token
     */
    public function generateToken(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $token = Str::random(40);
        
        TrafficHubToken::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'token' => hash('sha256', $token), // Store hashed for security
            'is_active' => true,
        ]);

        // We return the plain token only once
        return back()->with('new_token', $token);
    }

    /**
     * Revoke/delete an API token
     */
    public function revokeToken($id)
    {
        $token = TrafficHubToken::where('user_id', Auth::id())->findOrFail($id);
        $token->delete();
        return back()->with('success', 'Clé API révoquée avec succès.');
    }

    /**
     * Display API documentation
     */
    public function docs()
    {
        return view('traffic_hub.docs');
    }

    /**
     * Display the admin panel with worker controls, logs, and configuration
     */
    public function adminPanel()
    {
        // Get worker status
        $workerStatus = $this->getWorkerStatus();
        
        // Get recent logs
        $logs = $this->getWorkerLogs();
        
        // Get signals count
        $signalsCount = Alert::where('type', 'road_incident')->count();
        
        // Get configuration (data retrieval interval)
        $config = $this->getConfig();
        
        // Get all signals for admin view
        $recentSignals = Alert::where('type', 'road_incident')
            ->latest()
            ->limit(10)
            ->get();
        
        // Get user statistics (Traffic Hub specific)
        $totalUsers = User::where('traffic_hub_access', true)->count();
        $activeUsers = User::where('traffic_hub_access', true)->where('is_approved', true)->count();
        $pendingUsers = User::where('traffic_hub_access', true)->where('is_approved', false)->count();
        $adminUsers = User::where('role', 'admin')->count();
        
        // Get API key statistics
        $totalApiKeys = TrafficHubToken::count();
        $activeApiKeys = TrafficHubToken::where('is_active', true)->count();

        return view('traffic_hub.admin', compact(
            'workerStatus', 
            'logs', 
            'signalsCount', 
            'config', 
            'recentSignals',
            'totalUsers',
            'activeUsers',
            'pendingUsers',
            'adminUsers',
            'totalApiKeys',
            'activeApiKeys'
        ));
    }

    /**
     * Get worker status (checking if chaima.py is running)
     */
    private function getWorkerStatus()
    {
        // Check if there's a running process for chaima.py
        // On Windows, we use tasklist; on Linux/Mac, we use ps
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $result = Process::run('tasklist /FI "IMAGENAME eq python.exe" /V');
            $isRunning = str_contains($result->output(), 'chaima.py') || str_contains($result->output(), 'python');
        } else {
            $result = Process::run('ps aux | grep chaima.py | grep -v grep');
            $isRunning = !empty($result->output());
        }

        return [
            'is_running' => $isRunning,
            'last_check' => now()->format('Y-m-d H:i:s'),
            'pid' => $isRunning ? 'Active' : 'N/A'
        ];
    }

    /**
     * Get worker logs from storage
     */
    private function getWorkerLogs()
    {
        $logFile = storage_path('logs/chaima_worker.log');
        
        if (File::exists($logFile)) {
            $content = File::get($logFile);
            // Get last 100 lines
            $lines = explode("\n", $content);
            return array_slice($lines, -100);
        }
        
        return [];
    }

    /**
     * Get configuration settings
     */
    private function getConfig()
    {
        $configFile = storage_path('app/chaima_config.json');
        
        if (File::exists($configFile)) {
            return json_decode(File::get($configFile), true);
        }
        
        return [
            'interval' => 120, // default 120 seconds
            'wilayas' => ['Alger', 'Oran', 'Sidi Bel Abbes', 'Saida', 'Tlemcen', 'Blida', 'Setif', 'Constantine']
        ];
    }

    /**
     * Start the worker (chaima.py)
     */
    public function startWorker(Request $request)
    {
        // Check if already running
        $status = $this->getWorkerStatus();
        if ($status['is_running']) {
            return back()->with('error', 'Le worker est déjà en cours d\'exécution.');
        }

        // Start chaima.py in background
        $chaimaPath = base_path('chaima.py');
        
        if (!File::exists($chaimaPath)) {
            return back()->with('error', 'Le fichier chaima.py n\'existe pas.');
        }

        // Start the process in background
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            // Windows: start /b for background
            Process::run("start /b python \"$chaimaPath\" >> \"" . storage_path('logs/chaima_worker.log') . "\" 2>&1");
        } else {
            // Linux/Mac: use nohup
            Process::run("nohup python \"$chaimaPath\" >> \"" . storage_path('logs/chaima_worker.log') . "\" 2>&1 &");
        }

        // Log the action
        $this->logAction('Worker started manually');

        return back()->with('success', 'Worker démarré avec succès!');
    }

    /**
     * Stop the worker (chaima.py)
     */
    public function stopWorker(Request $request)
    {
        // Kill the chaima.py process
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            Process::run('taskkill /F /IM python.exe');
        } else {
            Process::run('pkill -f chaima.py');
        }

        // Log the action
        $this->logAction('Worker stopped manually');

        return back()->with('success', 'Worker arrêté avec succès!');
    }

    /**
     * Restart the worker
     */
    public function restartWorker(Request $request)
    {
        // Stop first
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            Process::run('taskkill /F /IM python.exe');
        } else {
            Process::run('pkill -f chaima.py');
        }

        sleep(2);

        // Then start
        $chaimaPath = base_path('chaima.py');
        
        if (File::exists($chaimaPath)) {
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                Process::run("start /b python \"$chaimaPath\" >> \"" . storage_path('logs/chaima_worker.log') . "\" 2>&1");
            } else {
                Process::run("nohup python \"$chaimaPath\" >> \"" . storage_path('logs/chaima_worker.log') . "\" 2>&1 &");
            }
        }

        // Log the action
        $this->logAction('Worker restarted manually');

        return back()->with('success', 'Worker redémarré avec succès!');
    }

    /**
     * Get worker status via AJAX
     */
    public function getWorkerStatusAjax()
    {
        $status = $this->getWorkerStatus();
        return response()->json($status);
    }

    /**
     * Get worker logs via AJAX
     */
    public function getWorkerLogsAjax()
    {
        $logs = $this->getWorkerLogs();
        return response()->json([
            'logs' => $logs,
            'count' => count($logs)
        ]);
    }

    /**
     * Clear all signals/alerts
     */
    public function clearAllSignals(Request $request)
    {
        $count = Alert::where('type', 'road_incident')->count();
        
        Alert::where('type', 'road_incident')->delete();
        
        // Log the action
        $this->logAction("Cleared $count signals");

        return back()->with('success', "$count signalements ont été supprimés.");
    }

    /**
     * Clear all tracking data
     */
    public function clearAllTrackingData(Request $request)
    {
        $count = TrackingData::count();
        
        TrackingData::truncate();
        
        // Log the action
        $this->logAction("Cleared $count tracking data records");

        return back()->with('success', "$count enregistrements de suivi ont été supprimés.");
    }

    /**
     * Update configuration (data retrieval interval)
     */
    public function updateConfig(Request $request)
    {
        $request->validate([
            'interval' => 'required|integer|min:10|max:3600',
            'wilayas' => 'nullable|string',
        ]);

        $configFile = storage_path('app/chaima_config.json');
        
        $config = [
            'interval' => $request->interval,
            'wilayas' => $request->wilayas ? explode(',', $request->wilayas) : ['Alger', 'Oran', 'Sidi Bel Abbes', 'Saida', 'Tlemcen', 'Blida', 'Setif', 'Constantine'],
            'updated_at' => now()->toDateTimeString()
        ];

        File::put($configFile, json_encode($config, JSON_PRETTY_PRINT));

        // Also update chaima.py directly
        $chaimaPath = base_path('chaima.py');
        if (File::exists($chaimaPath)) {
            $content = File::get($chaimaPath);
            $content = preg_replace('/INTERVAL\s*=\s*\d+/', "INTERVAL = " . $request->interval, $content);
            File::put($chaimaPath, $content);
        }

        // Log the action
        $this->logAction("Configuration updated: interval = {$request->interval}s");

        return back()->with('success', 'Configuration mise à jour avec succès!');
    }

    /**
     * Get configuration via AJAX
     */
    public function getConfigAjax()
    {
        $config = $this->getConfig();
        return response()->json($config);
    }

    /**
     * Log admin actions
     */
    private function logAction($message)
    {
        $logFile = storage_path('logs/admin_actions.log');
        $entry = "[" . now()->format('Y-m-d H:i:s') . "] " . Auth::user()->name . ": " . $message . "\n";
        File::append($logFile, $entry);
    }

    /**
     * Get signals count for AJAX
     */
    public function getSignalsCountAjax()
    {
        $count = Alert::where('type', 'road_incident')->count();
        return response()->json(['count' => $count]);
    }

    /**
     * Delete a specific signal
     */
    public function deleteSignal($id)
    {
        $signal = Alert::findOrFail($id);
        $signal->delete();
        
        return back()->with('success', 'Signalement supprimé.');
    }

    /**
     * Mark signal as resolved
     */
    public function resolveSignal($id)
    {
        $signal = Alert::findOrFail($id);
        $signal->update(['is_resolved' => true]);
        
        return back()->with('success', 'Signalement marqué comme résolu.');
    }

    /**
     * Display user profile
     */
    public function profile()
    {
        $user = Auth::user();
        $tokenCount = TrafficHubToken::where('user_id', $user->id)->count();
        $apiCalls = 0; // Will be tracked when API is used
        
        return view('traffic_hub.profile', compact('tokenCount', 'apiCalls'));
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        return back()->with('success', 'Profil mis à jour avec succès!');
    }

    /**
     * Update user password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'min:8'],
            'new_password_confirmation' => ['required', 'same:new_password'],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Le mot de passe actuel est incorrect.');
        }

        $user->update([
            'password' => $request->new_password,
        ]);

        return back()->with('success', 'Mot de passe changé avec succès!');
    }

    /**
     * Display all users (admin)
     */
    public function users(Request $request)
    {
        $query = User::withCount('tokens');

        // By default, only show Traffic Hub users unless 'type' is specified
        if ($request->has('type')) {
            if ($request->type === 'traffic') {
                $query->where('traffic_hub_access', true);
            } elseif ($request->type === 'fleet') {
                $query->where('fleet_access', true);
            } elseif ($request->type === 'all') {
                // Show everyone
            }
        } else {
            // Default view: only Traffic Hub users
            $query->where('traffic_hub_access', true);
        }

        $users = $query->latest()->paginate(15);
        return view('traffic_hub.users', compact('users'));
    }

    /**
     * Display user details (admin)
     */
    public function userDetails($id)
    {
        $user = User::with(['tokens', 'approvedBy'])->findOrFail($id);
        $tokens = TrafficHubToken::where('user_id', $id)->latest()->get();
        
        return view('traffic_hub.user_details', compact('user', 'tokens'));
    }

    /**
     * Approve user (admin)
     */
    public function approveUser($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'is_approved' => true,
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);
        
        $this->logAction("Approved user: {$user->email}");
        
        return back()->with('success', 'Utilisateur approuvé avec succès!');
    }

    /**
     * Toggle user status (admin)
     */
    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'is_active' => !$user->is_active,
        ]);
        
        $status = $user->is_active ? 'activé' : 'désactivé';
        $this->logAction("User {$user->email} {$status}");
        
        return back()->with('success', "Utilisateur {$status} avec succès!");
    }

    /**
     * Delete user (admin)
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent deleting self
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        
        // Delete user's tokens first
        TrafficHubToken::where('user_id', $id)->delete();
        
        $email = $user->email;
        $user->delete();
        
        $this->logAction("Deleted user: {$email}");
        
        return back()->with('success', 'Utilisateur supprimé avec succès!');
    }

    /**
     * Toggle Traffic Hub access (admin)
     */
    public function toggleTrafficHubAccess($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'traffic_hub_access' => !$user->traffic_hub_access,
        ]);
        
        $status = $user->traffic_hub_access ? 'activé' : 'désactivé';
        $this->logAction("Traffic Hub access {$status} for: {$user->email}");
        
        return back()->with('success', "Accès Traffic Hub {$status}!");
    }

    /**
     * Toggle Fleet access (admin)
     */
    public function toggleFleetAccess($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'fleet_access' => !$user->fleet_access,
        ]);
        
        $status = $user->fleet_access ? 'activé' : 'désactivé';
        $this->logAction("Fleet access {$status} for: {$user->email}");
        
        return back()->with('success', "Accès Fleet Manage {$status}!");
    }

    /**
     * Clear worker logs
     */
    public function clearWorkerLogs(Request $request)
    {
        $logFile = storage_path('logs/chaima_worker.log');
        if (File::exists($logFile)) {
            File::put($logFile, "");
        }
        
        return response()->json(['status' => 'success']);
    }

    /**
     * Display all API keys history (admin)
     */
    public function apiKeysHistory()
    {
        $tokens = TrafficHubToken::with('user')->latest()->paginate(20);
        return view('traffic_hub.api_keys_history', compact('tokens'));
    }

    /**
     * Get user activity logs (admin)
     */
    public function userActivityLogs($id)
    {
        $user = User::findOrFail($id);
        $activities = [];
        
        // Get token creation history
        $tokens = TrafficHubToken::where('user_id', $id)->get();
        foreach ($tokens as $token) {
            $activities[] = [
                'type' => 'token_created',
                'description' => 'Clé API créée: ' . $token->name,
                'date' => $token->created_at,
            ];
            if ($token->last_used_at) {
                $activities[] = [
                    'type' => 'token_used',
                    'description' => 'Clé API utilisée: ' . $token->name,
                    'date' => $token->last_used_at,
                ];
            }
        }
        
        // Add login history
        if ($user->last_login_at) {
            $activities[] = [
                'type' => 'login',
                'description' => 'Dernière connexion',
                'date' => $user->last_login_at,
            ];
        }
        
        // Sort by date descending
        usort($activities, function($a, $b) {
            return $b['date']->timestamp - $a['date']->timestamp;
        });
        
        return response()->json(['activities' => $activities]);
    }
}
