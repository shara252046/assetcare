<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Report an Issue – AssetCare</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
    :root { --bg: #f4f6fb; --card: #fff; --primary: #2563eb; --text: #0f172a; --muted: #64748b; }
    body { font-family: 'Poppins', sans-serif; background: var(--bg); margin: 0; padding: 20px; color: var(--text); display: flex; justify-content: center; }
    .box { background: var(--card); width: 100%; max-width: 450px; border-radius: 16px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    .header { text-align: center; margin-bottom: 24px; }
    .header h2 { margin: 0 0 8px; color: var(--primary); font-size: 22px; }
    .header p { margin: 0; color: var(--muted); font-size: 14px; }
    .asset-info { background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; }
    .asset-info b { color: var(--text); }
    label { display: block; margin: 14px 0 6px; font-size: 14px; font-weight: 500; }
    input, textarea, select { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 10px; font-family: inherit; font-size: 14px; box-sizing: border-box; }
    input:focus, textarea:focus, select:focus { outline: none; border-color: var(--primary); }
    button { width: 100%; padding: 14px; background: var(--primary); color: #fff; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; margin-top: 20px; cursor: pointer; }
    .alert { padding: 12px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; text-align: center; }
    .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
</style>
</head>
<body>
<div class="box">
    <div class="header">
        <h2>Report an Issue</h2>
        <p>Your report will be submitted to the maintenance team.</p>
    </div>

    @if (session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="asset-info">
        <b>Asset:</b> {{ $asset->name }} ({{ $asset->code }})<br>
        <b>Location:</b> {{ $asset->location ?? 'N/A' }}
    </div>

    <!-- enctype multipart jodi photo upload korte chan -->
    <form method="POST" action="{{ route('report.store', $asset->code) }}">
        @csrf
        <label>Your Name (Optional)</label>
        <input type="text" name="reporter" placeholder="Enter your name" value="{{ old('reporter') }}">

        <label>What is the problem?</label>
        <textarea name="issue" rows="4" placeholder="Describe the issue..." required>{{ old('issue') }}</textarea>

        <label>Priority</label>
        <select name="priority">
            <option value="Low" @selected(old('priority') == 'Low')>Low</option>
            <option value="Medium" @selected(old('priority') == 'Medium') selected>Medium</option>
            <option value="High" @selected(old('priority') == 'High')>High</option>
        </select>

        <button type="submit">Submit Report</button>
    </form>
</div>
</body>
</html>