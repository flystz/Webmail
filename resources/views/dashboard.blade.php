<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Dahsboard</title>
</head>
<body>

<div class="p-6">
    <h1 class="text-2xl font-bold mb-4 text-center">Dashboard Email Monitoring</h1>

    <div class="flex flex-col lg:flex-row gap-6">

        <!-- Tabel Email -->
        <div class="flex-1 bg-blue-100 shadow rounded p-4 overflow-auto">
            <h2 class="text-xl font-semibold mb-3 text-center">Daftar Email</h2>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-sm font-medium text-gray-500">ID</th>
                        <th class="px-3 py-2 text-left text-sm font-medium text-gray-500">To</th>
                        <th class="px-3 py-2 text-left text-sm font-medium text-gray-500">Subject</th>
                        <th class="px-3 py-2 text-left text-sm font-medium text-gray-500">Status</th>
                        <th class="px-3 py-2 text-left text-sm font-medium text-gray-500">Create Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($emails as $email)
                    <tr>
{{-- <pre>
{{ print_r($emails->toArray()) }}
</pre> --}}
                        <td>{{ $email->id_email }}</td>
                        <td>{{ $email->email_to }}</td>
                        <td>{{ $email->email_subject }}</td>
                        <td>{{ $email->status }}</td>
                        <td>{{ $email->create_date }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Tabel Email Log -->
        <div class="flex-1 bg-blue-100 shadow rounded p-4 overflow-auto">
            <h2 class="text-xl font-semibold mb-3 text-center">Log Email</h2>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-sm font-medium text-gray-500">ID Log</th>
                        <th class="px-3 py-2 text-left text-sm font-medium text-gray-500">ID Email</th>
                        <th class="px-3 py-2 text-left text-sm font-medium text-gray-500">Status</th>
                        <th class="px-3 py-2 text-left text-sm font-medium text-gray-500">Create Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($logs as $log)
                    <tr>
                        <td class="px-3 py-2 text-sm">{{ $log->id_email_log}}</td>
                        <td class="px-3 py-2 text-sm">{{ $log->id_email }}</td>
                        <td class="px-3 py-2 text-sm">{{ $log->status }}</td>
                        <td class="px-3 py-2 text-sm">{{ $log->create_date }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>