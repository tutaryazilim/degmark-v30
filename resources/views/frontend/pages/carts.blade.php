@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['cart_page']['seo_title'])
@section('meta_description', $seo_setting['cart_page']['seo_description'])

@section('contents')
    <x-frontend.breadcrumb :title="__('Carts')" />

    <section class="wsus__cart_view pt_100">
        <div class="container">
            <div class="wsus__cart_area">
                @include('frontend.pages.inc.cart-card')
            </div>
        </div>
    </section>
@endsection
@push('frontend_js')
    <script>
        (function($) {
            $(document).ready(function() {
                cartItemRemoveFromSidebar();

                //apply coupon method
                $(document).on("click", ".apply_coupon_btn", function(e) {
                    e.preventDefault();
                    const coupon = $("#coupon_name").val();
                    const button = $(this);
                    const previousBtnContent = $(this).html();
                    if (coupon.length === 0) {
                        toastr.error(coupon_required_msg || "Coupon code is required.");
                        return;
                    }

                    $.ajax({
                        url: `${base_url}/apply-coupon`,
                        type: "POST",
                        dataType: "json",
                        data: {
                            coupon: coupon
                        },
                        beforeSend: function() {
                            button.html('<i class="fas fa-spinner fa-spin"></i>').attr(
                                "disabled", true);
                        },
                        success: (response) => {
                            if (response.success) {
                                $("#cartQty").html(response.count);
                                $(".wsus__cart_area").html(response.content);
                                cartItemRemoveFromSidebar();
                                toastr.success(response.message);
                            } else {
                                toastr.warning(response.message);
                            }
                        },
                        error: (data) => {
                            const errorMessage =
                                data.responseJSON?.message || basic_error_message;
                            toastr.error(errorMessage);
                        },
                        complete: function() {
                            button.html(previousBtnContent).removeAttr("disabled");
                        },
                    });
                });
            });

            function cartItemRemoveFromSidebar() {
                document.querySelectorAll(".remove_from_cart_button").forEach((item) => {
                    item.addEventListener("click", function() {
                        let slug = this.getAttribute("data-slug");
                        if (slug) {
                            removeFromCart(slug,this);
                        }
                    });
                });
            }

            function removeFromCart(slug,button) {
                const previousBtnContent = button.innerHTML;

                $.ajax({
                    url: `${base_url}/remove-from-cart/${slug}`,
                    type: "GET",
                    dataType: "json",
                    beforeSend: function () {
                        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    },
                    success: (response) => {
                        if (response.success) {
                            $("#cartQty").html(response.count);
                            $(".wsus__cart_area").html(response.content);
                            cartItemRemoveFromSidebar();
                            toastr.success(response.message);
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                    error: (data) => {
                        const errorMessage = data.responseJSON?.message || basic_error_message;
                        toastr.error(errorMessage);
                    },
                    complete: function () {
                        button.innerHTML = previousBtnContent;
                    },
                });
            }
        })(jQuery);
    </script>
@endpush
