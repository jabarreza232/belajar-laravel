<aside class="col-12 col-md-3 col-lg-2 bg-white border-end shadow-sm p-3 min-vh-100">
    <h6 class="fw-bold text-secondary mb-3">Menu</h6>
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a href="/dashboard" class="nav-link active fw-semibold text-primary">Dashboard</a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('employee') }}" class="nav-link text-dark">Pegawai</a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('position') }}" class="nav-link text-dark">Jabatan</a>
        </li>

        <li class="nav-item mb-2">
            <a href="/payroll" class="nav-link text-dark">Payroll</a>
        </li>

        <li class="nav-item mb-2">
            <a href="/user" class="nav-link text-dark">User</a>
        </li>


    </ul>
</aside>