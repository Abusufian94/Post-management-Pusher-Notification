@extends('adminlte::page')

@section('title', 'Admin Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
<style>
        /* Custom style for Toastr notifications */
        .toast-success .toast-message {
            display: flex;
            align-items: center;
        }
        .toast-success .toast-message i {
            margin-right: 10px;
        }
        .toast-sucess .toast-message .notification-content {
            display: flex;
            flex-direction: row;
            align-items: center;
        }
    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">

<div class="row">
    <div class="col-md-3">
        <x-adminlte-small-box title="{{$totalUsers  }}" text="Total Users" theme="success" icon="fas fa-users"/>
    </div>
    <div class="col-md-3">
        <x-adminlte-small-box title="{{ $totalPosts }}" text="Total Posts" theme="info" icon="fas fa-message"/>
    </div>
    <div class="col-md-3">
        <x-adminlte-small-box title="{{ $totalComments }}" text="Total Comments" theme="warning" icon="fas fa-comments"/>
    </div>
    <div class="col-md-3">
        <x-adminlte-small-box title="{{ array_sum($userData) }}" text="Total Activities (30d)" theme="primary" icon="fas fa-chart-line"/>
    </div>
</div>

<div class="card mt-3" style="height: 400px;">
    <div class="card-header">
        <h3 class="card-title">User-Wise Activity (Top 5 Users, Last 30 Days)</h3>
    </div>
    <div class="card-body">
        <canvas id="activityChart" height="50"></canvas>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

  <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
<script>
    // Activity Chart
    // User-Wise Activity Chart
    const ctx = document.getElementById('activityChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',  // Bar chart for per-user comparison
        data: {
            labels: @json($userLabels ?? []),  // User names
            datasets: [{
                label: 'Activity Count',
                data: @json($userData ?? []),  // Counts per user
                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                },
                x: {
                    ticks: { maxRotation: 45 }  // Rotate user names if long
                }
            },
            plugins: {
                legend: { display: true }
            }
        }
    });
</script>
  <script>
Pusher.logToConsole = true;

        // Initialize Pusher
        var pusher = new Pusher('647a443d48edc691f211', {
            cluster: 'mt1'
        });

        // Subscribe to the channel
        var channel = pusher.subscribe('admin.notifications');

        // Bind to the event
       channel.bind('post.created', function(data) {
       

        const authorName = data.author?.name ?? 'Unknown';
        const title      = data.post?.title ?? 'Untitled post';
        const postUrl = data.post?.url ?? '#';  
        const handleClick = function() {
        window.open(postUrl, '_blank');  // Open in new tab; use '_self' for same tab
    };

        toastr.info(
            `<div class="notification-content">
                <i class="fas fa-user"></i> <span>${authorName}</span>
                <i class="fas fa-book" style="margin-left: 20px;"></i> <span>${title}</span>
            </div>`,
            'New Post Notification',
            {
                closeButton: true,
                progressBar: true,
                timeOut: 5000,
                extendedTimeOut: 0,
                positionClass: 'toast-top-right',
                enableHtml: true,
                onclick: handleClick
            }
        );
    });

      var commentChannel = pusher.subscribe('admin.notifications');

        // Bind to the event
       commentChannel.bind('comment.created', function(data) {
       

        const authorName = data.author?.name ?? 'Unknown';
        const title      = data.post?.title ?? 'Untitled post';
        const postUrl = data.post?.url ?? '#';  
        const handleClick = function() {
        window.open(postUrl, '_blank');  // Open in new tab; use '_self' for same tab
    };

        toastr.info(
            `<div class="notification-content">
                <i class="fas fa-user"></i> <span>${authorName}</span>
                <i class="fas fa-book" style="margin-left: 20px;"></i> <span>${title}</span>
            </div>`,
            'New Post Notification',
            {
                closeButton: true,
                progressBar: true,
                timeOut: 5000,
                extendedTimeOut: 0,
                positionClass: 'toast-top-right',
                enableHtml: true,
                onclick: handleClick
            }
        );
    });

        // Debugging line
        pusher.connection.bind('connected', function() {
            console.log('Pusher connected');
        });
</script>
@stop

