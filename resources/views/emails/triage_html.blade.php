<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { width: 80%; margin: 20px auto; border: 1px solid #eee; padding: 20px; border-radius: 8px; }
        .header { border-bottom: 2px solid #4A90E2; padding-bottom: 10px; margin-bottom: 20px; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table td { padding: 8px 0; border-bottom: 1px solid #f9f9f9; }
        .label { font-weight: bold; color: #555; width: 180px; }
        .notes-box { background: #fdf6e3; border-left: 4px solid #b58900; padding: 15px; margin-top: 20px; }
        .footer { font-size: 12px; color: #999; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Triage Record Update</h2>
        </div>

        <table class="data-table">
            <tr>
                <td class="label">Game Status:</td>
                <td>{{ $record->is_game ? 'Yes' : 'No' }}</td>
            </tr>
            <tr>
                <td class="label">Category Valid:</td>
                <td>{{ $record->category_valid ? 'Yes' : 'No' }}</td>
            </tr>
            <tr>
                <td class="label">Story Estimate:</td>
                <td>{{ $record->main_story_estimate_hours }} hours</td>
            </tr>
            <tr>
                <td class="label">Confidence Level:</td>
                <td>{{ $record->main_story_confidence }}%</td>
            </tr>
        </table>

        @if($record->notes)
            <div class="notes-box">
                <strong>Notes:</strong><br>
                {{ $record->notes }}
            </div>
        @endif

        <div class="footer">
            Sent from {{ config('app.name') }} API System
        </div>
    </div>
</body>
</html>