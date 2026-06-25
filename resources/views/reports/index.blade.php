<div class="row mb-4">

    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5>Kupon Aktif</h5>
                <h2>{{ $activeCoupons }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5>Kupon Kadaluarsa</h5>
                <h2>{{ $expiredCoupons }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5>Total Penggunaan Kupon</h5>
                <h2>{{ $totalCouponUsage }}</h2>
            </div>
        </div>
    </div>

</div>
