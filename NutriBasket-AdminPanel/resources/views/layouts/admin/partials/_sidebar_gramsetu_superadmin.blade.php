<div id="sidebarMain" class="d-none">
    <aside class="js-navbar-vertical-aside navbar navbar-vertical-aside navbar-vertical navbar-vertical-fixed navbar-expand-xl navbar-bordered">
        <div class="navbar-vertical-container">
            <div class="navbar-brand-wrapper justify-content-between px-3">
                <a class="navbar-brand d-flex align-items-center" href="{{ route('admin.dashboard') }}" aria-label="GramSetu Super Admin">
                    <span style="display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:12px;background:#0b5b45;color:#fff;font-weight:800;font-size:20px;">G</span>
                    <span class="ml-2 font-weight-bold" style="font-size:20px;color:#164b3d;">GramSetu</span>
                </a>
                <button type="button" class="js-navbar-vertical-aside-toggle-invoker navbar-vertical-aside-toggle btn btn-icon btn-xs btn-ghost-dark"><i class="tio-clear tio-lg"></i></button>
            </div>
            <div class="navbar-vertical-content" id="navbar-vertical-content" style="background:#103f35;">
                <div class="px-3 py-3 mb-2" style="color:#fff;">
                    <div style="font-size:11px;letter-spacing:1.3px;opacity:.7;">CONTROL CENTER</div>
                    <div class="font-weight-bold" style="font-size:15px;">Super Admin</div>
                </div>
                <form autocomplete="off" class="sidebar--search-form px-2">
                    <div class="search--form-group">
                        <button type="button" class="btn"><i class="tio-search"></i></button>
                        <input autocomplete="off" name="qq" type="text" class="form-control form--control" placeholder="Search menu..." id="search">
                        <div id="search-suggestions" class="flex-wrap mt-1"></div>
                    </div>
                </form>
                <ul class="navbar-nav navbar-nav-lg nav-tabs px-2">
                    <li class="nav-item"><small class="nav-subtitle text-white-50">OVERVIEW</small></li>
                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="tio-home-vs-1-outlined nav-icon"></i><span>Dashboard</span></a>
                    </li>

                    <li class="nav-item mt-3"><small class="nav-subtitle text-white-50">OPERATIONS</small></li>
                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/order*') ? 'active' : '' }}">
                        <a class="nav-link nav-link-toggle" href="javascript:;" title="Orders"><i class="tio-shopping-basket nav-icon"></i><span>Orders</span></a>
                        <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display:{{ Request::is('admin/order*') ? 'block' : 'none' }}">
                            @foreach(['all'=>'All Orders','pending'=>'Pending','accepted'=>'Accepted','processing'=>'Processing','delivered'=>'Delivered','canceled'=>'Cancelled'] as $status=>$label)
                                <li class="nav-item {{ Request::is('admin/order/list/'.$status) ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.order.list', [$status]) }}"><span class="tio-circle nav-indicator-icon"></span>{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/store*') ? 'active' : '' }}">
                        <a class="nav-link nav-link-toggle" href="javascript:;" title="Stores"><i class="tio-shop nav-icon"></i><span>Stores & Applications</span></a>
                        <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display:{{ Request::is('admin/store*') ? 'block' : 'none' }}">
                            <li class="nav-item {{ Request::is('admin/store/list') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.store.list') }}">All Stores</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.store.list') }}">Store Applications</a></li>
                        </ul>
                    </li>
                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/users*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('admin.users.dashboard') }}"><i class="tio-users nav-icon"></i><span>Customers</span></a>
                    </li>

                    <li class="nav-item mt-3"><small class="nav-subtitle text-white-50">CATALOGUE & INVENTORY</small></li>
                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/category*') ? 'active' : '' }}">
                        <a class="nav-link nav-link-toggle" href="javascript:;" title="Categories"><i class="tio-category nav-icon"></i><span>Categories</span></a>
                        <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display:{{ Request::is('admin/category*') ? 'block' : 'none' }}">
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.category.add', ['position' => 0]) }}">Main Categories</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.category.add', ['position' => 1]) }}">Subcategories</a></li>
                        </ul>
                    </li>
                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/item*') ? 'active' : '' }}">
                        <a class="nav-link nav-link-toggle" href="javascript:;" title="Products"><i class="tio-shopping-bag nav-icon"></i><span>Products</span></a>
                        <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display:{{ Request::is('admin/item*') ? 'block' : 'none' }}">
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.item.add-new') }}">Add Product</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.item.approval_list') }}">Product Approval</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.report.stock-report') }}">Low Stock</a></li>
                        </ul>
                    </li>

                    <li class="nav-item mt-3"><small class="nav-subtitle text-white-50">GROWTH & PAYMENTS</small></li>
                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/banner*') || Request::is('admin/coupon*') ? 'active' : '' }}">
                        <a class="nav-link nav-link-toggle" href="javascript:;" title="Marketing"><i class="tio-bullhorn nav-icon"></i><span>Marketing</span></a>
                        <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display:{{ Request::is('admin/banner*') || Request::is('admin/coupon*') ? 'block' : 'none' }}">
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.banner.add-new') }}">Banners</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.coupon.add-new') }}">Coupons & Offers</a></li>
                        </ul>
                    </li>
                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/transactions*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('admin.transactions.store.withdraw_list') }}"><i class="tio-wallet nav-icon"></i><span>Settlements & Payouts</span></a>
                    </li>

                    <li class="nav-item mt-3"><small class="nav-subtitle text-white-50">RURAL NETWORK</small></li>
                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/business-settings/zone*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('admin.business-settings.zone.home') }}"><i class="tio-map nav-icon"></i><span>Zones & Service Areas</span></a>
                    </li>
                    <li class="navbar-vertical-aside-has-menu">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="tio-timer nav-icon"></i><span>24-hour ETA Rules</span><small class="ml-auto badge badge-warning">Setup</small></a>
                    </li>

                    <li class="nav-item mt-3"><small class="nav-subtitle text-white-50">CONTROL & INSIGHTS</small></li>
                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/report*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('admin.report.stock-report') }}"><i class="tio-chart-pie-1 nav-icon"></i><span>Reports</span></a>
                    </li>
                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/business-settings*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('admin.business-settings.business-setup') }}"><i class="tio-settings nav-icon"></i><span>Platform Settings</span></a>
                    </li>
                </ul>           </ul>
                <div class="px-3 py-3 mt-3" style="color:rgba(255,255,255,.55);font-size:11px;">GramSetu · Super Admin Console</div>
            </div>
        </div>
    </aside>
</div>