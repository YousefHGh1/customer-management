<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>كشف حساب - {{ $customer->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; direction: rtl; }
        h2 { text-align: center; margin-bottom: 4px; }
        .meta { margin-bottom: 15px; }
        .meta td { padding: 3px 8px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th, table.data td { border: 1px solid #999; padding: 6px; text-align: center; }
        table.data th { background-color: #eee; }
        .debit { color: #b91c1c; }
        .credit { color: #15803d; }
        .opening { background-color: #f3f4f6; font-weight: bold; }
        tfoot td { font-weight: bold; background-color: #f3f4f6; }
    </style>
</head>
<body>
    <h2>كشف حساب الزبون</h2>

    <table class="meta" width="100%">
        <tr>
            <td><strong>اسم الزبون:</strong> {{ $customer->name }}</td>
            <td><strong>رقم الجوال:</strong> {{ $customer->phone ?: '-' }}</td>
        </tr>
        <tr>
            <td><strong>تاريخ الطباعة:</strong> {{ now()->format('Y-m-d H:i') }}</td>
            <td>
                <strong>الفترة:</strong>
                {{ $from ? $from : 'من البداية' }} - {{ $to ? $to : now()->format('Y-m-d') }}
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>نوع الحركة</th>
                <th>التفاصيل</th>
                <th>مدين (دين)</th>
                <th>دائن (دفعة)</th>
                <th>الرصيد</th>
            </tr>
        </thead>
        <tbody>
            <tr class="opening">
                <td colspan="5">الرصيد الافتتاحي</td>
                <td>{{ number_format($statement['opening_balance'], 2) }}</td>
            </tr>
            @forelse($statement['rows'] as $row)
                <tr>
                    <td>{{ optional($row['date'])->format('Y-m-d') }}</td>
                    <td>{{ $row['type_label'] }}</td>
                    <td>{{ $row['details'] }}</td>
                    <td class="debit">{{ $row['debit'] ? number_format($row['debit'], 2) : '-' }}</td>
                    <td class="credit">{{ $row['credit'] ? number_format($row['credit'], 2) : '-' }}</td>
                    <td>{{ number_format($row['balance'], 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="6">لا توجد حركات في هذه الفترة</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">الإجمالي</td>
                <td class="debit">{{ number_format($statement['total_debt'], 2) }}</td>
                <td class="credit">{{ number_format($statement['total_paid'], 2) }}</td>
                <td>{{ number_format($statement['closing_balance'], 2) }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
