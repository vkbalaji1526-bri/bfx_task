@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 800px; padding-top: 20px;">
    <h3 style="font-weight: bold; margin-bottom: 30px;">Dashboard</h3>

    <div id="stats" style="display: flex; justify-content: space-around; flex-wrap: wrap; gap: 20px;">
        <div class="stat-box" style="flex: 1; min-width: 200px; background: #ffffff; border: 1px solid #ddd; border-radius: 8px; padding: 20px; text-align: center;">
            <div style="font-size: 18px; font-weight: 600;">Users</div>
            <div class="count" data-count="{{ $users }}" style="font-size: 28px; color: #0d6efd; font-weight: bold;">0</div>
        </div>
        <div class="stat-box" style="flex: 1; min-width: 200px; background: #ffffff; border: 1px solid #ddd; border-radius: 8px; padding: 20px; text-align: center;">
            <div style="font-size: 18px; font-weight: 600;">Posts</div>
            <div class="count" data-count="{{ $posts }}" style="font-size: 28px; color: #198754; font-weight: bold;">0</div>
        </div>
        <div class="stat-box" style="flex: 1; min-width: 200px; background: #ffffff; border: 1px solid #ddd; border-radius: 8px; padding: 20px; text-align: center;">
            <div style="font-size: 18px; font-weight: 600;">Comments</div>
            <div class="count" data-count="{{ $comments }}" style="font-size: 28px; color: #ffc107; font-weight: bold;">0</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Animate the number count-up effect
    $('.count').each(function () {
        let $this = $(this);
        let countTo = $this.data('count');
        $({ countNum: 0 }).animate({ countNum: countTo }, {
            duration: 1000,
            easing: 'swing',
            step: function () {
                $this.text(Math.floor(this.countNum));
            },
            complete: function () {
                $this.text(this.countNum);
            }
        });
    });
});
</script>
@endpush
