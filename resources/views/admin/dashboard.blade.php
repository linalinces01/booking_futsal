@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="card bg-electric-blue text-white shadow">
            <div class="card-body text-center">
                <i class="fas fa-calendar-check fa-2x mb-2"></i>
                <h4>150</h4>
                <p>Total Booking</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-electric-blue text-white shadow">
            <div class="card-body text-center">
                <i class="fas fa-calendar-day fa-2x mb-2"></i>
                <h4>25</h4>
                <p>Booking Hari Ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-electric-blue text-white shadow">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-2x mb-2"></i>
                <h4>10</h4>
                <p>Booking Pending</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-electric-blue text-white shadow">
            <div class="card-body text-center">
                <i class="fas fa-money-bill-wave fa-2x mb-2"></i>
                <h4>Rp 12.500.000</h4>
                <p>Total Pendapatan</p>
            </div>
        </div>
    </div>
</div>
@endsection
