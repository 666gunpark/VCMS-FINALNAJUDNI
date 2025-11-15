@extends('layouts.app')

@section('title', 'Violations')

@section('content')
<div class="clamping-container">
    <h2 class="page-title">Clamping Records</h2>

    <!-- Quick Actions -->
    <div class="actions-bar">
        <button class="btn btn-primary" id="addBtn">➕ Add New Clamping</button>
        <!-- Search & Filter -->
        <div class="search-filter">
            <form method="GET" action="{{ route('clampings') }}" style="display: flex; gap: 10px; align-items: center; width: 100%;">
                <input type="text" name="search" class="input-text" placeholder="Search by Plate / Ticket" value="{{ request('search') }}">
                <select name="status" class="select-box">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                </select>
                <button type="submit" class="btn btn-secondary">🔍 Filter</button>
            </form>
        </div>
    </div>

    <!-- Violations Table -->
    <div class="table-wrapper">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Ticket No.</th>
                    <th>Plate No.</th>
                    <th>Attending Officer</th>
                    <th>Reason for Clamping</th>
                    <th>Location</th>
                    <th>Date Clamped</th>
                    <th>Status</th>
                </tr>
            </thead>
                <tbody>
                @forelse($clampings as $index => $clamping)
                    <tr onclick="window.location.href='{{ route('clampings.show', $clamping->id) }}'" style="cursor: pointer; transition: background-color 0.2s;">
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $clamping->ticket_no }}</strong></td>
                        <td>{{ $clamping->plate_no }}</td>
                        <td>
                            <span style="font-weight: 600; color: #007bff;">
                                {{ $clamping->user ? $clamping->user->f_name . ' ' . $clamping->user->l_name : 'N/A' }}
                            </span>
                            <div style="font-size: 12px; color: #999;">
                                {{ $clamping->user ? $clamping->user->enforcer_id : '—' }}
                            </div>
                        </td>
                        <td>{{ $clamping->reason }}</td>
                        <td>{{ $clamping->location }}</td>
                        <td>{{ $clamping->date_clamped }}</td>
                        <td>
                            @php
                                $status = strtolower($clamping->status ?? 'unknown');

                                // map database statuses to CSS classes
                                $statusClass = match($status) {
                                    'paid' => 'active',
                                    'pending' => 'probation',
                                    'accepted' => 'accepted',
                                    'approved' => 'approved',
                                    'released' => 'inactive',
                                    'cancelled' => 'cancelled',
                                    default => '',
                                };
                            @endphp
                            <span class="status {{ $statusClass }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #999;">
                            📋 No clamping records found
                        </td>
                    </tr>
                @endforelse
                </tbody>
        </table>
    </div>
</div>

@include('partials.add-clamping')

<script>
    const addBtn = document.getElementById('addBtn');
    const closeBtn = document.getElementById('closeBtn');
    const panel = document.getElementById('addPanel');

    addBtn.addEventListener('click', () => {
        panel.classList.remove('hidden');
    });

    closeBtn.addEventListener('click', () => {
        panel.classList.add('hidden');
    });
</script>

@endsection
