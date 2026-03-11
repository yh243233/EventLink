<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>シフトCSV取得</title>
</head>
<body>
    <h1>シフトデータ取得</h1>

    <form method="POST" action="{{ route('exportShiftCSV') }}">
        @csrf

        <label for="start_time">開始日時:</label>
        <input type="date" id="start_time" name="start_time" required><br><br>

        <label for="end_time">終了日時:</label>
        <input type="date" id="end_time" name="end_time" required><br><br>

        <button type="submit">データ取得</button>
    </form>

    @if (isset($shiftData))
        <h2>取得データ:</h2>
        <pre>{{ print_r($shiftData, true) }}</pre>
    @endif

    @if (isset($userData))
        <h2>取得データ:</h2>
        <pre>{{ print_r($userData, true) }}</pre>
    @endif
</body>
</html