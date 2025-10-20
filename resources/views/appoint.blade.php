<x-layout.user>
    <x-slot:title>Appointments | Elegance Salon</x-slot:title>

    {{-- ✅ Styling --}}
    <style>
        body {
            background-image: url('{{ asset("images/pawel-czerwinski-ZkzobNDayXo-unsplash-1.jpg") }}');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #DAD8E9;
        }

        table th, table td {
            padding: 10px 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: rgba(169, 91, 149, 0.6);
            color: #fff;
            text-align: left;
        }

        tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.05);
        }
    </style>

    <div class="py-12 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="glass-card p-8">
                <h2 class="text-2xl font-bold mb-4 text-[#C6BFEE]">Appointments</h2>

                <div class="overflow-x-auto">
                    <table class="text-sm">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Client</th>
                                <th>Staff</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($appointment as $appointments)
                                <tr>
                                    <td>{{ $appointments->id }}</td>
                                    <td>{{ $appointments->CustomerID }}</td>
                                    <td>{{ $appointments->StylishID }}</td>
                                    <td>{{ $appointments->datetime ?? 'N/A' }}</td>
                                    <td>{{ $appointments->status }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-layout.user>
