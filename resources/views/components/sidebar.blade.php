<div class="d-flex flex-column flex-shrink-0 p-3 text-bg-dark" style="width: 280px; height: 100vh;">
    <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <svg class="bi pe-none me-2" width="40" height="32" aria-hidden="true">
            <use xlink:href="#bootstrap"></use>
        </svg>
        <span class="fs-4">MyApp</span>
    </a>
    <br>
    <hr>

    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : 'text-white' }}">
                <svg class="bi pe-none me-2" width="16" height="16" aria-hidden="true">
                    <use xlink:href="#home"></use>
                </svg>
                Home
            </a>
        </li>
        @hasrole('Admin')
            <li>
                <a href="{{ route('users.index') }}"
                    class="nav-link {{ request()->routeIs('users.*') ? 'active' : 'text-white' }}">
                    <svg class="bi pe-none me-2" width="16" height="16" aria-hidden="true">
                        <use xlink:href="#people-circle"></use>
                    </svg>
                    Users
                </a>
            </li>
        @endhasrole
        <li>
            <a href="{{ route('products.index') }}"
                class="nav-link {{ request()->routeIs('products.*') ? 'active' : 'text-white' }}">
                <svg class="bi pe-none me-2" width="16" height="16" aria-hidden="true">
                    <use xlink:href="#grid"></use>
                </svg>
                Products
            </a>
        </li>
        @hasrole('User')
            <li>
                <a href="{{ route('cart.index') }}"
                    class="nav-link {{ request()->routeIs('cart.*') ? 'active' : 'text-white' }}">
                    <svg class="bi pe-none me-2" width="16" height="16" aria-hidden="true">
                        <use xlink:href="#table"></use>
                    </svg>
                    Cart
                </a>
            </li>
        @endhasrole
        <li>
            <a href="{{ route('orders.index') }}"
                class="nav-link {{ request()->routeIs('orders.*') ? 'active' : 'text-white' }}">
                <svg class="bi pe-none me-2" width="16" height="16" aria-hidden="true">
                    <use xlink:href="#table"></use>
                </svg>
                Orders
            </a>
        </li>
    </ul>
    <hr>
</div>
