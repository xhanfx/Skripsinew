@extends('layouts.master')

@section('title', 'Riwayat Konsultasi')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-4">Riwayat Konsultasi Saya</h1>

        @if ($consultations->isEmpty())
            <p>Anda belum memiliki riwayat konsultasi.</p>
        @else
            <div class="overflow-x-auto">
                <table class="table w-full">
                    <thead>
                        <tr>
                            <th>Nama Project</th>
                            <th>Tipe Acara</th>
                            <th>Tanggal Acara</th>
                            <th>Tipe Konsultasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($consultations as $item)
                            <tr class="hover:bg-base-200">
                                <td>{{ $item->nama_project }}</td>
                                <td>{{ $item->tipe_acara }}</td>
                                <td>{{ $item->tanggal_acara->format('d M Y') }}</td>
                                <td class="capitalize">{{ $item->tipe_konsultasi }}</td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'pending' => 'badge-warning',
                                            'approved' => 'badge-success',
                                            'rejected' => 'badge-error',
                                            'on_progress' => 'badge-info',
                                            'completed' => 'badge-primary',
                                        ];
                                    @endphp
                                    <span class="badge badge-fixed {{ $statusColors[$item->status] ?? 'badge-secondary' }}">
                                        {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
