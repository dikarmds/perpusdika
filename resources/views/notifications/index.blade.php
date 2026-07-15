@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">Notifikasi</div>
    <div class="card-body">
        @if($notifications->isEmpty())
            <div class="alert alert-secondary">Tidak ada notifikasi penting saat ini.</div>
        @else
            <ul class="list-group">
                @foreach($notifications as $notification)
                    <li class="list-group-item list-group-item-{{ $notification['type'] }}">
                        {{ $notification['message'] }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection
