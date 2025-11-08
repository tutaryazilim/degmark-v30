@use('Modules\Product\app\Models\Product')
@use('Modules\Product\app\Models\ProductUpdate')
@php
    $count = Product::whereIn('status', [Product::STATUS_PENDING, Product::STATUS_RESUBMITTED])->count();
    $countUpdate = ProductUpdate::count();
@endphp
@if (checkAdminHasPermission('product.category.management') ||
        checkAdminHasPermission('product.view') ||
        checkAdminHasPermission('update.product.management'))
    <li
        class="nav-item dropdown {{ isRoute(['admin.products.*', 'admin.owner.products', 'admin.seller.products', 'admin.update.product.*', 'admin.categories.*', 'admin.sub-categories.*', 'admin.category-options.*'], 'active') }}">
        <a href="javascript:void()" class="nav-link has-dropdown">
            <i class="fas fa-digital-tachograph"></i><span
                class="{{ $count || $countUpdate > 0 ? 'beep' : '' }}">{{ __('Products') }}</span>
        </a>
        <ul class="dropdown-menu">
            @adminCan('product.view')
                <li class="{{ isRoute(['admin.products.*'], 'active') }}">
                    <a class="nav-link" href="{{ route('admin.products.index') }}">
                        {{ __('All Products') }}
                    </a>
                </li>
                <li class="{{ isRoute(['admin.owner.products'], 'active') }}">
                    <a class="nav-link" href="{{ route('admin.owner.products') }}">
                        {{ __('Admin Products') }}
                    </a>
                </li>
                <li class="{{ isRoute(['admin.seller.products'], 'active') }}">
                    <a class="nav-link" href="{{ route('admin.seller.products') }}">
                        <span class="{{ $count > 0 ? 'beep' : '' }}">{{ __('Seller Products') }}</span>
                    </a>
                </li>
            @endadminCan
            @adminCan('update.product.management')
                <li class="{{ isRoute(['admin.update.product.*'], 'active') }}">
                    <a class="nav-link" href="{{ route('admin.update.product.index') }}">
                        <span>{{ __('Update Products') }}
                            @if ($countUpdate)
                                <small class="me-2 badge bg-danger">{{ $countUpdate }}</small>
                            @endif
                        </span>
                    </a>
                </li>
            @endadminCan

            @adminCan('product.category.management')
                <li class="{{ isRoute(['admin.categories.*'], 'active') }}">
                    <a class="nav-link" href="{{ route('admin.categories.index') }}">
                        {{ __('Main Categories') }}
                    </a>
                </li>
                <li class="{{ isRoute(['admin.sub-categories.*'], 'active') }}">
                    <a class="nav-link" href="{{ route('admin.sub-categories.index') }}">
                        {{ __('Sub Categories') }}
                    </a>
                </li>
                <li class="{{ isRoute(['admin.category-options.*'], 'active') }}">
                    <a class="nav-link" href="{{ route('admin.category-options.index') }}">
                        {{ __('Category Options') }}
                    </a>
                </li>
            @endadminCan

        </ul>
    </li>
@endif

@adminCan('product.review.management')
    <li class="{{ isRoute(['admin.review.products.index'], 'active') }}">
        <a class="nav-link" href="{{ route('admin.review.products.index') }}"><i class="fas fa-digital-tachograph"></i>
            <span>{{ __('Review Products') }}
                @if ($count)
                    <small class="me-2 badge bg-danger">{{ $count }}</small>
                @endif
            </span>
        </a>
    </li>
@endadminCan
