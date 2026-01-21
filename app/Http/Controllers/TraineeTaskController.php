<?php

namespace App\Http\Controllers;

use App\TraineeTask;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class TraineeTaskController extends Controller
{
    
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        
        $query = TraineeTask::query();
        
        if (!$user->isAdmin()) {
            $query->where('trainee_id', $user->id);
        }
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        $tasks = $query->with('trainee')->get();
        $trainees = User::where('role', 'user')->get();
        
        return view('dashboard.index', compact('tasks', 'trainees'));
    }

    public function create()
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            return redirect()->route('dashboard')->withErrors(['message' => 'Hanya admin yang bisa membuat task']);
        }
        
        $trainees = User::where('role', 'user')->get();
        
        return view('dashboard.create', compact('trainees'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            return back()->withErrors(['message' => 'Unauthorized']);
        }
        
        $validated = $request->validate([
            'trainee_id' => 'required|exists:users,id',
            'task' => 'required|string|max:255',
            'desc' => 'required|string',
            'start_date' => 'required|date',
            'deadline' => 'required|date|after_or_equal:start_date',
        ]);

        TraineeTask::create([
            'id' => Str::uuid(),
            'trainee_id' => $validated['trainee_id'],
            'task' => $validated['task'],
            'desc' => $validated['desc'],
            'start_date' => $validated['start_date'],
            'deadline' => $validated['deadline'],
            'status' => 'Progress',
        ]);

        return redirect()->route('dashboard')->with('notification', 'Tugas berhasil dibuat');
    }

    public function edit($id)
    {
        $task = TraineeTask::findOrFail($id);
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            return back()->withErrors(['message' => 'Hanya admin yang bisa edit task']);
        }
        
        return view('dashboard.edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $task = TraineeTask::findOrFail($id);
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            return back()->withErrors(['message' => 'Unauthorized']);
        }
        
        $validated = $request->validate([
            'task' => 'required|string|max:255',
            'desc' => 'required|string',
            'start_date' => 'required|date',
            'deadline' => 'required|date|after_or_equal:start_date',
        ]);

        $task->update($validated);

        return redirect()->route('dashboard')->with('notification', 'Tugas berhasil diubah');
    }

    public function destroy($id)
    {
        $task = TraineeTask::findOrFail($id);
        $user = Auth::user();
                
        if (!$user->isAdmin()) {
            return back()->withErrors(['message' => 'Unauthorized']);
        }
        
        $task->delete();

        return back()->with('success', 'Task berhasil dihapus');
    }

    public function updateStatus(Request $request, $id)
    {
        $task = TraineeTask::findOrFail($id);
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:Progress,Done,Canceled',
        ]);

        $task->update(['status' => $validated['status']]);
        
        if ($validated['status'] === 'Done') {
            $task->update([
                'is_confirmed' => true,
                'confirmed_at' => now(),
                'status' => 'Done'
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Status updated']);
    }

    public function bulkDelete(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            return back()->withErrors(['message' => 'Unauthorized']);
        }
        
        $ids = $request->input('ids', []);
        
        TraineeTask::whereIn('id', $ids)->delete();

        return back()->with('success', 'Tasks berhasil dihapus');
    }

    public function export(Request $request)
    {
        $user = Auth::user();
        
        $query = TraineeTask::query();
        
        if (!$user->isAdmin()) {
            $query->where('trainee_id', $user->id);
        }
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        $tasks = $query->with('trainee')->get();

        $csv = "NAMA TRAINEE,TUGAS,DESKRIPSI,TANGGAL START,DEADLINE,STATUS\n";
        
        foreach ($tasks as $task) {
            $csv .= "\"{$task->trainee->name}\",\"{$task->task}\",\"{$task->desc}\",\"{$task->start_date->format('d-m-Y H:i')}\",\"{$task->deadline->format('d-m-Y H:i')}\",\"{$task->status}\"\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="trainee_tasks_' . now()->format('Y-m-d_H-i-s') . '.csv"');
    }

    public function confirmCompletion($id)
    {
        $task = TraineeTask::findOrFail($id);
        $user = Auth::user();
        
        if ($task->trainee_id != $user->id) {
            return back()->withErrors(['message' => 'Unauthorized']);
        }
        
        if (!$task->is_confirmed) {
            $task->is_confirmed = true;
            $task->status = 'Done';
            $task->confirmed_at = now();
            $task->save();
            $message = 'Task dikonfirmasi Selesai - Status akan tampil "Done" di kedua dashboard';
        } else {
            $task->is_confirmed = false;
            $task->status = 'Progress';
            $task->confirmed_at = null;
            $task->save();
            $message = 'Konfirmasi dibatalkan';
        }
        
        return back()->with('success', $message);
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            return redirect()->route('dashboard')->withErrors(['message' => 'Unauthorized']);
        }
        
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        try {
            $file = $request->file('file');
            $imported = $this->importFromCsv($file);

            return redirect()->route('dashboard')->with('success', "Berhasil import {$imported} data");
            
        } catch (\Exception $e) {
            Log::error('Import Error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return redirect()->route('dashboard')->withErrors(['message' => 'Error saat import: ' . $e->getMessage()]);
        }
    }

    private function importFromCsv($file)
    {
        $count = 0;
        $errors = [];
        
        // Baca file
        $content = file_get_contents($file->getRealPath());
        
        // Deteksi dan hapus BOM jika ada
        $bom = pack('H*','EFBBBF');
        $content = preg_replace("/^$bom/", '', $content);
        
        // Convert encoding ke UTF-8 jika perlu
        if (!mb_check_encoding($content, 'UTF-8')) {
            $content = mb_convert_encoding($content, 'UTF-8', 'auto');
        }
        
        // Split menjadi lines
        $lines = explode("\n", $content);
        
        if (empty($lines)) {
            throw new \Exception('File CSV kosong');
        }
        
        // Parse header (baris pertama)
        $headerLine = trim($lines[0]);
        $headers = str_getcsv($headerLine, ',', '"');
        
        // Clean headers
        $headers = array_map(function($h) {
            return trim(strtoupper(str_replace(["\r", "\n", "\t"], '', $h)));
        }, $headers);
        
        Log::info('CSV Headers: ' . json_encode($headers));
        
        
        for ($i = 1; $i < count($lines); $i++) {
            $line = trim($lines[$i]);
            
            
            if (empty($line)) {
                continue;
            }
            
            try {
                
                $data = str_getcsv($line, ',', '"');
                
                
                if (count($data) < count($headers)) {
                    $errors[] = "Baris " . ($i + 1) . ": Jumlah kolom tidak sesuai";
                    continue;
                }
                
                
                $row = array_combine($headers, $data);
                
               
                $traineeEmail = $this->findValue($row, ['NAMA TRAINEE', 'EMAIL', 'NAMA', 'NAME']);
                $task = $this->findValue($row, ['TUGAS', 'TASK']);
                $desc = $this->findValue($row, ['DESKRIPSI', 'DESC', 'DESCRIPTION']);
                $startDate = $this->findValue($row, ['TANGGAL START', 'START DATE', 'TANGGAL_START']);
                $deadline = $this->findValue($row, ['DEADLINE', 'DUE DATE']);
                $status = $this->findValue($row, ['STATUS']);
                
                
                if (empty($traineeEmail) || empty($task) || empty($startDate) || empty($deadline)) {
                    $errors[] = "Baris " . ($i + 1) . ": Data tidak lengkap";
                    continue;
                }
                
                
                $trainee = User::where(function($q) use ($traineeEmail) {
                    $q->where('email', trim($traineeEmail))
                      ->orWhere('name', trim($traineeEmail));
                })->first();
                
                if (!$trainee) {
                    $errors[] = "Baris " . ($i + 1) . ": User '{$traineeEmail}' tidak ditemukan";
                    continue;
                }
                
               
                $startDateTime = $this->parseDate(trim($startDate));
                $deadlineDateTime = $this->parseDate(trim($deadline));
                
               
                $taskStatus = !empty($status) ? trim($status) : 'Progress';
                if (!in_array($taskStatus, ['Progress', 'Done', 'Canceled'])) {
                    $taskStatus = 'Progress';
                }
                
                // Simpan ke database
                TraineeTask::create([
                    'id' => Str::uuid(),
                    'trainee_id' => $trainee->id,
                    'task' => trim($task),
                    'desc' => trim($desc),
                    'start_date' => $startDateTime,
                    'deadline' => $deadlineDateTime,
                    'status' => $taskStatus,
                ]);
                
                $count++;
                
            } catch (\Exception $e) {
                $errors[] = "Baris " . ($i + 1) . ": " . $e->getMessage();
                Log::error("Import error at line " . ($i + 1) . ": " . $e->getMessage());
                continue;
            }
        }
        
        if (!empty($errors)) {
            Log::warning('Import warnings: ' . implode('; ', array_slice($errors, 0, 10)));
        }
        
        if ($count === 0 && !empty($errors)) {
            throw new \Exception('Tidak ada data yang berhasil diimport. ' . implode(', ', array_slice($errors, 0, 3)));
        }
        
        return $count;
    }
    
    private function findValue($row, $possibleKeys)
    {
        foreach ($possibleKeys as $key) {
            if (isset($row[$key]) && !empty(trim($row[$key]))) {
                return trim($row[$key]);
            }
        }
        return '';
    }

    private function parseDate($dateString)
    {
        if (empty($dateString)) {
            return now();
        }
        
        $dateString = trim($dateString);

        // Handle Excel numeric date
        if (is_numeric($dateString) && $dateString > 0 && $dateString < 100000) {
            try {
                $unixTimestamp = ($dateString - 25569) * 86400;
                return Carbon::createFromTimestamp($unixTimestamp);
            } catch (\Exception $e) {
                
            }
        }

        
        $formats = [
            'd-m-Y H:i:s',
            'd-m-Y H:i',
            'd/m/Y H:i:s',
            'd/m/Y H:i',
            'Y-m-d H:i:s',
            'Y-m-d H:i',
            'd-m-Y',
            'd/m/Y',
            'Y-m-d',
            'm/d/Y H:i:s',
            'm/d/Y H:i',
            'm/d/Y',
            'd.m.Y H:i:s',
            'd.m.Y H:i',
            'd.m.Y',
        ];

        foreach ($formats as $format) {
            try {
                $date = Carbon::createFromFormat($format, $dateString);
                if ($date && $date->year >= 1900 && $date->year <= 2100) {
                    return $date;
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        
        try {
            $date = Carbon::parse($dateString);
            if ($date->year >= 1900 && $date->year <= 2100) {
                return $date;
            }
        } catch (\Exception $e) {
            
        }

        return now();
    }
}